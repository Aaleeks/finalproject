<?php

namespace App\Http\Controllers;

use App\Models\Report;
use App\Models\TournamentMatch;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Illuminate\View\View;

class MatchController extends Controller
{
    public function show(TournamentMatch $match): View
    {
        $match->load([
            'tournament',
            'player1',
            'player2',
            'winner',
            'messages.user',
        ]);

        $user = Auth::user();
        $isParticipant = $user ? $match->isParticipant($user->id) : false;
        $canModerate = $user ? $user->canModerate() : false;

        return view('matches.show', [
            'match' => $match,
            'isParticipant' => $isParticipant,
            'canModerate' => $canModerate,
        ]);
    }

    public function sendMessage(Request $request, TournamentMatch $match): JsonResponse|RedirectResponse
    {
        $user = Auth::user();

        if (! $match->isParticipant($user->id) && ! $user->canModerate()) {
            abort(403, 'No tienes permiso para enviar mensajes en esta sala de partida.');
        }

        $validated = $request->validate([
            'message' => ['required', 'string', 'max:500'],
        ]);

        $message = $match->messages()->create([
            'user_id' => $user->id,
            'message' => $validated['message'],
        ]);

        $message->load('user');

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => [
                    'id' => $message->id,
                    'user_id' => $message->user_id,
                    'user_name' => $message->user->name,
                    'user_avatar' => $message->user->avatar_url,
                    'text' => $message->message,
                    'time' => $message->created_at->format('H:i'),
                ],
            ]);
        }

        return back()->with('success', 'Mensaje enviado.');
    }

    public function getMessages(TournamentMatch $match): JsonResponse
    {
        $messages = $match->messages()->with('user')->get()->map(function ($msg) {
            return [
                'id' => $msg->id,
                'user_id' => $msg->user_id,
                'user_name' => $msg->user->name,
                'user_avatar' => $msg->user->avatar_url,
                'text' => $msg->message,
                'time' => $msg->created_at->format('H:i'),
            ];
        });

        return response()->json(['messages' => $messages]);
    }

    public function submitResult(Request $request, TournamentMatch $match): RedirectResponse
    {
        $user = Auth::user();

        if (! $match->isParticipant($user->id) && ! $user->canModerate()) {
            abort(403, 'Solo los participantes o administradores pueden reportar el resultado.');
        }

        $validated = $request->validate([
            'player1_score' => ['required', 'integer', 'min:0', 'max:99'],
            'player2_score' => ['required', 'integer', 'min:0', 'max:99'],
            'proof_image' => ['nullable', 'image', 'max:4096'],
        ]);

        $data = [
            'player1_score' => $validated['player1_score'],
            'player2_score' => $validated['player2_score'],
        ];

        if ($request->hasFile('proof_image')) {
            $data['proof_image'] = $request->file('proof_image')->store('match_proofs', 'public');
        }

        if ($validated['player1_score'] > $validated['player2_score']) {
            $data['winner_id'] = $match->player1_id;
            $data['status'] = 'finished';
        } elseif ($validated['player2_score'] > $validated['player1_score']) {
            $data['winner_id'] = $match->player2_id;
            $data['status'] = 'finished';
        } else {
            return back()->withErrors(['player1_score' => 'Debe haber un ganador claro para avanzar en el torneo (no se permiten empates).']);
        }

        $match->update($data);

        // Check if next round can be seeded
        $this->advanceTournamentWinner($match);

        return back()->with('success', 'Resultado registrado y validado correctamente.');
    }

    public function reportDispute(Request $request, TournamentMatch $match): RedirectResponse
    {
        $user = Auth::user();

        if (! $match->isParticipant($user->id)) {
            abort(403, 'Solo los participantes de la partida pueden abrir una disputa.');
        }

        $validated = $request->validate([
            'dispute_reason' => ['required', 'string', 'min:10', 'max:1000'],
        ]);

        $match->update([
            'status' => 'dispute',
            'dispute_reason' => $validated['dispute_reason'],
        ]);

        // Create official report for admin review
        $opponentId = ($match->player1_id === $user->id) ? $match->player2_id : $match->player1_id;

        Report::create([
            'reporter_id' => $user->id,
            'reported_user_id' => $opponentId,
            'reportable_type' => 'match',
            'reportable_id' => $match->id,
            'reason' => 'Disputa de partida: '.Str::limit($validated['dispute_reason'], 80),
            'details' => $validated['dispute_reason'],
            'status' => 'pending',
        ]);

        return back()->with('warning', 'Se ha abierto una disputa formal. Un árbitro o administrador revisará la partida.');
    }

    protected function advanceTournamentWinner(TournamentMatch $match): void
    {
        $tournament = $match->tournament;
        $nextRound = $match->round + 1;

        // Find or create next match
        $allMatchesInCurrentRound = $tournament->matches()->where('round', $match->round)->get();
        $allFinished = $allMatchesInCurrentRound->every(fn ($m) => $m->status === 'finished');

        if ($allFinished) {
            $winners = $allMatchesInCurrentRound->pluck('winner_id')->filter()->values();

            if ($winners->count() === 1) {
                // We have the tournament champion!
                $tournament->update([
                    'status' => 'completed',
                    'winner_id' => $winners->first(),
                ]);
            } elseif ($winners->count() > 1) {
                // Check if next round matches already exist
                $existingNextRound = $tournament->matches()->where('round', $nextRound)->count();

                if ($existingNextRound === 0) {
                    $nextMatchNum = $tournament->matches()->max('match_number') + 1;
                    $roundName = $winners->count() <= 2 ? 'Gran Final' : 'Semifinales (Ronda '.$nextRound.')';

                    for ($i = 0; $i < $winners->count(); $i += 2) {
                        TournamentMatch::create([
                            'tournament_id' => $tournament->id,
                            'round' => $nextRound,
                            'round_name' => $roundName,
                            'match_number' => $nextMatchNum++,
                            'player1_id' => $winners[$i] ?? null,
                            'player2_id' => $winners[$i + 1] ?? null,
                            'status' => ($winners[$i] && isset($winners[$i + 1])) ? 'ready' : 'pending',
                            'scheduled_at' => now()->addDay(),
                        ]);
                    }
                }
            }
        }
    }
}
