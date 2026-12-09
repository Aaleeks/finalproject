@extends('layouts.app')

@section('title', 'Mi Perfil de Jugador')

@section('content')
<div class="py-10 max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">
    <div>
        <h1 class="font-gaming text-3xl font-extrabold text-white tracking-wide">CONFIGURACIÓN DE CUENTA</h1>
        <p class="text-xs sm:text-sm text-slate-400 mt-1">Gestiona tu identidad de jugador, IDs de competición y derechos de privacidad RGPD</p>
    </div>

    <!-- 1. Edit Profile Form -->
    <div class="bg-[#111827] border border-slate-800 rounded-2xl p-6 sm:p-8 shadow-xl space-y-6">
        <h2 class="font-gaming text-base font-bold text-white tracking-wide">DATOS DE PERFIL & GAME IDs</h2>

        <form action="{{ route('profile.update') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
            @csrf
            @method('PUT')

            <!-- Avatar Preview & Upload -->
            <div class="flex items-center space-x-5">
                <img src="{{ $user->avatar_url }}" alt="{{ $user->name }}" class="w-20 h-20 rounded-2xl object-cover border-2 border-cyan-500/50 shadow-lg shadow-cyan-500/20">
                <div class="space-y-2 flex-grow">
                    <label class="block text-xs font-semibold uppercase tracking-wider text-slate-300">Avatar de Jugador</label>
                    <input type="file" name="avatar_file" accept="image/*"
                           class="w-full text-xs text-slate-400 file:mr-3 file:py-2 file:px-3 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-slate-800 file:text-slate-200 hover:file:bg-slate-700">
                    <div class="text-[11px] text-slate-500">O introduce una URL de imagen externa:</div>
                    <input type="url" name="avatar_url" value="{{ old('avatar_url', $user->avatar) }}" placeholder="https://ejemplo.com/avatar.png"
                           class="w-full px-3 py-1.5 rounded-lg bg-slate-900 border border-slate-700 text-xs text-white">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-1">Nombre de Usuario / Gamer Tag *</label>
                    <input type="text" name="name" required value="{{ old('name', $user->name) }}"
                           class="w-full px-3.5 py-2.5 rounded-xl bg-slate-900 border border-slate-700 text-white text-xs focus:outline-none focus:border-cyan-500">
                    @error('name')
                        <p class="mt-1 text-xs text-rose-400">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-1">Correo Electrónico *</label>
                    <input type="email" name="email" required value="{{ old('email', $user->email) }}"
                           class="w-full px-3.5 py-2.5 rounded-xl bg-slate-900 border border-slate-700 text-white text-xs focus:outline-none focus:border-cyan-500">
                    @error('email')
                        <p class="mt-1 text-xs text-rose-400">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <!-- Game IDs for Competitions -->
            <div class="p-4 rounded-xl bg-slate-900/60 border border-slate-800 space-y-3">
                <span class="text-xs font-bold text-cyan-400 uppercase tracking-wider block">Game IDs para Torneos (Emparejamientos Oficiales)</span>
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                    <div>
                        <label class="block text-[10px] uppercase text-slate-400 mb-1">Riot ID (Valorant / LoL)</label>
                        <input type="text" name="riot_id" value="{{ old('riot_id', $user->riot_id) }}" placeholder="Faker#EUW"
                               class="w-full px-3 py-2 rounded-lg bg-slate-950 border border-slate-700 text-xs text-white">
                    </div>
                    <div>
                        <label class="block text-[10px] uppercase text-slate-400 mb-1">Steam ID (CS2 / Rocket)</label>
                        <input type="text" name="steam_id" value="{{ old('steam_id', $user->steam_id) }}" placeholder="SteamNick"
                               class="w-full px-3 py-2 rounded-lg bg-slate-950 border border-slate-700 text-xs text-white">
                    </div>
                    <div>
                        <label class="block text-[10px] uppercase text-slate-400 mb-1">Discord Tag</label>
                        <input type="text" name="discord_tag" value="{{ old('discord_tag', $user->discord_tag) }}" placeholder="User#1234"
                               class="w-full px-3 py-2 rounded-lg bg-slate-950 border border-slate-700 text-xs text-white">
                    </div>
                </div>
            </div>

            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-1">Biografía de Jugador</label>
                <textarea name="bio" rows="3" placeholder="Cuéntale a la comunidad sobre tu experiencia competitiva..."
                          class="w-full px-3.5 py-2.5 rounded-xl bg-slate-900 border border-slate-700 text-white text-xs focus:outline-none focus:border-cyan-500">{{ old('bio', $user->bio) }}</textarea>
            </div>

            <div class="flex justify-end">
                <button type="submit" class="px-6 py-2.5 rounded-xl font-gaming text-xs font-bold text-black bg-cyan-400 hover:bg-cyan-300 shadow-lg shadow-cyan-500/20 transition-all">
                    GUARDAR CAMBIOS
                </button>
            </div>
        </form>
    </div>

    <!-- 2. Change Password Form -->
    <div class="bg-[#111827] border border-slate-800 rounded-2xl p-6 sm:p-8 shadow-xl space-y-6">
        <h2 class="font-gaming text-base font-bold text-white tracking-wide">MODIFICAR CONTRASEÑA</h2>

        <form action="{{ route('profile.password') }}" method="POST" class="space-y-4">
            @csrf
            @method('PUT')

            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-1">Contraseña Actual *</label>
                <input type="password" name="current_password" required
                       class="w-full px-3.5 py-2.5 rounded-xl bg-slate-900 border border-slate-700 text-white text-xs focus:outline-none focus:border-cyan-500">
                @error('current_password')
                    <p class="mt-1 text-xs text-rose-400">{{ $message }}</p>
                @enderror
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-1">Nueva Contraseña *</label>
                    <input type="password" name="password" required
                           class="w-full px-3.5 py-2.5 rounded-xl bg-slate-900 border border-slate-700 text-white text-xs focus:outline-none focus:border-cyan-500">
                    @error('password')
                        <p class="mt-1 text-xs text-rose-400">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-1">Confirmar Nueva Contraseña *</label>
                    <input type="password" name="password_confirmation" required
                           class="w-full px-3.5 py-2.5 rounded-xl bg-slate-900 border border-slate-700 text-white text-xs focus:outline-none focus:border-cyan-500">
                </div>
            </div>

            <div class="flex justify-end">
                <button type="submit" class="px-6 py-2.5 rounded-xl font-gaming text-xs font-bold text-white bg-slate-800 hover:bg-slate-700 transition-all">
                    ACTUALIZAR CONTRASEÑA
                </button>
            </div>
        </form>
    </div>

    <!-- 3. RGPD / GDPR Account Deletion (OBLIGATORIO) -->
    <div class="bg-rose-950/20 border border-rose-900/60 rounded-2xl p-6 sm:p-8 shadow-xl space-y-4">
        <div>
            <h2 class="font-gaming text-base font-bold text-rose-400 tracking-wide">DERECHO DE SUPRESIÓN Y BORRADO DE CUENTA (RGPD)</h2>
            <p class="text-xs text-slate-400 mt-1">
                De conformidad con el Artículo 17 del Reglamento General de Protección de Datos (RGPD UE 2016/679), tienes derecho a la supresión definitiva de tu cuenta y de todos los datos personales asociados a tu identidad.
            </p>
        </div>

        <div class="p-4 rounded-xl bg-rose-950/40 border border-rose-800/60 text-xs text-rose-200 space-y-2">
            <span class="font-bold block">⚠️ Advertencia de borrado irreversible:</span>
            <p>Al confirmar el borrado, tu usuario, historial, participaciones en torneos y publicaciones serán eliminados de forma permanente de nuestra base de datos. Para autorizar la eliminación introduce tu contraseña:</p>
        </div>

        <form action="{{ route('profile.destroy') }}" method="POST" class="space-y-4" onsubmit="return confirm('¿Estás completamente seguro de que deseas eliminar tu cuenta permanentemente? Esta acción no se puede deshacer.');">
            @csrf
            @method('DELETE')

            <div class="max-w-md">
                <label class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-1">Contraseña para Confirmar Borrado *</label>
                <input type="password" name="password" required placeholder="Escribe tu contraseña actual..."
                       class="w-full px-3.5 py-2.5 rounded-xl bg-slate-900 border border-slate-700 text-white text-xs focus:outline-none focus:border-rose-500">
                @error('password')
                    <p class="mt-1 text-xs text-rose-400">{{ $message }}</p>
                @enderror
            </div>

            <button type="submit" class="px-6 py-2.5 rounded-xl font-gaming text-xs font-bold text-white bg-rose-700 hover:bg-rose-600 shadow-lg shadow-rose-700/30 transition-all">
                ELIMINAR MI CUENTA DEFINITIVAMENTE (RGPD)
            </button>
        </form>
    </div>
</div>
@endsection

