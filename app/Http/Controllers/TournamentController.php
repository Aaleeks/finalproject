<?php

namespace App\Http\Controllers;

use App\Models\Tournament;
use App\Models\TournamentMatch;
use App\Models\TournamentParticipant;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class TournamentController extends Controller
{
    public function index(Request $request): View
    {
        $query = Tournament::query()->withCount('participants');

        if ($request->filled('game')) {
            $query->where('game', $request->game);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('search')) {
            $query->where('title', 'like', '%'.$request->search.'%');
        }

        $tournaments = $query->orderBy('start_date', 'asc')->paginate(9)->withQueryString();
        $games = Tournament::select('game')->distinct()->pluck('game');

        return view('tournaments.index', [
            'tournaments' => $tournaments,
            'games' => $games,
            'currentFilter' => $request->only(['game', 'status', 'search']),
        ]);
    }

    public function show(Tournament $tournament): View
    {
        $tournament->load(['participants.user', 'matches.player1', 'matches.player2', 'matches.winner', 'winner']);

        $isUserRegistered = Auth::check() ? $tournament->isUserRegistered(Auth::id()) : false;
        $matchesByRound = $tournament->matches->groupBy('round');

        return view('tournaments.show', [
            'tournament' => $tournament,
            'isUserRegistered' => $isUserRegistered,
            'matchesByRound' => $matchesByRound,
        ]);
    }

    public function join(Request $request, Tournament $tournament): RedirectResponse
    {
        $user = Auth::user();

        if ($tournament->status !== 'open') {
            return back()->with('error', 'Las inscripciones para este torneo no están abiertas.');
        }

        if ($tournament->isUserRegistered($user->id)) {
            return back()->with('error', 'Ya estás inscrito en este torneo.');
        }

        if ($tournament->isFull()) {
            return back()->with('error', 'El torneo ha alcanzado el límite máximo de participantes.');
        }

        // Create participant
        $count = $tournament->participants()->count();
        TournamentParticipant::create([
            'tournament_id' => $tournament->id,
            'user_id' => $user->id,
            'seed' => $count + 1,
            'status' => 'registered',
            'registered_at' => now(),
        ]);

        // If tournament reaches max participants, auto-generate round 1 brackets
        if ($tournament->participants()->count() >= $tournament->max_participants) {
            $this->generateBrackets($tournament);
            $tournament->update(['status' => 'in_progress']);
        }

        return back()->with('success', '¡Te has inscrito con éxito en '.$tournament->title.'!');
    }

    public function leave(Tournament $tournament): RedirectResponse
    {
        $user = Auth::user();

        if ($tournament->status !== 'open') {
            return back()->with('error', 'No puedes abandonar un torneo que ya ha comenzado o finalizado.');
        }

        $tournament->participants()->where('user_id', $user->id)->delete();

        return back()->with('info', 'Has cancelado tu inscripción en el torneo.');
    }

    public function brackets(Tournament $tournament): View
    {
        $tournament->load(['matches.player1', 'matches.player2', 'matches.winner', 'winner']);
        $matchesByRound = $tournament->matches->groupBy('round');

        return view('tournaments.brackets', [
            'tournament' => $tournament,
            'matchesByRound' => $matchesByRound,
        ]);
    }

    public function generateBrackets(Tournament $tournament): void
    {
        // Remove existing matches
        $tournament->matches()->delete();

        $participants = $tournament->participants()->inRandomOrder()->get();
        $total = $participants->count();

        if ($total < 2) {
            return;
        }

        // Generate Round 1 matches
        $round = 1;
        $matchNumber = 1;

        for ($i = 0; $i < $total; $i += 2) {
            $p1 = $participants[$i]->user_id ?? null;
            $p2 = $participants[$i + 1]->user_id ?? null;

            TournamentMatch::create([
                'tournament_id' => $tournament->id,
                'round' => $round,
                'round_name' => $total <= 4 ? 'Semifinales' : 'Cuartos de final',
                'match_number' => $matchNumber++,
                'player1_id' => $p1,
                'player2_id' => $p2,
                'status' => ($p1 && $p2) ? 'ready' : 'pending',
                'scheduled_at' => $tournament->start_date->copy()->addHours($matchNumber),
            ]);
        }
    }
}
