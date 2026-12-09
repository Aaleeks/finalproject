@extends('layouts.app')

@section('title', 'Restablecer Contraseña')

@section('content')
<div class="min-h-[75vh] flex items-center justify-center py-12 px-4 sm:px-6 lg:px-8">
    <div class="max-w-md w-full space-y-6 bg-[#111827]/90 border border-slate-800 p-8 rounded-2xl shadow-2xl relative">
        <div class="text-center">
            <h2 class="font-gaming text-xl font-bold tracking-wider text-white">NUEVA CONTRASEÑA</h2>
            <p class="mt-2 text-xs text-slate-400">Ingresa tu nueva clave de acceso de jugador</p>
        </div>

        <form class="space-y-4" method="POST" action="{{ route('password.update') }}">
            @csrf
            <input type="hidden" name="token" value="{{ $token }}">

            <div>
                <label for="email" class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-1">Correo Electrónico</label>
                <input id="email" name="email" type="email" required value="{{ old('email', $email) }}"
                       class="w-full px-4 py-3 rounded-xl bg-slate-900 border border-slate-700/80 text-white placeholder-slate-500 focus:outline-none focus:border-cyan-500 text-sm">
                @error('email')
                    <p class="mt-1 text-xs text-rose-400">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="password" class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-1">Nueva Contraseña</label>
                <input id="password" name="password" type="password" required
                       class="w-full px-4 py-3 rounded-xl bg-slate-900 border border-slate-700/80 text-white placeholder-slate-500 focus:outline-none focus:border-cyan-500 text-sm"
                       placeholder="Mínimo 8 caracteres">
                @error('password')
                    <p class="mt-1 text-xs text-rose-400">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="password_confirmation" class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-1">Repetir Nueva Contraseña</label>
                <input id="password_confirmation" name="password_confirmation" type="password" required
                       class="w-full px-4 py-3 rounded-xl bg-slate-900 border border-slate-700/80 text-white placeholder-slate-500 focus:outline-none focus:border-cyan-500 text-sm">
            </div>

            <button type="submit" class="w-full py-3 px-4 rounded-xl font-gaming text-xs font-bold tracking-wider text-black bg-gradient-to-r from-cyan-400 to-indigo-400 hover:from-cyan-300 shadow-lg shadow-cyan-500/20 transition-all">
                RESTABLECER CONTRASEÑA
            </button>
        </form>
    </div>
</div>
@endsection

