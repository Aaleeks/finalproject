@extends('layouts.app')

@section('title', 'Recuperar Contraseña')

@section('content')
<div class="min-h-[75vh] flex items-center justify-center py-12 px-4 sm:px-6 lg:px-8">
    <div class="max-w-md w-full space-y-6 bg-[#111827]/90 border border-slate-800 p-8 rounded-2xl shadow-2xl relative">
        <div class="text-center">
            <h2 class="font-gaming text-xl font-bold tracking-wider text-white">RECUPERACIÓN DE CUENTA</h2>
            <p class="mt-2 text-xs text-slate-400">Introduce el correo electrónico vinculado a tu cuenta y te facilitaremos un enlace seguro para restablecer tu contraseña.</p>
        </div>

        @if (session('status'))
            <div class="p-4 rounded-xl bg-cyan-950/80 border border-cyan-500/40 text-cyan-200 text-xs space-y-2">
                <p>{{ session('status') }}</p>
                @if (session('demo_reset_url'))
                    <div class="mt-2 pt-2 border-t border-cyan-800/60">
                        <span class="font-bold text-white block mb-1">🔗 Enlace directo de restablecimiento:</span>
                        <a href="{{ session('demo_reset_url') }}" class="text-amber-300 underline break-all font-mono text-[11px] hover:text-white">
                            {{ session('demo_reset_url') }}
                        </a>
                    </div>
                @endif
            </div>
        @endif

        <form class="space-y-4" method="POST" action="{{ route('password.email') }}">
            @csrf

            <div>
                <label for="email" class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-1">Correo Electrónico</label>
                <input id="email" name="email" type="email" required value="{{ old('email') }}"
                       class="w-full px-4 py-3 rounded-xl bg-slate-900 border border-slate-700/80 text-white placeholder-slate-500 focus:outline-none focus:border-cyan-500 text-sm"
                       placeholder="tu_email@ejemplo.com">
                @error('email')
                    <p class="mt-1 text-xs text-rose-400">{{ $message }}</p>
                @enderror
            </div>

            <button type="submit" class="w-full py-3 px-4 rounded-xl font-gaming text-xs font-bold tracking-wider text-black bg-gradient-to-r from-cyan-400 to-indigo-400 hover:from-cyan-300 shadow-lg shadow-cyan-500/20 transition-all">
                ENVIAR ENLACE DE RECUPERACIÓN
            </button>

            <div class="text-center text-xs text-slate-400 pt-2">
                <a href="{{ route('login') }}" class="text-cyan-400 hover:underline">← Volver al inicio de sesión</a>
            </div>
        </form>
    </div>
</div>
@endsection

