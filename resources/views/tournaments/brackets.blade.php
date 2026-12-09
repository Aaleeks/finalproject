@extends('layouts.app')

@section('title', 'Cuadro de Brackets - ' . $tournament->title)

@section('content')
<div class="py-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-8">
        <div>
            <div class="flex items-center space-x-2 text-xs text-slate-400 mb-1">
                <a href="{{ route('tournaments.show', $tournament->slug) }}" class="text-cyan-400 hover:underline">← Volver al torneo</a>
                <span>•</span>
                <span>{{ $tournament->game }}</span>
            </div>
            <h1 class="font-gaming text-2xl sm:text-4xl font-extrabold text-white tracking-wide">
                BRACKETS: {{ $tournament->title }}
            </h1>
        </div>

        @if($tournament->winner)
            <div class="p-3 px-5 rounded-2xl bg-gradient-to-r from-amber-950 to-yellow-950 border border-amber-500/50 flex items-center space-x-3 shadow-xl">
                <div class="text-2xl">🏆</div>
                <div>
                    <div class="text-[10px] font-bold font-gaming uppercase tracking-wider text-amber-400">Campeón del Torneo</div>
                    <div class="text-sm font-extrabold text-white">{{ $tournament->winner->name }}</div>
                </div>
            </div>
        @endif
    </div>

    <!-- Brackets Tree Container (Horizontal Scrollable) -->
    <div class="bg-[#0b101d] border border-slate-800 rounded-2xl p-6 sm:p-8 overflow-x-auto shadow-2xl">
        @if($matchesByRound->isEmpty())
            <div class="text-center py-16">
                <div class="w-16 h-16 rounded-2xl bg-slate-900 border border-slate-800 flex items-center justify-center mx-auto text-2xl mb-4">
                    🎮
                </div>
                <h3 class="font-gaming text-lg font-bold text-slate-300">Cuadro de brackets no generado</h3>
                <p class="text-xs text-slate-400 mt-1 max-w-md mx-auto">
                    Los emparejamientos y llaves se generan automáticamente cuando el torneo completa sus plazas o cuando el administrador inicia la fase final.
                </p>
                <div class="mt-6">
                    <a href="{{ route('tournaments.show', $tournament->slug) }}" class="px-5 py-2.5 rounded-xl text-xs font-gaming font-bold text-black bg-cyan-400 hover:bg-cyan-300 transition-all">
                        Ver Detalles del Torneo
                    </a>
                </div>
            </div>
        @else
            <div class="flex items-start gap-12 min-w-[700px] justify-around py-4">
                @foreach($matchesByRound as $roundNum => $matches)
                    <div class="flex-1 space-y-6">
                        <!-- Round Header -->
                        <div class="text-center pb-3 border-b border-slate-800">
                            <span class="font-gaming text-xs font-bold uppercase tracking-wider text-cyan-400">
                                {{ $matches->first()->round_name ?? ('Ronda ' . $roundNum) }}
                            </span>
                            <div class="text-[10px] text-slate-400 mt-0.5">{{ $matches->count() }} Partida(s)</div>
                        </div>

                        <!-- Matches in Round -->
                        <div class="space-y-6">
                            @foreach($matches as $match)
                                <div class="bg-[#111827] border {{ $match->status === 'dispute' ? 'border-rose-500/60 shadow-rose-950/40' : ($match->status === 'finished' ? 'border-slate-800 hover:border-slate-700' : 'border-cyan-500/40 shadow-cyan-950/30') }} rounded-xl p-3.5 shadow-lg space-y-2 transition-all">
                                    <div class="flex items-center justify-between text-[10px] text-slate-400 pb-1.5 border-b border-slate-800/80">
                                        <span class="font-bold">Match #{{ $match->match_number }}</span>
                                        <span class="uppercase font-bold {{ $match->status === 'finished' ? 'text-emerald-400' : ($match->status === 'ongoing' ? 'text-amber-400 animate-pulse' : ($match->status === 'dispute' ? 'text-rose-400' : 'text-slate-400')) }}">
                                            {{ $match->status === 'finished' ? 'Finalizado' : ($match->status === 'ongoing' ? 'En Juego' : ($match->status === 'dispute' ? 'Disputa' : 'Pendiente')) }}
                                        </span>
                                    </div>

                                    <!-- Player 1 -->
                                    <div class="flex items-center justify-between p-2 rounded-lg {{ $match->winner_id === $match->player1_id ? 'bg-emerald-950/50 border border-emerald-500/40' : 'bg-slate-900/60' }}">
                                        <div class="flex items-center space-x-2 truncate">
                                            @if($match->player1)
                                                <img src="{{ $match->player1->avatar_url }}" alt="{{ $match->player1->name }}" class="w-6 h-6 rounded-md object-cover border border-slate-700">
                                                <span class="text-xs font-bold text-white truncate {{ $match->winner_id === $match->player1_id ? 'text-emerald-300' : '' }}">
                                                    {{ $match->player1->name }}
                                                </span>
                                            @else
                                                <div class="w-6 h-6 rounded-md bg-slate-800 flex items-center justify-center text-[10px] text-slate-500">?</div>
                                                <span class="text-xs text-slate-500 italic">Por determinar</span>
                                            @endif
                                        </div>
                                        <div class="flex items-center space-x-1.5 pl-2">
                                            @if($match->winner_id === $match->player1_id)
                                                <span class="text-xs">🏆</span>
                                            @endif
                                            <span class="font-gaming text-xs font-bold px-2 py-0.5 rounded bg-slate-950 text-slate-200">
                                                {{ $match->player1_score }}
                                            </span>
                                        </div>
                                    </div>

                                    <!-- Player 2 -->
                                    <div class="flex items-center justify-between p-2 rounded-lg {{ $match->winner_id === $match->player2_id ? 'bg-emerald-950/50 border border-emerald-500/40' : 'bg-slate-900/60' }}">
                                        <div class="flex items-center space-x-2 truncate">
                                            @if($match->player2)
                                                <img src="{{ $match->player2->avatar_url }}" alt="{{ $match->player2->name }}" class="w-6 h-6 rounded-md object-cover border border-slate-700">
                                                <span class="text-xs font-bold text-white truncate {{ $match->winner_id === $match->player2_id ? 'text-emerald-300' : '' }}">
                                                    {{ $match->player2->name }}
                                                </span>
                                            @else
                                                <div class="w-6 h-6 rounded-md bg-slate-800 flex items-center justify-center text-[10px] text-slate-500">?</div>
                                                <span class="text-xs text-slate-500 italic">Por determinar</span>
                                            @endif
                                        </div>
                                        <div class="flex items-center space-x-1.5 pl-2">
                                            @if($match->winner_id === $match->player2_id)
                                                <span class="text-xs">🏆</span>
                                            @endif
                                            <span class="font-gaming text-xs font-bold px-2 py-0.5 rounded bg-slate-950 text-slate-200">
                                                {{ $match->player2_score }}
                                            </span>
                                        </div>
                                    </div>

                                    <!-- Link to Match Room -->
                                    <div class="pt-1">
                                        <a href="{{ route('matches.show', $match->id) }}" class="block w-full py-1.5 rounded-lg text-center text-[11px] font-bold text-cyan-400 hover:text-cyan-300 hover:bg-slate-800/80 transition-colors">
                                            Entrar a Sala de Partida →
                                        </a>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</div>
@endsection

