@extends('layouts.admin')

@section('page_title', 'Crear Torneo')

@section('content')
<div class="max-w-4xl mx-auto space-y-6">
    <div class="flex items-center space-x-2 text-xs text-slate-400">
        <a href="{{ route('admin.tournaments') }}" class="text-amber-400 hover:underline">← Volver a Torneos</a>
        <span>•</span>
        <span class="text-white">Nuevo Torneo</span>
    </div>

    <div class="bg-[#111827] border border-slate-800 rounded-2xl p-6 sm:p-8 shadow-xl space-y-6">
        <div>
            <h2 class="font-gaming text-lg font-bold text-white tracking-wide">CREAR NUEVO TORNEO COMPETITIVO</h2>
            <p class="text-xs text-slate-400 mt-1">Configura el título, juego, bolsas de premios, cuota VIP y límite de participantes</p>
        </div>

        <form action="{{ route('admin.tournaments.store') }}" method="POST" class="space-y-6">
            @csrf

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-semibold uppercase text-slate-300 mb-1">Título del Torneo *</label>
                    <input type="text" name="title" required value="{{ old('title') }}" placeholder="Ej: Valorant Masters Madrid 2026"
                           class="w-full px-3.5 py-2.5 rounded-xl bg-slate-900 border border-slate-700 text-xs text-white focus:outline-none focus:border-amber-500">
                    @error('title')
                        <p class="mt-1 text-xs text-rose-400">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-xs font-semibold uppercase text-slate-300 mb-1">Videojuego Oficial *</label>
                    <select name="game" required class="w-full px-3.5 py-2.5 rounded-xl bg-slate-900 border border-slate-700 text-xs text-white focus:outline-none focus:border-amber-500">
                        <option value="Valorant">Valorant</option>
                        <option value="Counter-Strike 2">Counter-Strike 2</option>
                        <option value="Rocket League">Rocket League</option>
                        <option value="League of Legends">League of Legends</option>
                        <option value="EA Sports FC 25">EA Sports FC 25</option>
                        <option value="Fortnite">Fortnite</option>
                    </select>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div>
                    <label class="block text-xs font-semibold uppercase text-slate-300 mb-1">Bolsa de Premios *</label>
                    <input type="text" name="prize_pool" required value="{{ old('prize_pool', '1.000 €') }}" placeholder="Ej: 1.500 €"
                           class="w-full px-3.5 py-2.5 rounded-xl bg-slate-900 border border-slate-700 text-xs text-white focus:outline-none focus:border-amber-500">
                </div>

                <div>
                    <label class="block text-xs font-semibold uppercase text-slate-300 mb-1">Cuota Inscripción (€)</label>
                    <input type="number" step="0.01" name="entry_fee" required value="{{ old('entry_fee', '0.00') }}"
                           class="w-full px-3.5 py-2.5 rounded-xl bg-slate-900 border border-slate-700 text-xs text-white focus:outline-none focus:border-amber-500">
                </div>

                <div>
                    <label class="block text-xs font-semibold uppercase text-slate-300 mb-1">Nº Máximo Participantes *</label>
                    <select name="max_participants" required class="w-full px-3.5 py-2.5 rounded-xl bg-slate-900 border border-slate-700 text-xs text-white focus:outline-none focus:border-amber-500">
                        <option value="4">4 Jugadores (Semifinales directas)</option>
                        <option value="8" selected>8 Jugadores (Cuartos de final)</option>
                        <option value="16">16 Jugadores (Octavos)</option>
                        <option value="32">32 Jugadores (Dieciseisavos)</option>
                    </select>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-semibold uppercase text-slate-300 mb-1">Fecha & Hora de Inicio *</label>
                    <input type="datetime-local" name="start_date" required value="{{ old('start_date', now()->addDays(3)->format('Y-m-d\TH:i')) }}"
                           class="w-full px-3.5 py-2.5 rounded-xl bg-slate-900 border border-slate-700 text-xs text-white focus:outline-none focus:border-amber-500">
                </div>

                <div>
                    <label class="block text-xs font-semibold uppercase text-slate-300 mb-1">URL Banner / Imagen</label>
                    <input type="url" name="banner" value="{{ old('banner') }}" placeholder="https://images.unsplash.com/..."
                           class="w-full px-3.5 py-2.5 rounded-xl bg-slate-900 border border-slate-700 text-xs text-white focus:outline-none focus:border-amber-500">
                </div>
            </div>

            <div class="flex items-center space-x-2">
                <input type="checkbox" id="is_vip" name="is_vip" value="1" {{ old('is_vip') ? 'checked' : '' }}
                       class="h-4 w-4 rounded bg-slate-900 border-slate-700 text-amber-500 focus:ring-amber-500">
                <label for="is_vip" class="text-xs text-slate-300 font-semibold">Marcar como Torneo VIP (Requiere cuota de inscripción o Pase VIP)</label>
            </div>

            <div>
                <label class="block text-xs font-semibold uppercase text-slate-300 mb-1">Descripción del Torneo</label>
                <textarea name="description" rows="3" placeholder="Información de formato y premios..."
                          class="w-full px-3.5 py-2.5 rounded-xl bg-slate-900 border border-slate-700 text-xs text-white focus:outline-none focus:border-amber-500">{{ old('description') }}</textarea>
            </div>

            <div>
                <label class="block text-xs font-semibold uppercase text-slate-300 mb-1">Reglamento Específico</label>
                <textarea name="rules" rows="3" placeholder="Normas de juego y servidores..."
                          class="w-full px-3.5 py-2.5 rounded-xl bg-slate-900 border border-slate-700 text-xs text-white focus:outline-none focus:border-amber-500">{{ old('rules') }}</textarea>
            </div>

            <div class="flex justify-end space-x-3 pt-2">
                <a href="{{ route('admin.tournaments') }}" class="px-5 py-2.5 rounded-xl text-xs font-semibold text-slate-400 bg-slate-800">
                    Cancelar
                </a>
                <button type="submit" class="px-6 py-2.5 rounded-xl font-gaming text-xs font-bold text-black bg-amber-400 hover:bg-amber-300 shadow-md">
                    CREAR TORNEO
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

