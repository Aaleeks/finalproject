<?php

namespace App\Http\Controllers;

use App\Models\AdBanner;
use App\Models\ChatMessage;
use App\Models\ForumPost;
use App\Models\ForumThread;
use App\Models\Order;
use App\Models\Product;
use App\Models\Report;
use App\Models\Tournament;
use App\Models\TournamentMatch;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Illuminate\View\View;

class AdminController extends Controller
{
    public function dashboard(): View
    {
        $metrics = [
            'total_users' => User::count(),
            'active_tournaments' => Tournament::whereIn('status', ['open', 'in_progress'])->count(),
            'total_matches' => TournamentMatch::count(),
            'total_revenue' => Order::where('payment_status', 'paid')->sum('total'),
            'pending_reports' => Report::where('status', 'pending')->count(),
            'total_orders' => Order::count(),
        ];

        $recentUsers = User::latest()->take(5)->get();
        $recentOrders = Order::with('user')->latest()->take(5)->get();
        $pendingReports = Report::where('status', 'pending')->with(['reporter', 'reportedUser'])->take(5)->get();
        $upcomingTournaments = Tournament::whereIn('status', ['open', 'in_progress'])->take(4)->get();

        return view('admin.dashboard', compact('metrics', 'recentUsers', 'recentOrders', 'pendingReports', 'upcomingTournaments'));
    }

    // --- USERS MANAGEMENT ---
    public function users(Request $request): View
    {
        $query = User::query();

        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('name', 'like', '%'.$request->search.'%')
                    ->orWhere('email', 'like', '%'.$request->search.'%')
                    ->orWhere('riot_id', 'like', '%'.$request->search.'%');
            });
        }

        if ($request->filled('role')) {
            $query->where('role', $request->role);
        }

        if ($request->filled('status')) {
            if ($request->status === 'banned') {
                $query->where('is_banned', true);
            } elseif ($request->status === 'active') {
                $query->where('is_banned', false);
            }
        }

        $users = $query->latest()->paginate(15)->withQueryString();

        return view('admin.users.index', compact('users'));
    }

    public function updateUserRole(Request $request, User $user): RedirectResponse
    {
        $validated = $request->validate([
            'role' => ['required', 'in:user,moderator,admin'],
        ]);

        if ($user->id === Auth::id() && $validated['role'] !== 'admin') {
            return back()->with('error', 'No puedes retirar tus propios permisos de administrador.');
        }

        $user->update(['role' => $validated['role']]);

        return back()->with('success', 'Rol del usuario '.$user->name.' modificado a '.$validated['role'].'.');
    }

    public function toggleUserBan(Request $request, User $user): RedirectResponse
    {
        if ($user->id === Auth::id()) {
            return back()->with('error', 'No puedes suspender tu propia cuenta.');
        }

        if ($user->is_banned) {
            $user->update([
                'is_banned' => false,
                'ban_reason' => null,
            ]);
            $msg = 'Se ha levantado la suspensión a '.$user->name.'.';
        } else {
            $reason = $request->input('ban_reason', 'Sancionado por administración.');
            $user->update([
                'is_banned' => true,
                'ban_reason' => $reason,
            ]);
            $msg = 'El usuario '.$user->name.' ha sido suspendido.';
        }

        return back()->with('success', $msg);
    }

    public function deleteUser(User $user): RedirectResponse
    {
        if ($user->id === Auth::id()) {
            return back()->with('error', 'No puedes eliminar tu propia cuenta de administrador.');
        }

        $name = $user->name;
        $user->delete();

        return back()->with('info', 'Usuario '.$name.' eliminado del sistema.');
    }

    // --- TOURNAMENTS MANAGEMENT ---
    public function tournaments(Request $request): View
    {
        $tournaments = Tournament::withCount('participants')->latest()->paginate(12);

        return view('admin.tournaments.index', compact('tournaments'));
    }

    public function createTournament(): View
    {
        return view('admin.tournaments.create');
    }

    public function storeTournament(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:150'],
            'game' => ['required', 'string', 'max:50'],
            'description' => ['nullable', 'string'],
            'rules' => ['nullable', 'string'],
            'prize_pool' => ['required', 'string', 'max:50'],
            'entry_fee' => ['required', 'numeric', 'min:0'],
            'is_vip' => ['boolean'],
            'max_participants' => ['required', 'integer', 'in:4,8,16,32,64'],
            'start_date' => ['required', 'date'],
            'banner' => ['nullable', 'url', 'max:255'],
        ]);

        $validated['slug'] = Str::slug($validated['title']).'-'.Str::random(5);
        $validated['created_by'] = Auth::id();
        $validated['status'] = 'open';
        $validated['is_vip'] = $request->boolean('is_vip');

        if (empty($validated['banner'])) {
            $validated['banner'] = 'https://images.unsplash.com/photo-1542751371-adc38448a05e?w=1200&auto=format&fit=crop&q=80';
        }

        $tournament = Tournament::create($validated);

        return redirect()->route('admin.tournaments')->with('success', 'Torneo creado con éxito.');
    }

    public function editTournament(Tournament $tournament): View
    {
        return view('admin.tournaments.edit', compact('tournament'));
    }

    public function updateTournament(Request $request, Tournament $tournament): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:150'],
            'game' => ['required', 'string', 'max:50'],
            'status' => ['required', 'in:draft,open,in_progress,completed,cancelled'],
            'prize_pool' => ['required', 'string', 'max:50'],
            'entry_fee' => ['required', 'numeric', 'min:0'],
            'max_participants' => ['required', 'integer'],
            'start_date' => ['required', 'date'],
            'banner' => ['nullable', 'url', 'max:255'],
            'description' => ['nullable', 'string'],
            'rules' => ['nullable', 'string'],
        ]);

        $validated['is_vip'] = $request->boolean('is_vip');

        $tournament->update($validated);

        return redirect()->route('admin.tournaments')->with('success', 'Torneo actualizado correctamente.');
    }

    public function generateBracketsForTournament(Tournament $tournament): RedirectResponse
    {
        $participants = $tournament->participants()->inRandomOrder()->get();

        if ($participants->count() < 2) {
            return back()->with('error', 'Se necesitan al menos 2 participantes inscritos para generar los emparejamientos.');
        }

        // Delete previous matches
        $tournament->matches()->delete();

        $total = $participants->count();
        $matchNumber = 1;

        for ($i = 0; $i < $total; $i += 2) {
            $p1 = $participants[$i]->user_id ?? null;
            $p2 = $participants[$i + 1]->user_id ?? null;

            TournamentMatch::create([
                'tournament_id' => $tournament->id,
                'round' => 1,
                'round_name' => $total <= 4 ? 'Semifinales' : 'Cuartos de final',
                'match_number' => $matchNumber++,
                'player1_id' => $p1,
                'player2_id' => $p2,
                'status' => ($p1 && $p2) ? 'ready' : 'pending',
                'scheduled_at' => $tournament->start_date,
            ]);
        }

        $tournament->update(['status' => 'in_progress']);

        return back()->with('success', 'Brackets y emparejamientos generados automáticamente con éxito.');
    }

    public function deleteTournament(Tournament $tournament): RedirectResponse
    {
        $tournament->delete();

        return redirect()->route('admin.tournaments')->with('info', 'Torneo eliminado.');
    }

    // --- MATCHES MANAGEMENT ---
    public function matches(Request $request): View
    {
        $query = TournamentMatch::with(['tournament', 'player1', 'player2', 'winner']);

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('tournament_id')) {
            $query->where('tournament_id', $request->tournament_id);
        }

        $matches = $query->latest()->paginate(15)->withQueryString();
        $tournaments = Tournament::select('id', 'title')->get();

        return view('admin.matches.index', compact('matches', 'tournaments'));
    }

    public function updateMatch(Request $request, TournamentMatch $match): RedirectResponse
    {
        $validated = $request->validate([
            'player1_score' => ['required', 'integer', 'min:0'],
            'player2_score' => ['required', 'integer', 'min:0'],
            'status' => ['required', 'in:pending,ready,ongoing,dispute,finished'],
            'winner_id' => ['nullable', 'exists:users,id'],
        ]);

        $match->update($validated);

        return back()->with('success', 'Partida actualizada.');
    }

    // --- SHOP & ORDERS MANAGEMENT ---
    public function orders(Request $request): View
    {
        $query = Order::with(['user', 'items']);

        if ($request->filled('status')) {
            $query->where('order_status', $request->status);
        }

        if ($request->filled('payment_status')) {
            $query->where('payment_status', $request->payment_status);
        }

        $orders = $query->latest()->paginate(15)->withQueryString();

        return view('admin.shop.orders', compact('orders'));
    }

    public function updateOrderStatus(Request $request, Order $order): RedirectResponse
    {
        $validated = $request->validate([
            'order_status' => ['required', 'in:processing,shipped,delivered,cancelled'],
            'payment_status' => ['required', 'in:pending,paid,refunded,failed'],
        ]);

        $order->update($validated);

        return back()->with('success', 'Estado del pedido #'.$order->order_number.' actualizado.');
    }

    public function products(): View
    {
        $products = Product::latest()->paginate(15);

        return view('admin.shop.products', compact('products'));
    }

    public function createProduct(): View
    {
        return view('admin.shop.product-create');
    }

    public function storeProduct(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'category' => ['required', 'string'],
            'price' => ['required', 'numeric', 'min:0.01'],
            'stock' => ['required', 'integer', 'min:0'],
            'image' => ['nullable', 'url', 'max:255'],
            'description' => ['nullable', 'string'],
        ]);

        $validated['slug'] = Str::slug($validated['name']).'-'.Str::random(4);
        $validated['is_active'] = true;

        Product::create($validated);

        return redirect()->route('admin.products')->with('success', 'Producto añadido a la tienda.');
    }

    public function editProduct(Product $product): View
    {
        return view('admin.shop.product-edit', compact('product'));
    }

    public function updateProduct(Request $request, Product $product): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'category' => ['required', 'string'],
            'price' => ['required', 'numeric', 'min:0.01'],
            'stock' => ['required', 'integer', 'min:0'],
            'image' => ['nullable', 'url', 'max:255'],
            'description' => ['nullable', 'string'],
            'is_active' => ['boolean'],
        ]);

        $validated['is_active'] = $request->boolean('is_active');

        $product->update($validated);

        return redirect()->route('admin.products')->with('success', 'Producto actualizado.');
    }

    public function deleteProduct(Product $product): RedirectResponse
    {
        $product->delete();

        return back()->with('info', 'Producto eliminado de la tienda.');
    }

    // --- MODERATION & REPORTS ---
    public function reports(Request $request): View
    {
        $query = Report::with(['reporter', 'reportedUser', 'resolver']);

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $reports = $query->latest()->paginate(15)->withQueryString();

        return view('admin.reports.index', compact('reports'));
    }

    public function handleReport(Request $request, Report $report): RedirectResponse
    {
        $validated = $request->validate([
            'action' => ['required', 'in:dismiss,resolve,ban_user,delete_content'],
            'notes' => ['nullable', 'string', 'max:500'],
        ]);

        $action = $validated['action'];
        $notes = $validated['notes'] ?? '';

        if ($action === 'dismiss') {
            $report->update([
                'status' => 'dismissed',
                'action_taken' => 'Desestimado por el moderador: '.$notes,
                'resolved_by' => Auth::id(),
            ]);
        } elseif ($action === 'resolve') {
            $report->update([
                'status' => 'resolved',
                'action_taken' => 'Resuelto: '.$notes,
                'resolved_by' => Auth::id(),
            ]);
        } elseif ($action === 'ban_user') {
            if ($report->reportedUser) {
                $report->reportedUser->update([
                    'is_banned' => true,
                    'ban_reason' => 'Sancionado por reporte #'.$report->id.': '.$report->reason,
                ]);
            }
            $report->update([
                'status' => 'resolved',
                'action_taken' => 'Usuario sancionado con ban del sistema.',
                'resolved_by' => Auth::id(),
            ]);
        } elseif ($action === 'delete_content') {
            if ($report->reportable_type === 'chat_message') {
                ChatMessage::where('id', $report->reportable_id)->delete();
            } elseif ($report->reportable_type === 'forum_post') {
                ForumPost::where('id', $report->reportable_id)->delete();
            } elseif ($report->reportable_type === 'forum_thread') {
                ForumThread::where('id', $report->reportable_id)->delete();
            }
            $report->update([
                'status' => 'resolved',
                'action_taken' => 'Contenido reportado eliminado.',
                'resolved_by' => Auth::id(),
            ]);
        }

        return back()->with('success', 'Acción de moderación aplicada con éxito.');
    }

    // --- ADS & BANNERS ---
    public function banners(): View
    {
        $banners = AdBanner::latest()->get();

        return view('admin.banners.index', compact('banners'));
    }

    public function updateBanner(Request $request, AdBanner $banner): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:150'],
            'position' => ['required', 'in:header,sidebar,footer,between_content'],
            'ad_type' => ['required', 'in:custom_banner,google_adsense'],
            'sponsor_name' => ['nullable', 'string'],
            'image_url' => ['nullable', 'url'],
            'target_url' => ['nullable', 'url'],
            'adsense_code' => ['nullable', 'string'],
            'is_active' => ['boolean'],
        ]);

        $validated['is_active'] = $request->boolean('is_active');

        $banner->update($validated);

        return back()->with('success', 'Banner publicitario actualizado.');
    }

    public function storeBanner(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:150'],
            'position' => ['required', 'in:header,sidebar,footer,between_content'],
            'ad_type' => ['required', 'in:custom_banner,google_adsense'],
            'sponsor_name' => ['nullable', 'string'],
            'image_url' => ['nullable', 'url'],
            'target_url' => ['nullable', 'url'],
            'adsense_code' => ['nullable', 'string'],
        ]);

        $validated['is_active'] = true;

        AdBanner::create($validated);

        return back()->with('success', 'Espacio publicitario configurado correctamente.');
    }
}
