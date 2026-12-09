@extends('layouts.app')

@section('title', 'Torneos de Videojuegos')

@section('content')
<div class="py-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <!-- Header -->
    <div class="mb-8">
        <h1 class="font-gaming text-3xl sm:text-4xl font-extrabold text-white tracking-wide">CIRCUITO DE TORNEOS</h1>
        <p class="text-xs sm:text-sm text-slate-400 mt-2">Inscríbete gratis o accede a los torneos VIP para ganar premios en metálico</p>
    </div>

    <!-- Filter Bar -->
    <div class="bg-[#111827] border border-slate-800 rounded-2xl p-4 mb-8 shadow-lg">
        <form method="GET" action="{{ route('tournaments.index') }}" class="grid grid-cols-1 sm:grid-cols-12 gap-4">
            <!-- Search -->
            <div class="sm:col-span-5">
                <input type="text" name="search" value="{{ $currentFilter['search'] ?? '' }}"
                       placeholder="Buscar por nombre de torneo..."
                       class="w-full px-4 py-2.5 rounded-xl bg-slate-900 border border-slate-700/80 text-white placeholder-slate-500 text-xs focus:outline-none focus:border-cyan-500">
            </div>

            <!-- Game Select -->
            <div class="sm:col-span-3">
                <select name="game" class="w-full px-4 py-2.5 rounded-xl bg-slate-900 border border-slate-700/80 text-white text-xs focus:outline-none focus:border-cyan-500">
                    <option value="">Todos los Videojuegos</option>
                    @foreach($games as $game)
                        <option value="{{ $game }}" {{ ($currentFilter['game'] ?? '') === $game ? 'selected' : '' }}>{{ $game }}</option>
                    @endforeach
                </select>
            </div>

            <!-- Status Select -->
            <div class="sm:col-span-2">
                <select name="status" class="w-full px-4 py-2.5 rounded-xl bg-slate-900 border border-slate-700/80 text-white text-xs focus:outline-none focus:border-cyan-500">
                    <option value="">Cualquier Estado</option>
                    <option value="open" {{ ($currentFilter['status'] ?? '') === 'open' ? 'selected' : '' }}>Abiertos</option>
                    <option value="in_progress" {{ ($currentFilter['status'] ?? '') === 'in_progress' ? 'selected' : '' }}>En Curso</option>
                    <option value="completed" {{ ($currentFilter['status'] ?? '') === 'completed' ? 'selected' : '' }}>Finalizados</option>
                </select>
            </div>

            <!-- Submit Filter -->
            <div class="sm:col-span-2 flex items-center space-x-2">
                <button type="submit" class="w-full py-2.5 px-4 rounded-xl font-gaming text-xs font-bold text-black bg-cyan-400 hover:bg-cyan-300 transition-all">
                    FILTRAR
                </button>
                @if(!empty($currentFilter['game']) || !empty($currentFilter['status']) || !empty($currentFilter['search']))
                    <a href="{{ route('tournaments.index') }}" class="px-3 py-2.5 rounded-xl bg-slate-800 hover:bg-slate-700 text-slate-300 text-xs font-semibold">
                        ✕
                    </a>
                @endif
            </div>
        </form>
    </div>

    <!-- Tournaments Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse($tournaments as $tournament)
            <div class="bg-[#111827] border border-slate-800 hover:border-cyan-500/40 rounded-2xl overflow-hidden transition-all duration-300 hover:-translate-y-1 flex flex-col justify-between shadow-xl group">
                <div>
                    <!-- Banner & Badges -->
                    <div class="relative h-48 overflow-hidden bg-slate-900">
                        <img src="{{ $tournament->banner ?? 'https://images.unsplash.com/photo-1542751371-adc38448a05e?w=800' }}" alt="{{ $tournament->title }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                        <div class="absolute inset-0 bg-gradient-to-t from-[#111827] via-transparent to-transparent"></div>

                        <span class="absolute top-3 left-3 px-2.5 py-1 rounded-lg text-xs font-bold uppercase tracking-wider bg-black/80 backdrop-blur-md text-cyan-400 border border-cyan-500/40">
                            {{ $tournament->game }}
                        </span>

                        <div class="absolute top-3 right-3 flex flex-col items-end gap-1">
                            <span class="px-2.5 py-1 rounded-lg text-xs font-bold font-gaming bg-emerald-950/90 backdrop-blur-md text-emerald-400 border border-emerald-500/40">
                                {{ $tournament->prize_pool }}
                            </span>
                            @if($tournament->is_vip)
                                <span class="px-2 py-0.5 rounded text-[10px] font-bold uppercase bg-amber-950 text-amber-300 border border-amber-700">
                                    VIP ({{ number_format($tournament->entry_fee, 2) }} €)
                                </span>
                            @else
                                <span class="px-2 py-0.5 rounded text-[10px] font-bold uppercase bg-slate-900/90 text-slate-300 border border-slate-700">
                                    Gratuito
                                </span>
                            @endif
                        </div>
                    </div>

                    <!-- Body -->
                    <div class="p-6 space-y-4">
                        <div>
                            <div class="flex items-center space-x-2 text-xs text-slate-400 mb-1">
                                <span>📅 {{ $tournament->start_date->format('d/m/Y H:i') }}</span>
                                <span>•</span>
                                <span class="uppercase font-semibold {{ $tournament->status === 'open' ? 'text-emerald-400' : ($tournament->status === 'in_progress' ? 'text-amber-400' : 'text-slate-400') }}">
                                    {{ $tournament->status === 'open' ? 'Inscripciones Abiertas' : ($tournament->status === 'in_progress' ? 'En Curso' : 'Finalizado') }}
                                </span>
                            </div>
                            <h3 class="font-gaming text-lg font-bold text-white group-hover:text-cyan-400 transition-colors">
                                {{ $tournament->title }}
                            </h3>
                        </div>

                        <p class="text-xs text-slate-400 line-clamp-2 leading-relaxed">
                            {{ $tournament->description }}
                        </p>

                        <!-- Slots Progress -->
                        <div class="space-y-1.5 pt-1">
                            <div class="flex items-center justify-between text-xs text-slate-400">
                                <span>Plazas Ocupadas:</span>
                                <span class="font-semibold text-slate-200">{{ $tournament->participants_count }} / {{ $tournament->max_participants }}</span>
                            </div>
                            <div class="w-full h-2 rounded-full bg-slate-800 overflow-hidden">
                                @php $pct = min(100, round(($tournament->participants_count / $tournament->max_participants) * 100)); @endphp
                                <div class="h-full bg-gradient-to-r from-cyan-500 to-indigo-500 rounded-full" style="width: {{ $pct }}%"></div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Action Button -->
                <div class="p-6 pt-0">
                    <a href="{{ route('tournaments.show', $tournament->slug) }}" class="w-full py-3 px-4 rounded-xl text-center block font-tech text-sm font-bold tracking-wider uppercase text-cyan-300 bg-cyan-950/60 hover:bg-cyan-900/80 border border-cyan-800/50 transition-all shadow-md">
                        Ver Torneo & Brackets →
                    </a>
                </div>
            </div>
        @empty
            <div class="col-span-full py-16 text-center bg-[#111827] border border-slate-800 rounded-2xl">
                <svg class="w-12 h-12 text-slate-600 mx-auto mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                <h3 class="font-gaming text-lg font-bold text-slate-300">No se encontraron torneos</h3>
                <p class="text-xs text-slate-400 mt-1">Prueba a cambiar los filtros de juego o estado</p>
            </div>
        @endforelse
    </div>

    <!-- Pagination -->
    <div class="mt-8">
        {{ $tournaments->links() }}
    </div>
</div>
@endsection

