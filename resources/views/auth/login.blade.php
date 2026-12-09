@extends('layouts.app')

@section('title', 'Iniciar Sesión')

@section('content')
<div class="min-h-[80vh] flex items-center justify-center py-12 px-4 sm:px-6 lg:px-8">
    <div class="max-w-md w-full space-y-8 bg-[#111827]/90 border border-slate-800 p-8 rounded-2xl shadow-2xl relative overflow-hidden">
        <!-- Glow top gradient -->
        <div class="absolute -top-10 left-1/2 -translate-x-1/2 w-48 h-20 bg-cyan-500/20 blur-3xl rounded-full"></div>

        <div class="text-center">
            <h2 class="font-gaming text-2xl font-bold tracking-wider text-white">ACCESO JUGADORES</h2>
            <p class="mt-2 text-xs text-slate-400">Ingresa tus credenciales para acceder a tus torneos y estadísticas</p>
        </div>

        <!-- Quick Demo Login Helpers -->
        <div class="p-3.5 rounded-xl bg-slate-900/90 border border-slate-800 text-xs">
            <span class="text-slate-400 font-semibold block mb-2">⚡ Acceso Rápido para Demostración:</span>
            <div class="grid grid-cols-3 gap-2">
                <button type="button" onclick="fillCredentials('admin@esportshub.test', 'password')" class="px-2 py-1.5 rounded bg-red-950/60 hover:bg-red-900/80 border border-red-800/60 text-red-300 font-medium text-center transition-all">
                    Admin
                </button>
                <button type="button" onclick="fillCredentials('mod@esportshub.test', 'password')" class="px-2 py-1.5 rounded bg-purple-950/60 hover:bg-purple-900/80 border border-purple-800/60 text-purple-300 font-medium text-center transition-all">
                    Moderador
                </button>
                <button type="button" onclick="fillCredentials('pablo@esportshub.test', 'password')" class="px-2 py-1.5 rounded bg-cyan-950/60 hover:bg-cyan-900/80 border border-cyan-800/60 text-cyan-300 font-medium text-center transition-all">
                    Jugador Pro
                </button>
            </div>
        </div>

        <form class="mt-8 space-y-6" method="POST" action="{{ route('login') }}">
            @csrf

            <div class="space-y-4">
                <div>
                    <label for="email" class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-1">Correo Electrónico</label>
                    <input id="email" name="email" type="email" autocomplete="email" required value="{{ old('email') }}"
                           class="w-full px-4 py-3 rounded-xl bg-slate-900 border border-slate-700/80 text-white placeholder-slate-500 focus:outline-none focus:border-cyan-500 focus:ring-1 focus:ring-cyan-500 text-sm transition-all"
                           placeholder="tu_email@ejemplo.com">
                    @error('email')
                        <p class="mt-1 text-xs text-rose-400 font-medium">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <div class="flex items-center justify-between mb-1">
                        <label for="password" class="block text-xs font-semibold uppercase tracking-wider text-slate-300">Contraseña</label>
                        <a href="{{ route('password.request') }}" class="text-xs text-cyan-400 hover:text-cyan-300 hover:underline">¿Olvidaste tu contraseña?</a>
                    </div>
                    <input id="password" name="password" type="password" autocomplete="current-password" required
                           class="w-full px-4 py-3 rounded-xl bg-slate-900 border border-slate-700/80 text-white placeholder-slate-500 focus:outline-none focus:border-cyan-500 focus:ring-1 focus:ring-cyan-500 text-sm transition-all"
                           placeholder="••••••••">
                    @error('password')
                        <p class="mt-1 text-xs text-rose-400 font-medium">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="flex items-center justify-between">
                <div class="flex items-center">
                    <input id="remember" name="remember" type="checkbox"
                           class="h-4 w-4 rounded bg-slate-900 border-slate-700 text-cyan-500 focus:ring-cyan-500 focus:ring-offset-slate-900">
                    <label for="remember" class="ml-2 block text-xs text-slate-300">Recordar mi sesión</label>
                </div>
            </div>

            <div>
                <button type="submit" class="w-full py-3.5 px-4 rounded-xl font-gaming text-sm font-bold tracking-wider text-black bg-gradient-to-r from-cyan-400 to-indigo-400 hover:from-cyan-300 hover:to-indigo-300 shadow-lg shadow-cyan-500/25 transition-all transform hover:-translate-y-0.5">
                    INICIAR SESIÓN
                </button>
            </div>

            <div class="text-center text-xs text-slate-400">
                ¿Aún no tienes cuenta?
                <a href="{{ route('register') }}" class="font-semibold text-cyan-400 hover:text-cyan-300 hover:underline ml-1">Regístrate gratis</a>
            </div>
        </form>
    </div>
</div>

<script>
function fillCredentials(email, password) {
    document.getElementById('email').value = email;
    document.getElementById('password').value = password;
}
</script>
@endsection

