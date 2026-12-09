@extends('layouts.admin')

@section('page_title', 'Validación de Partidas & Arbitraje')

@section('content')
<div class="space-y-6">
    <!-- Filter -->
    <div class="bg-[#111827] border border-slate-800 p-4 rounded-2xl shadow-lg">
        <form method="GET" action="{{ route('admin.matches') }}" class="grid grid-cols-1 sm:grid-cols-12 gap-4">
            <div class="sm:col-span-6">
                <select name="tournament_id" class="w-full px-3.5 py-2 rounded-xl bg-slate-900 border border-slate-700 text-xs text-white">
                    <option value="">Todos los Torneos</option>
                    @foreach($tournaments as $t)
                        <option value="{{ $t->id }}" {{ request('tournament_id') == $t->id ? 'selected' : '' }}>{{ $t->title }}</option>
                    @endforeach
                </select>
            </div>

            <div class="sm:col-span-4">
                <select name="status" class="w-full px-3.5 py-2 rounded-xl bg-slate-900 border border-slate-700 text-xs text-white">
                    <option value="">Cualquier Estado de Partida</option>
                    <option value="dispute" {{ request('status') === 'dispute' ? 'selected' : '' }}>En Disputa / Conflicto</option>
                    <option value="ongoing" {{ request('status') === 'ongoing' ? 'selected' : '' }}>En Juego</option>
                    <option value="finished" {{ request('status') === 'finished' ? 'selected' : '' }}>Finalizadas</option>
                    <option value="ready" {{ request('status') === 'ready' ? 'selected' : '' }}>Listas para Jugar</option>
                </select>
            </div>

            <div class="sm:col-span-2">
                <button type="submit" class="w-full py-2 px-4 rounded-xl font-gaming text-xs font-bold text-black bg-amber-400 hover:bg-amber-300">
                    FILTRAR
                </button>
            </div>
        </form>
    </div>

    <!-- Matches Table -->
    <div class="bg-[#111827] border border-slate-800 rounded-2xl overflow-hidden shadow-xl">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-slate-900/90 text-slate-400 font-bold uppercase border-b border-slate-800">
                    <tr>
                        <th class="p-4">Torneo / Ronda</th>
                        <th class="p-4">Contrincantes</th>
                        <th class="p-4 text-center">Marcador & Ganador</th>
                        <th class="p-4 text-center">Estado</th>
                        <th class="p-4 text-right">Arbitraje / Guardar</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-800">
                    @forelse($matches as $m)
                        <tr class="hover:bg-slate-900/40 transition-colors {{ $m->status === 'dispute' ? 'bg-rose-950/20' : '' }}">
                            <td class="p-4">
                                <div class="font-bold text-white">{{ $m->tournament->title }}</div>
                                <div class="text-[11px] text-cyan-400">{{ $m->round_name }} • Match #{{ $m->match_number }}</div>
                                @if($m->dispute_reason)
                                    <div class="text-[10px] text-rose-400 mt-1">⚠️ Disputa: "{{ $m->dispute_reason }}"</div>
                                @endif
                            </td>

                            <td class="p-4 space-y-1">
                                <div class="flex items-center space-x-1.5 {{ $m->winner_id === $m->player1_id ? 'text-emerald-400 font-bold' : 'text-slate-300' }}">
                                    <span>P1:</span>
                                    <span>{{ $m->player1 ? $m->player1->name : 'Pendiente' }}</span>
                                    @if($m->winner_id === $m->player1_id) <span>🏆</span> @endif
                                </div>
                                <div class="flex items-center space-x-1.5 {{ $m->winner_id === $m->player2_id ? 'text-emerald-400 font-bold' : 'text-slate-300' }}">
                                    <span>P2:</span>
                                    <span>{{ $m->player2 ? $m->player2->name : 'Pendiente' }}</span>
                                    @if($m->winner_id === $m->player2_id) <span>🏆</span> @endif
                                </div>
                            </td>

                            <td class="p-4">
                                <form action="{{ route('admin.matches.update', $m->id) }}" method="POST" id="matchForm{{ $m->id }}" class="flex items-center justify-center space-x-2">
                                    @csrf
                                    @method('PUT')
                                    <input type="number" name="player1_score" min="0" value="{{ $m->player1_score }}"
                                           class="w-12 px-2 py-1 rounded bg-slate-900 border border-slate-700 text-center font-bold text-white text-xs">
                                    <span class="text-slate-600">-</span>
                                    <input type="number" name="player2_score" min="0" value="{{ $m->player2_score }}"
                                           class="w-12 px-2 py-1 rounded bg-slate-900 border border-slate-700 text-center font-bold text-white text-xs">
                            </td>

                            <td class="p-4 text-center">
                                    <select name="status" class="px-2 py-1 rounded text-xs bg-slate-900 border border-slate-700 text-slate-200">
                                        <option value="pending" {{ $m->status === 'pending' ? 'selected' : '' }}>Pendiente</option>
                                        <option value="ready" {{ $m->status === 'ready' ? 'selected' : '' }}>Listo</option>
                                        <option value="ongoing" {{ $m->status === 'ongoing' ? 'selected' : '' }}>En Juego</option>
                                        <option value="dispute" {{ $m->status === 'dispute' ? 'selected' : '' }}>Disputa</option>
                                        <option value="finished" {{ $m->status === 'finished' ? 'selected' : '' }}>Finalizado</option>
                                    </select>

                                    <select name="winner_id" class="px-2 py-1 rounded text-xs bg-slate-900 border border-slate-700 text-emerald-400 mt-1 block w-full">
                                        <option value="">Sin ganador</option>
                                        @if($m->player1)
                                            <option value="{{ $m->player1->id }}" {{ $m->winner_id === $m->player1_id ? 'selected' : '' }}>Ganador: {{ $m->player1->name }}</option>
                                        @endif
                                        @if($m->player2)
                                            <option value="{{ $m->player2->id }}" {{ $m->winner_id === $m->player2_id ? 'selected' : '' }}>Ganador: {{ $m->player2->name }}</option>
                                        @endif
                                    </select>
                            </td>

                            <td class="p-4 text-right space-x-2">
                                    <button type="submit" class="px-3 py-1 rounded-lg bg-amber-400 hover:bg-amber-300 text-black font-bold text-xs">
                                        Guardar
                                    </button>
                                </form>

                                <a href="{{ route('matches.show', $m->id) }}" target="_blank" class="px-2.5 py-1 rounded-lg bg-slate-800 hover:bg-slate-700 text-cyan-300 text-xs font-semibold inline-block">
                                    Ver Sala →
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="py-12 text-center text-slate-500">No hay partidas coincidentes.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div>
        {{ $matches->links() }}
    </div>
</div>
@endsection

