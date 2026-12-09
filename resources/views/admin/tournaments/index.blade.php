@extends('layouts.admin')

@section('page_title', 'Gestión de Torneos & Brackets')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h2 class="font-gaming text-lg font-bold text-white">TORNEOS Y COMPETICIONES</h2>
            <p class="text-xs text-slate-400 mt-0.5">Controla las fases de competición y genera los emparejamientos en un clic</p>
        </div>
        <a href="{{ route('admin.tournaments.create') }}" class="px-5 py-2.5 rounded-xl font-gaming text-xs font-bold text-black bg-amber-400 hover:bg-amber-300 shadow-md transition-all self-start sm:self-auto">
            + CREAR NUEVO TORNEO
        </a>
    </div>

    <!-- Tournaments Table -->
    <div class="bg-[#111827] border border-slate-800 rounded-2xl overflow-hidden shadow-xl">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-slate-900/90 text-slate-400 font-bold uppercase border-b border-slate-800">
                    <tr>
                        <th class="p-4">Torneo / Juego</th>
                        <th class="p-4">Premio / Formato</th>
                        <th class="p-4 text-center">Inscripciones</th>
                        <th class="p-4 text-center">Estado</th>
                        <th class="p-4 text-right">Acciones de Torneo</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-800">
                    @forelse($tournaments as $t)
                        <tr class="hover:bg-slate-900/40 transition-colors">
                            <td class="p-4">
                                <div class="flex items-center space-x-3">
                                    <img src="{{ $t->banner }}" class="w-12 h-12 rounded-xl object-cover border border-slate-800 shrink-0">
                                    <div>
                                        <a href="{{ route('tournaments.show', $t->slug) }}" target="_blank" class="font-bold text-white hover:text-cyan-400 transition-colors">
                                            {{ $t->title }}
                                        </a>
                                        <div class="text-[11px] text-cyan-400 font-semibold">{{ $t->game }}</div>
                                        <div class="text-[10px] text-slate-500">Inicio: {{ $t->start_date->format('d/m/Y H:i') }}</div>
                                    </div>
                                </div>
                            </td>

                            <td class="p-4 space-y-1">
                                <div class="font-gaming font-bold text-emerald-400">{{ $t->prize_pool }}</div>
                                <span class="inline-block px-2 py-0.2 rounded text-[10px] font-bold uppercase {{ $t->is_vip ? 'bg-amber-950 text-amber-300 border border-amber-800' : 'bg-slate-800 text-slate-400' }}">
                                    {{ $t->is_vip ? 'VIP (' . number_format($t->entry_fee, 2) . ' €)' : 'Gratis' }}
                                </span>
                            </td>

                            <td class="p-4 text-center">
                                <span class="font-gaming font-bold text-white">{{ $t->participants_count }}</span>
                                <span class="text-slate-400">/ {{ $t->max_participants }}</span>
                            </td>

                            <td class="p-4 text-center">
                                <span class="px-2.5 py-1 rounded-full text-[10px] font-bold uppercase {{ $t->status === 'open' ? 'bg-emerald-950 text-emerald-400 border border-emerald-800' : ($t->status === 'in_progress' ? 'bg-amber-950 text-amber-400 border border-amber-800' : ($t->status === 'completed' ? 'bg-cyan-950 text-cyan-300 border border-cyan-800' : 'bg-slate-800 text-slate-400')) }}">
                                    {{ $t->status }}
                                </span>
                            </td>

                            <td class="p-4 text-right space-x-2">
                                <!-- Generate Brackets Button -->
                                <form action="{{ route('admin.tournaments.brackets', $t->id) }}" method="POST" class="inline-block" onsubmit="return confirm('¿Generar emparejamientos automáticos para {{ $t->title }}? Esto sobrescribirá las partidas previas si existían.');">
                                    @csrf
                                    <button type="submit" class="px-3 py-1 rounded-lg bg-indigo-950 hover:bg-indigo-900 border border-indigo-800 text-indigo-300 text-xs font-semibold" title="Generar Llaves de Brackets">
                                        ⚡ Brackets
                                    </button>
                                </form>

                                <!-- Edit -->
                                <a href="{{ route('admin.tournaments.edit', $t->id) }}" class="px-2.5 py-1 rounded-lg bg-slate-800 hover:bg-slate-700 text-slate-200 text-xs font-semibold inline-block">
                                    Editar
                                </a>

                                <!-- Delete -->
                                <form action="{{ route('admin.tournaments.delete', $t->id) }}" method="POST" class="inline-block" onsubmit="return confirm('¿Eliminar torneo definitivamente?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="p-1 rounded text-slate-500 hover:text-rose-400">
                                        🗑️
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="py-12 text-center text-slate-500">No hay torneos registrados.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div>
        {{ $tournaments->links() }}
    </div>
</div>
@endsection

