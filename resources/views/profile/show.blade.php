@extends('layouts.app')

@section('title', 'Perfil de ' . $user->name)

@section('content')
<div class="py-10 max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">
    <!-- Header Card -->
    <div class="bg-[#111827] border border-slate-800 rounded-2xl p-6 sm:p-8 shadow-2xl relative overflow-hidden">
        <div class="flex flex-col sm:flex-row items-center sm:items-start space-y-4 sm:space-y-0 sm:space-x-6 text-center sm:text-left">
            <img src="{{ $user->avatar_url }}" alt="{{ $user->name }}" class="w-24 h-24 rounded-2xl object-cover border-2 border-cyan-500/50 shadow-xl shadow-cyan-500/20 shrink-0">

            <div class="space-y-2 flex-grow">
                <div class="flex flex-wrap items-center justify-center sm:justify-start gap-2">
                    <h1 class="font-gaming text-2xl sm:text-3xl font-extrabold text-white">{{ $user->name }}</h1>
                    <span class="px-2.5 py-0.5 rounded text-xs font-bold uppercase {{ $user->role === 'admin' ? 'bg-red-950 text-red-400 border border-red-800' : ($user->role === 'moderator' ? 'bg-purple-950 text-purple-400 border border-purple-800' : 'bg-cyan-950 text-cyan-400 border border-cyan-800') }}">
                        {{ $user->role }}
                    </span>
                    @if($user->is_banned)
                        <span class="px-2.5 py-0.5 rounded text-xs font-bold uppercase bg-rose-950 text-rose-400 border border-rose-800">Sancionado</span>
                    @endif
                </div>

                <p class="text-xs sm:text-sm text-slate-300 max-w-2xl leading-relaxed">
                    {{ $user->bio ?? 'Este jugador aún no ha escrito una biografía.' }}
                </p>

                <!-- Game IDs Badges -->
                <div class="flex flex-wrap items-center justify-center sm:justify-start gap-2 pt-2">
                    @if($user->riot_id)
                        <span class="px-2.5 py-1 rounded-lg bg-slate-900 border border-slate-800 text-xs font-semibold text-rose-300">
                            Riot ID: <strong>{{ $user->riot_id }}</strong>
                        </span>
                    @endif
                    @if($user->steam_id)
                        <span class="px-2.5 py-1 rounded-lg bg-slate-900 border border-slate-800 text-xs font-semibold text-sky-300">
                            Steam: <strong>{{ $user->steam_id }}</strong>
                        </span>
                    @endif
                    @if($user->discord_tag)
                        <span class="px-2.5 py-1 rounded-lg bg-slate-900 border border-slate-800 text-xs font-semibold text-indigo-300">
                            Discord: <strong>{{ $user->discord_tag }}</strong>
                        </span>
                    @endif
                </div>
            </div>

            @if(Auth::id() === $user->id)
                <div>
                    <a href="{{ route('profile.edit') }}" class="px-4 py-2 rounded-xl text-xs font-semibold text-cyan-400 hover:text-white bg-slate-900 hover:bg-slate-800 border border-slate-700 transition-all inline-block">
                        Editar Perfil
                    </a>
                </div>
            @endif
        </div>
    </div>

    <!-- Stats & Activity Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
        <!-- Tournaments Entered -->
        <div class="bg-[#111827] border border-slate-800 rounded-2xl p-6 shadow-xl space-y-4">
            <h3 class="font-gaming text-base font-bold text-white tracking-wide">TORNEOS DISPUTADOS</h3>

            <div class="space-y-3">
                @forelse($participations as $part)
                    <div class="p-3 rounded-xl bg-slate-900/60 border border-slate-800/80 flex items-center justify-between">
                        <div>
                            <a href="{{ route('tournaments.show', $part->tournament->slug) }}" class="font-bold text-xs text-white hover:text-cyan-400 transition-colors">
                                {{ $part->tournament->title }}
                            </a>
                            <div class="text-[10px] text-slate-400">{{ $part->tournament->game }} • {{ $part->tournament->start_date->format('d/m/Y') }}</div>
                        </div>
                        <span class="text-xs font-gaming font-bold text-cyan-400">Seed #{{ $part->seed }}</span>
                    </div>
                @empty
                    <p class="text-xs text-slate-500 py-4 text-center">No ha participado en ningún torneo todavía.</p>
                @endforelse
            </div>
        </div>

        <!-- Recent Matches -->
        <div class="bg-[#111827] border border-slate-800 rounded-2xl p-6 shadow-xl space-y-4">
            <h3 class="font-gaming text-base font-bold text-white tracking-wide">ÚLTIMAS PARTIDAS</h3>

            <div class="space-y-3">
                @forelse($recentMatches as $m)
                    <div class="p-3 rounded-xl bg-slate-900/60 border border-slate-800/80 flex items-center justify-between">
                        <div class="space-y-0.5">
                            <span class="text-[10px] text-slate-500 uppercase">{{ $m->tournament->title }}</span>
                            <div class="text-xs font-bold text-white">
                                {{ $m->player1 ? $m->player1->name : '?' }} vs {{ $m->player2 ? $m->player2->name : '?' }}
                            </div>
                        </div>
                        <div class="text-right">
                            <span class="font-gaming text-xs font-bold text-cyan-400">{{ $m->player1_score }} - {{ $m->player2_score }}</span>
                            <a href="{{ route('matches.show', $m->id) }}" class="block text-[10px] text-cyan-400 hover:underline">Ver sala</a>
                        </div>
                    </div>
                @empty
                    <p class="text-xs text-slate-500 py-4 text-center">No hay partidas registradas.</p>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection

