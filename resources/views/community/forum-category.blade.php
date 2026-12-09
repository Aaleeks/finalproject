@extends('layouts.app')

@section('title', $category->name . ' - Foros')

@section('content')
<div class="py-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <!-- Breadcrumb & Header -->
    <div class="flex items-center space-x-2 text-xs text-slate-400 mb-4">
        <a href="{{ route('forum.index') }}" class="text-cyan-400 hover:underline">← Índice de Foros</a>
        <span>•</span>
        <span class="text-white font-semibold">{{ $category->name }}</span>
    </div>

    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-8">
        <div>
            <h1 class="font-gaming text-2xl sm:text-3xl font-extrabold text-white tracking-wide">{{ $category->name }}</h1>
            <p class="text-xs sm:text-sm text-slate-400 mt-1">{{ $category->description }}</p>
        </div>

        @auth
            <a href="{{ route('forum.thread.create', $category->slug) }}" class="px-5 py-2.5 rounded-xl font-gaming text-xs font-bold text-black bg-cyan-400 hover:bg-cyan-300 transition-all shadow-lg shadow-cyan-500/20 text-center">
                + NUEVO TEMA
            </a>
        @else
            <a href="{{ route('login') }}" class="px-4 py-2 rounded-xl text-xs font-bold text-slate-300 bg-slate-800 hover:bg-slate-700 transition-all text-center">
                Inicia sesión para publicar
            </a>
        @endauth
    </div>

    <!-- Threads Table / List -->
    <div class="bg-[#111827] border border-slate-800 rounded-2xl overflow-hidden shadow-xl">
        <div class="p-4 bg-slate-900/60 border-b border-slate-800 text-xs font-bold text-slate-400 uppercase tracking-wider hidden sm:grid grid-cols-12 gap-4">
            <div class="col-span-7">Tema / Autor</div>
            <div class="col-span-2 text-center">Respuestas</div>
            <div class="col-span-3 text-right">Última Actividad</div>
        </div>

        <div class="divide-y divide-slate-800/80">
            @forelse($threads as $thread)
                <div class="p-4 sm:p-5 hover:bg-slate-900/50 transition-colors grid grid-cols-1 sm:grid-cols-12 gap-3 sm:gap-4 items-center">
                    <div class="sm:col-span-7 flex items-start space-x-3">
                        <img src="{{ $thread->author->avatar_url }}" alt="{{ $thread->author->name }}" class="w-9 h-9 rounded-xl object-cover border border-slate-700 shrink-0">
                        <div class="space-y-1">
                            <div class="flex items-center space-x-2">
                                @if($thread->is_pinned)
                                    <span class="px-2 py-0.2 rounded text-[10px] font-bold uppercase bg-amber-950 text-amber-400 border border-amber-800">Fijado</span>
                                @endif
                                @if($thread->is_locked)
                                    <span class="px-2 py-0.2 rounded text-[10px] font-bold uppercase bg-rose-950 text-rose-400 border border-rose-800">Cerrado</span>
                                @endif
                                <a href="{{ route('forum.thread', $thread->slug) }}" class="font-bold text-sm text-white hover:text-cyan-400 transition-colors">
                                    {{ $thread->title }}
                                </a>
                            </div>
                            <div class="text-xs text-slate-400">
                                Iniciado por: <a href="{{ route('profile.show', $thread->author->name) }}" class="text-slate-300 font-medium hover:underline">{{ $thread->author->name }}</a>
                            </div>
                        </div>
                    </div>

                    <div class="sm:col-span-2 sm:text-center text-xs text-slate-300">
                        <span class="font-bold font-gaming text-cyan-400">{{ $thread->posts_count }}</span>
                        <span class="text-slate-500 sm:hidden"> respuestas</span>
                    </div>

                    <div class="sm:col-span-3 text-right text-xs text-slate-400">
                        {{ $thread->created_at->diffForHumans() }}
                    </div>
                </div>
            @empty
                <div class="py-16 text-center text-slate-500 text-xs">
                    No hay hilos de discusión en esta categoría todavía. ¡Sé el primero en crear uno!
                </div>
            @endforelse
        </div>
    </div>

    <div class="mt-8">
        {{ $threads->links() }}
    </div>
</div>
@endsection

