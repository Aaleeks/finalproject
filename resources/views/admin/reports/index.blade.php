@extends('layouts.admin')

@section('page_title', 'Centro de Moderación & Reportes')

@section('content')
<div class="space-y-6">
    <div class="flex items-center justify-between">
        <div>
            <h2 class="font-gaming text-lg font-bold text-white">INCIDENCIAS & REPORTES DE COMUNIDAD</h2>
            <p class="text-xs text-slate-400">Revisa quejas de comportamiento tóxico, spam, disputas de partidas y vulneración de normas</p>
        </div>
    </div>

    <!-- Filter -->
    <div class="bg-[#111827] border border-slate-800 p-4 rounded-2xl shadow-lg">
        <form method="GET" action="{{ route('admin.reports') }}" class="grid grid-cols-1 sm:grid-cols-12 gap-4">
            <div class="sm:col-span-10">
                <select name="status" class="w-full px-3.5 py-2 rounded-xl bg-slate-900 border border-slate-700 text-xs text-white">
                    <option value="">Todos los Estados</option>
                    <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>🚨 Pendientes de Moderación</option>
                    <option value="resolved" {{ request('status') === 'resolved' ? 'selected' : '' }}>Resueltos con Sanción / Acción</option>
                    <option value="dismissed" {{ request('status') === 'dismissed' ? 'selected' : '' }}>Desestimados / Falsas Alarmas</option>
                </select>
            </div>

            <div class="sm:col-span-2">
                <button type="submit" class="w-full py-2 px-4 rounded-xl font-gaming text-xs font-bold text-black bg-amber-400 hover:bg-amber-300">
                    FILTRAR
                </button>
            </div>
        </form>
    </div>

    <!-- Reports Table -->
    <div class="bg-[#111827] border border-slate-800 rounded-2xl overflow-hidden shadow-xl">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-slate-900/90 text-slate-400 font-bold uppercase border-b border-slate-800">
                    <tr>
                        <th class="p-4">Tipo / Reportado</th>
                        <th class="p-4">Reportado Por</th>
                        <th class="p-4">Motivo & Detalles</th>
                        <th class="p-4 text-center">Estado</th>
                        <th class="p-4 text-right">Acción de Moderador</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-800">
                    @forelse($reports as $rep)
                        <tr class="hover:bg-slate-900/40 transition-colors {{ $rep->status === 'pending' ? 'bg-rose-950/10' : '' }}">
                            <td class="p-4 space-y-1">
                                <span class="px-2 py-0.5 rounded text-[10px] font-bold uppercase bg-slate-800 text-cyan-400">
                                    {{ $rep->getTargetDescription() }}
                                </span>
                                @if($rep->reportedUser)
                                    <div class="font-bold text-white">
                                        Usuario: {{ $rep->reportedUser->name }}
                                        @if($rep->reportedUser->is_banned)
                                            <span class="text-rose-400 text-[10px]">(Ya Baneado)</span>
                                        @endif
                                    </div>
                                @endif
                                <div class="text-[10px] text-slate-500">{{ $rep->created_at->format('d/m/Y H:i') }}</div>
                            </td>

                            <td class="p-4">
                                <span class="font-bold text-slate-300">{{ $rep->reporter->name }}</span>
                                <div class="text-[10px] text-slate-500">{{ $rep->reporter->email }}</div>
                            </td>

                            <td class="p-4 max-w-xs space-y-1">
                                <div class="font-bold text-rose-300">{{ $rep->reason }}</div>
                                @if($rep->details)
                                    <div class="text-slate-400 italic text-[11px] leading-relaxed">"{{ $rep->details }}"</div>
                                @endif
                                @if($rep->action_taken)
                                    <div class="text-[10px] text-emerald-400 mt-1">✓ {{ $rep->action_taken }}</div>
                                @endif
                            </td>

                            <td class="p-4 text-center">
                                <span class="px-2.5 py-1 rounded-full text-[10px] font-bold uppercase {{ $rep->status === 'pending' ? 'bg-rose-950 text-rose-300 border border-rose-800 animate-pulse' : ($rep->status === 'resolved' ? 'bg-emerald-950 text-emerald-300 border border-emerald-800' : 'bg-slate-800 text-slate-400') }}">
                                    {{ $rep->status }}
                                </span>
                            </td>

                            <td class="p-4 text-right">
                                @if($rep->status === 'pending')
                                    <div class="inline-flex items-center space-x-1.5">
                                        <!-- Dismiss -->
                                        <form action="{{ route('admin.reports.handle', $rep->id) }}" method="POST" class="inline">
                                            @csrf
                                            <input type="hidden" name="action" value="dismiss">
                                            <button type="submit" class="px-2.5 py-1 rounded-lg bg-slate-800 hover:bg-slate-700 text-slate-300 text-xs font-semibold">
                                                Desestimar
                                            </button>
                                        </form>

                                        <!-- Ban User if applicable -->
                                        @if($rep->reportedUser)
                                            <form action="{{ route('admin.reports.handle', $rep->id) }}" method="POST" class="inline" onsubmit="return confirm('¿Suspender y banear al usuario reportado?');">
                                                @csrf
                                                <input type="hidden" name="action" value="ban_user">
                                                <button type="submit" class="px-2.5 py-1 rounded-lg bg-rose-950 hover:bg-rose-900 border border-rose-800 text-rose-300 text-xs font-semibold">
                                                    Banear
                                                </button>
                                            </form>
                                        @endif

                                        <!-- Delete Content -->
                                        @if(in_array($rep->reportable_type, ['chat_message', 'forum_post', 'forum_thread']))
                                            <form action="{{ route('admin.reports.handle', $rep->id) }}" method="POST" class="inline" onsubmit="return confirm('¿Eliminar el contenido reportado?');">
                                                @csrf
                                                <input type="hidden" name="action" value="delete_content">
                                                <button type="submit" class="px-2.5 py-1 rounded-lg bg-amber-950 hover:bg-amber-900 border border-amber-800 text-amber-300 text-xs font-semibold">
                                                    Borrar Post
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                @else
                                    <span class="text-xs text-slate-500">Revisado</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="py-12 text-center text-slate-500">No hay incidencias ni reportes registrados.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div>
        {{ $reports->links() }}
    </div>
</div>
@endsection

