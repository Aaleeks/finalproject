@extends('layouts.app')

@section('title', 'Crear Nuevo Tema - ' . $category->name)

@section('content')
<div class="py-10 max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="flex items-center space-x-2 text-xs text-slate-400 mb-6">
        <a href="{{ route('forum.index') }}" class="text-cyan-400 hover:underline">Foros</a>
        <span>•</span>
        <a href="{{ route('forum.category', $category->slug) }}" class="text-cyan-400 hover:underline">{{ $category->name }}</a>
        <span>•</span>
        <span class="text-white font-semibold">Nuevo Tema</span>
    </div>

    <div class="bg-[#111827] border border-slate-800 rounded-2xl p-6 sm:p-8 shadow-2xl space-y-6">
        <div>
            <h1 class="font-gaming text-2xl font-bold text-white tracking-wide">PUBLICAR NUEVO TEMA</h1>
            <p class="text-xs text-slate-400 mt-1">Categoría: <strong class="text-cyan-400">{{ $category->name }}</strong></p>
        </div>

        <form action="{{ route('forum.thread.store', $category->slug) }}" method="POST" class="space-y-6">
            @csrf

            <div>
                <label for="title" class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-2">
                    Título de la Discusión *
                </label>
                <input type="text" id="title" name="title" required value="{{ old('title') }}"
                       placeholder="Escribe un título claro y conciso..."
                       class="w-full px-4 py-3 rounded-xl bg-slate-900 border border-slate-700/80 text-white placeholder-slate-500 text-sm focus:outline-none focus:border-cyan-500">
                @error('title')
                    <p class="mt-1 text-xs text-rose-400">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="content" class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-2">
                    Contenido del Mensaje *
                </label>
                <textarea id="content" name="content" rows="8" required
                          placeholder="Escribe aquí tu aportación, duda o propuesta..."
                          class="w-full px-4 py-3 rounded-xl bg-slate-900 border border-slate-700/80 text-white placeholder-slate-500 text-sm focus:outline-none focus:border-cyan-500">{{ old('content') }}</textarea>
                @error('content')
                    <p class="mt-1 text-xs text-rose-400">{{ $message }}</p>
                @enderror
            </div>

            <div class="p-4 rounded-xl bg-slate-900/80 border border-slate-800 text-xs text-slate-400 space-y-1">
                <span class="font-bold text-slate-300">Normas del foro:</span>
                <p>Mantén un trato respetuoso, sin spam de enlaces no autorizados ni lenguaje ofensivo. Todas las publicaciones están sujetas a moderación.</p>
            </div>

            <div class="flex items-center justify-between pt-2">
                <a href="{{ route('forum.category', $category->slug) }}" class="px-5 py-2.5 rounded-xl text-xs font-semibold text-slate-400 hover:text-white bg-slate-800 transition-colors">
                    Cancelar
                </a>
                <button type="submit" class="px-6 py-2.5 rounded-xl font-gaming text-xs font-bold text-black bg-cyan-400 hover:bg-cyan-300 shadow-lg shadow-cyan-500/20 transition-all">
                    PUBLICAR TEMA
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

