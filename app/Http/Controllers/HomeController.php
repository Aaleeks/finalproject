<?php

namespace App\Http\Controllers;

use App\Models\AdBanner;
use App\Models\ForumThread;
use App\Models\Product;
use App\Models\Tournament;
use App\Models\TournamentMatch;
use App\Models\User;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        $featuredTournaments = Tournament::whereIn('status', ['open', 'in_progress'])
            ->withCount('participants')
            ->orderBy('start_date', 'asc')
            ->take(3)
            ->get();

        $featuredProducts = Product::where('is_active', true)->take(4)->get();
        $recentThreads = ForumThread::with(['author', 'category'])->withCount('posts')->latest()->take(4)->get();

        $headerBanner = AdBanner::where('position', 'header')->where('is_active', true)->first();
        $sidebarBanner = AdBanner::where('position', 'sidebar')->where('is_active', true)->first();

        $stats = [
            'users' => User::count(),
            'tournaments' => Tournament::count(),
            'prize_money' => '5.250 €',
            'matches' => TournamentMatch::count(),
        ];

        return view('home', compact(
            'featuredTournaments',
            'featuredProducts',
            'recentThreads',
            'headerBanner',
            'sidebarBanner',
            'stats'
        ));
    }
}
