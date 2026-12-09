@extends('layouts.app')

@section('title', 'Foros de la Comunidad')

@section('content')
<div class="py-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-8">
        <div>
            <h1 class="font-gaming text-3xl sm:text-4xl font-extrabold text-white tracking-wide">FOROS DE LA COMUNIDAD</h1>
            <p class="text-xs sm:text-sm text-slate-400 mt-2">Punto de encuentro para jugadores, reclutamiento de escuadras y debates gaming</p>
        </div>

        <div class="flex items-center space-x-3 text-xs">
            <div class="px-3 py-1.5 rounded-xl bg-slate-900 border border-slate-800 text-slate-300">
                Temas: <strong class="text-white">{{ $stats['threads_count'] }}</strong>
            </div>
            <div class="px-3 py-1.5 rounded-xl bg-slate-900 border border-slate-800 text-slate-300">
                Mensajes: <strong class="text-cyan-400">{{ $stats['posts_count'] }}</strong>
            </div>
        </div>
    </div>

    <!-- Categories Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-12">
        @foreach($categories as $category)
            <a href="{{ route('forum.category', $category->slug) }}" class="p-6 rounded-2xl bg-[#111827] border border-slate-800 hover:border-cyan-500/40 transition-all duration-300 hover:-translate-y-1 group shadow-xl flex items-start space-x-4">
                <div class="w-12 h-12 rounded-xl bg-slate-900 border border-slate-700/80 flex items-center justify-center text-xl shrink-0 group-hover:border-cyan-500/60 group-hover:shadow-lg group-hover:shadow-cyan-500/20 transition-all">
                    @if($category->icon === 'trophy')
                        🏆
                    @elseif($category->icon === 'users')
                        👥
                    @elseif($category->icon === 'book-open')
                        📖
                    @else
                        🎮
                    @endif
                </div>

                <div class="flex-grow space-y-1">
                    <div class="flex items-center justify-between">
                        <h3 class="font-gaming text-base font-bold text-white group-hover:text-cyan-400 transition-colors">
                            {{ $category->name }}
                        </h3>
                        <span class="px-2.5 py-0.5 rounded-lg text-xs font-bold font-gaming bg-slate-900 text-slate-300 border border-slate-800">
                            {{ $category->threads_count }} temas
                        </span>
                    </div>

                    <p class="text-xs text-slate-400 line-clamp-2 leading-relaxed">
                        {{ $category->description }}
                    </p>
                </div>
            </a>
        @endforeach
    </div>

    <!-- Recent Discussions -->
    <div class="bg-[#111827] border border-slate-800 rounded-2xl p-6 shadow-xl space-y-4">
        <h2 class="font-gaming text-lg font-bold text-white tracking-wide">ÚLTIMAS CONVERSACIONES ACTIVAS</h2>

        <div class="space-y-3">
            @foreach($recentThreads as $thread)
                <a href="{{ route('forum.thread', $thread->slug) }}" class="p-4 rounded-xl bg-slate-900/60 border border-slate-800/80 hover:border-slate-700 flex flex-col sm:flex-row sm:items-center justify-between gap-3 transition-all group">
                    <div class="space-y-1">
                        <div class="flex items-center space-x-2">
                            <span class="px-2 py-0.5 rounded text-[10px] font-bold uppercase bg-slate-800 text-cyan-400">
                                {{ $thread->category->name }}
                            </span>
                            @if($thread->is_pinned)
                                <span class="px-2 py-0.5 rounded text-[10px] font-bold uppercase bg-amber-950 text-amber-400 border border-amber-800">Fijado</span>
                            @endif
                        </div>
                        <h4 class="font-semibold text-sm text-slate-200 group-hover:text-cyan-400 transition-colors">
                            {{ $thread->title }}
                        </h4>
                        <div class="flex items-center space-x-3 text-xs text-slate-400">
                            <span>Por: <strong class="text-slate-300">{{ $thread->author->name }}</strong></span>
                            <span>•</span>
                            <span>{{ $thread->created_at->diffForHumans() }}</span>
                        </div>
                    </div>

                    <div class="flex items-center space-x-3 shrink-0">
                        <span class="px-3 py-1 rounded-lg bg-slate-950 border border-slate-800 text-xs text-slate-300 font-semibold flex items-center space-x-1.5">
                            <svg class="w-4 h-4 text-cyan-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/></svg>
                            <span>{{ $thread->posts_count }} respuestas</span>
                        </span>
                    </div>
                </a>
            @endforeach
        </div>
    </div>
</div>
@endsection

