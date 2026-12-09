@extends('layouts.admin')

@section('page_title', 'Editar Torneo')

@section('content')
<div class="max-w-4xl mx-auto space-y-6">
    <div class="flex items-center space-x-2 text-xs text-slate-400">
        <a href="{{ route('admin.tournaments') }}" class="text-amber-400 hover:underline">← Volver a Torneos</a>
        <span>•</span>
        <span class="text-white">{{ $tournament->title }}</span>
    </div>

    <div class="bg-[#111827] border border-slate-800 rounded-2xl p-6 sm:p-8 shadow-xl space-y-6">
        <div>
            <h2 class="font-gaming text-lg font-bold text-white tracking-wide">EDITAR TORNEO #{{ $tournament->id }}</h2>
        </div>

        <form action="{{ route('admin.tournaments.update', $tournament->id) }}" method="POST" class="space-y-6">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-semibold uppercase text-slate-300 mb-1">Título del Torneo *</label>
                    <input type="text" name="title" required value="{{ old('title', $tournament->title) }}"
                           class="w-full px-3.5 py-2.5 rounded-xl bg-slate-900 border border-slate-700 text-xs text-white focus:outline-none focus:border-amber-500">
                </div>

                <div>
                    <label class="block text-xs font-semibold uppercase text-slate-300 mb-1">Estado de la Competición *</label>
                    <select name="status" required class="w-full px-3.5 py-2.5 rounded-xl bg-slate-900 border border-slate-700 text-xs text-white focus:outline-none focus:border-amber-500">
                        <option value="draft" {{ $tournament->status === 'draft' ? 'selected' : '' }}>Borrador (Oculto)</option>
                        <option value="open" {{ $tournament->status === 'open' ? 'selected' : '' }}>Inscripciones Abiertas</option>
                        <option value="in_progress" {{ $tournament->status === 'in_progress' ? 'selected' : '' }}>En Curso (Fase Eliminatoria)</option>
                        <option value="completed" {{ $tournament->status === 'completed' ? 'selected' : '' }}>Finalizado</option>
                        <option value="cancelled" {{ $tournament->status === 'cancelled' ? 'selected' : '' }}>Cancelado</option>
                    </select>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div>
                    <label class="block text-xs font-semibold uppercase text-slate-300 mb-1">Videojuego</label>
                    <input type="text" name="game" required value="{{ old('game', $tournament->game) }}"
                           class="w-full px-3.5 py-2.5 rounded-xl bg-slate-900 border border-slate-700 text-xs text-white">
                </div>

                <div>
                    <label class="block text-xs font-semibold uppercase text-slate-300 mb-1">Bolsa de Premios</label>
                    <input type="text" name="prize_pool" required value="{{ old('prize_pool', $tournament->prize_pool) }}"
                           class="w-full px-3.5 py-2.5 rounded-xl bg-slate-900 border border-slate-700 text-xs text-white">
                </div>

                <div>
                    <label class="block text-xs font-semibold uppercase text-slate-300 mb-1">Cuota Inscripción (€)</label>
                    <input type="number" step="0.01" name="entry_fee" required value="{{ old('entry_fee', $tournament->entry_fee) }}"
                           class="w-full px-3.5 py-2.5 rounded-xl bg-slate-900 border border-slate-700 text-xs text-white">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-semibold uppercase text-slate-300 mb-1">Fecha de Inicio</label>
                    <input type="datetime-local" name="start_date" required value="{{ old('start_date', $tournament->start_date->format('Y-m-d\TH:i')) }}"
                           class="w-full px-3.5 py-2.5 rounded-xl bg-slate-900 border border-slate-700 text-xs text-white">
                </div>

                <div>
                    <label class="block text-xs font-semibold uppercase text-slate-300 mb-1">Límite de Participantes</label>
                    <input type="number" name="max_participants" required value="{{ old('max_participants', $tournament->max_participants) }}"
                           class="w-full px-3.5 py-2.5 rounded-xl bg-slate-900 border border-slate-700 text-xs text-white">
                </div>
            </div>

            <div class="flex items-center space-x-2">
                <input type="checkbox" id="is_vip" name="is_vip" value="1" {{ $tournament->is_vip ? 'checked' : '' }}
                       class="h-4 w-4 rounded bg-slate-900 border-slate-700 text-amber-500">
                <label for="is_vip" class="text-xs text-slate-300 font-semibold">Torneo VIP</label>
            </div>

            <div>
                <label class="block text-xs font-semibold uppercase text-slate-300 mb-1">Banner URL</label>
                <input type="url" name="banner" value="{{ old('banner', $tournament->banner) }}"
                       class="w-full px-3.5 py-2.5 rounded-xl bg-slate-900 border border-slate-700 text-xs text-white">
            </div>

            <div>
                <label class="block text-xs font-semibold uppercase text-slate-300 mb-1">Descripción</label>
                <textarea name="description" rows="3" class="w-full px-3.5 py-2.5 rounded-xl bg-slate-900 border border-slate-700 text-xs text-white">{{ old('description', $tournament->description) }}</textarea>
            </div>

            <div>
                <label class="block text-xs font-semibold uppercase text-slate-300 mb-1">Reglamento</label>
                <textarea name="rules" rows="3" class="w-full px-3.5 py-2.5 rounded-xl bg-slate-900 border border-slate-700 text-xs text-white">{{ old('rules', $tournament->rules) }}</textarea>
            </div>

            <div class="flex justify-end space-x-3 pt-2">
                <a href="{{ route('admin.tournaments') }}" class="px-5 py-2.5 rounded-xl text-xs font-semibold text-slate-400 bg-slate-800">
                    Cancelar
                </a>
                <button type="submit" class="px-6 py-2.5 rounded-xl font-gaming text-xs font-bold text-black bg-amber-400 hover:bg-amber-300 shadow-md">
                    ACTUALIZAR TORNEO
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

