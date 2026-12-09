@extends('layouts.app')

@section('title', 'Registro de Jugador')

@section('content')
<div class="min-h-[85vh] flex items-center justify-center py-12 px-4 sm:px-6 lg:px-8">
    <div class="max-w-lg w-full space-y-8 bg-[#111827]/90 border border-slate-800 p-8 rounded-2xl shadow-2xl relative overflow-hidden">
        <div class="absolute -top-10 left-1/2 -translate-x-1/2 w-48 h-20 bg-indigo-500/20 blur-3xl rounded-full"></div>

        <div class="text-center">
            <h2 class="font-gaming text-2xl font-bold tracking-wider text-white">ÚNETE AL CIRCUITO</h2>
            <p class="mt-2 text-xs text-slate-400">Crea tu perfil de jugador para competir, unirte a foros y participar en torneos</p>
        </div>

        <form class="mt-6 space-y-4" method="POST" action="{{ route('register') }}">
            @csrf

            <!-- Gamer Tag & Email -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="name" class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-1">Nombre / Gamer Tag *</label>
                    <input id="name" name="name" type="text" required value="{{ old('name') }}"
                           class="w-full px-3.5 py-2.5 rounded-xl bg-slate-900 border border-slate-700/80 text-white placeholder-slate-500 focus:outline-none focus:border-cyan-500 text-sm"
                           placeholder="Ej: PhantomStrike">
                    @error('name')
                        <p class="mt-1 text-xs text-rose-400">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="email" class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-1">Correo Electrónico *</label>
                    <input id="email" name="email" type="email" required value="{{ old('email') }}"
                           class="w-full px-3.5 py-2.5 rounded-xl bg-slate-900 border border-slate-700/80 text-white placeholder-slate-500 focus:outline-none focus:border-cyan-500 text-sm"
                           placeholder="gamer@ejemplo.com">
                    @error('email')
                        <p class="mt-1 text-xs text-rose-400">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <!-- Optional Game IDs -->
            <div class="p-3.5 rounded-xl bg-slate-900/60 border border-slate-800 space-y-3">
                <span class="text-[11px] font-bold text-cyan-400 uppercase tracking-wider block">Game IDs (Opcionales para emparejamiento):</span>
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-2.5">
                    <div>
                        <label for="riot_id" class="block text-[10px] uppercase text-slate-400 mb-0.5">Riot ID</label>
                        <input id="riot_id" name="riot_id" type="text" value="{{ old('riot_id') }}"
                               class="w-full px-2.5 py-1.5 rounded-lg bg-slate-950 border border-slate-700/80 text-xs text-white placeholder-slate-600 focus:outline-none focus:border-cyan-500"
                               placeholder="Tag#EUW">
                    </div>
                    <div>
                        <label for="steam_id" class="block text-[10px] uppercase text-slate-400 mb-0.5">Steam ID</label>
                        <input id="steam_id" name="steam_id" type="text" value="{{ old('steam_id') }}"
                               class="w-full px-2.5 py-1.5 rounded-lg bg-slate-950 border border-slate-700/80 text-xs text-white placeholder-slate-600 focus:outline-none focus:border-cyan-500"
                               placeholder="SteamUser">
                    </div>
                    <div>
                        <label for="discord_tag" class="block text-[10px] uppercase text-slate-400 mb-0.5">Discord</label>
                        <input id="discord_tag" name="discord_tag" type="text" value="{{ old('discord_tag') }}"
                               class="w-full px-2.5 py-1.5 rounded-lg bg-slate-950 border border-slate-700/80 text-xs text-white placeholder-slate-600 focus:outline-none focus:border-cyan-500"
                               placeholder="User#0000">
                    </div>
                </div>
            </div>

            <!-- Passwords -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="password" class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-1">Contraseña *</label>
                    <input id="password" name="password" type="password" required
                           class="w-full px-3.5 py-2.5 rounded-xl bg-slate-900 border border-slate-700/80 text-white placeholder-slate-500 focus:outline-none focus:border-cyan-500 text-sm"
                           placeholder="Mínimo 8 caracteres">
                    @error('password')
                        <p class="mt-1 text-xs text-rose-400">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="password_confirmation" class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-1">Repetir Contraseña *</label>
                    <input id="password_confirmation" name="password_confirmation" type="password" required
                           class="w-full px-3.5 py-2.5 rounded-xl bg-slate-900 border border-slate-700/80 text-white placeholder-slate-500 focus:outline-none focus:border-cyan-500 text-sm"
                           placeholder="Confirma la clave">
                </div>
            </div>

            <!-- RGPD Consent Checkbox (OBLIGATORIO) -->
            <div class="pt-2">
                <div class="flex items-start">
                    <div class="flex items-center h-5">
                        <input id="gdpr_consent" name="gdpr_consent" type="checkbox" required value="1" {{ old('gdpr_consent') ? 'checked' : '' }}
                               class="h-4 w-4 rounded bg-slate-900 border-slate-700 text-cyan-500 focus:ring-cyan-500 focus:ring-offset-slate-900">
                    </div>
                    <div class="ml-3 text-xs text-slate-300">
                        <label for="gdpr_consent" class="font-normal">
                            He leído y acepto expresamente la
                            <a href="{{ route('legal.privacy') }}" target="_blank" class="text-cyan-400 hover:text-cyan-300 underline font-semibold">Política de Privacidad y Protección de Datos (RGPD)</a>
                            y los
                            <a href="{{ route('legal.terms') }}" target="_blank" class="text-cyan-400 hover:text-cyan-300 underline font-semibold">Términos de Servicio</a>. Entiendo que puedo solicitar la rectificación o supresión de mis datos en cualquier momento desde mi perfil.
                        </label>
                    </div>
                </div>
                @error('gdpr_consent')
                    <p class="mt-1 text-xs text-rose-400 font-semibold">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <button type="submit" class="w-full py-3.5 px-4 rounded-xl font-gaming text-sm font-bold tracking-wider text-black bg-gradient-to-r from-cyan-400 to-indigo-400 hover:from-cyan-300 hover:to-indigo-300 shadow-lg shadow-cyan-500/25 transition-all transform hover:-translate-y-0.5 mt-2">
                    CREAR CUENTA DE JUGADOR
                </button>
            </div>

            <div class="text-center text-xs text-slate-400 pt-2">
                ¿Ya tienes una cuenta?
                <a href="{{ route('login') }}" class="font-semibold text-cyan-400 hover:text-cyan-300 hover:underline ml-1">Inicia sesión</a>
            </div>
        </form>
    </div>
</div>
@endsection

