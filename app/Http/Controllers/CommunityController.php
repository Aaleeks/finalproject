<?php

namespace App\Http\Controllers;

use App\Models\ChatMessage;
use App\Models\ForumCategory;
use App\Models\ForumPost;
use App\Models\ForumThread;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Illuminate\View\View;

class CommunityController extends Controller
{
    public function forumIndex(): View
    {
        $categories = ForumCategory::withCount('threads')->orderBy('display_order')->get();
        $recentThreads = ForumThread::with(['author', 'category'])->withCount('posts')->latest()->take(6)->get();

        $stats = [
            'threads_count' => ForumThread::count(),
            'posts_count' => ForumPost::count(),
            'messages_count' => ChatMessage::count(),
        ];

        return view('community.forum-index', [
            'categories' => $categories,
            'recentThreads' => $recentThreads,
            'stats' => $stats,
        ]);
    }

    public function forumCategory(ForumCategory $category): View
    {
        $threads = $category->threads()
            ->with(['author', 'posts'])
            ->withCount('posts')
            ->orderBy('is_pinned', 'desc')
            ->latest()
            ->paginate(15);

        return view('community.forum-category', [
            'category' => $category,
            'threads' => $threads,
        ]);
    }

    public function createThread(ForumCategory $category): View
    {
        return view('community.create-thread', [
            'category' => $category,
        ]);
    }

    public function storeThread(Request $request, ForumCategory $category): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'min:5', 'max:150'],
            'content' => ['required', 'string', 'min:15', 'max:10000'],
        ]);

        $slug = Str::slug($validated['title']).'-'.Str::random(5);

        $thread = ForumThread::create([
            'forum_category_id' => $category->id,
            'user_id' => Auth::id(),
            'title' => $validated['title'],
            'slug' => $slug,
            'content' => $validated['content'],
            'is_pinned' => false,
            'is_locked' => false,
        ]);

        return redirect()->route('forum.thread', $thread->slug)->with('success', '¡Tema publicado correctamente!');
    }

    public function showThread(string $slug): View
    {
        $thread = ForumThread::where('slug', $slug)
            ->with(['author', 'category', 'posts.author'])
            ->firstOrFail();

        $thread->increment('views_count');

        return view('community.thread-show', [
            'thread' => $thread,
        ]);
    }

    public function storePost(Request $request, ForumThread $thread): RedirectResponse
    {
        if ($thread->is_locked) {
            return back()->with('error', 'Este tema se encuentra cerrado por moderación.');
        }

        $validated = $request->validate([
            'content' => ['required', 'string', 'min:3', 'max:5000'],
        ]);

        $thread->posts()->create([
            'user_id' => Auth::id(),
            'content' => $validated['content'],
        ]);

        return back()->with('success', 'Respuesta publicada con éxito.');
    }

    public function chatRoom(): View
    {
        return view('community.chat');
    }

    public function getChatMessages(): JsonResponse
    {
        $messages = ChatMessage::with('user')
            ->latest()
            ->take(50)
            ->get()
            ->reverse()
            ->values()
            ->map(function ($msg) {
                return [
                    'id' => $msg->id,
                    'user_id' => $msg->user_id,
                    'user_name' => $msg->user ? $msg->user->name : 'Usuario',
                    'user_avatar' => $msg->user ? $msg->user->avatar_url : '',
                    'user_role' => $msg->user ? $msg->user->role : 'user',
                    'riot_id' => $msg->user ? $msg->user->riot_id : null,
                    'message' => e($msg->message),
                    'time' => $msg->created_at->format('H:i'),
                ];
            });

        return response()->json(['messages' => $messages]);
    }

    public function sendChatMessage(Request $request): JsonResponse|RedirectResponse
    {
        $validated = $request->validate([
            'message' => ['required', 'string', 'min:1', 'max:500'],
        ]);

        $user = Auth::user();

        $msg = ChatMessage::create([
            'user_id' => $user->id,
            'channel' => 'general',
            'message' => $validated['message'],
        ]);

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => [
                    'id' => $msg->id,
                    'user_id' => $user->id,
                    'user_name' => $user->name,
                    'user_avatar' => $user->avatar_url,
                    'user_role' => $user->role,
                    'riot_id' => $user->riot_id,
                    'message' => e($msg->message),
                    'time' => $msg->created_at->format('H:i'),
                ],
            ]);
        }

        return back();
    }
}
