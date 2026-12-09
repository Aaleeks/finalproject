@extends('layouts.app')

@section('title', $thread->title . ' - Foros')

@section('content')
<div class="py-10 max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
    <!-- Breadcrumb -->
    <div class="flex items-center space-x-2 text-xs text-slate-400 mb-6">
        <a href="{{ route('forum.index') }}" class="text-cyan-400 hover:underline">Foros</a>
        <span>•</span>
        <a href="{{ route('forum.category', $thread->category->slug) }}" class="text-cyan-400 hover:underline">{{ $thread->category->name }}</a>
        <span>•</span>
        <span class="text-white font-semibold truncate">{{ $thread->title }}</span>
    </div>

    <!-- Thread Title Header -->
    <div class="mb-6 space-y-2">
        <div class="flex items-center space-x-2">
            <span class="px-2.5 py-0.5 rounded-lg text-xs font-bold uppercase bg-slate-900 border border-slate-800 text-cyan-400">
                {{ $thread->category->name }}
            </span>
            @if($thread->is_pinned)
                <span class="px-2.5 py-0.5 rounded-lg text-xs font-bold uppercase bg-amber-950 text-amber-400 border border-amber-800">Fijado por Moderación</span>
            @endif
            @if($thread->is_locked)
                <span class="px-2.5 py-0.5 rounded-lg text-xs font-bold uppercase bg-rose-950 text-rose-400 border border-rose-800">Tema Cerrado</span>
            @endif
        </div>
        <h1 class="font-gaming text-2xl sm:text-3xl font-extrabold text-white tracking-wide">
            {{ $thread->title }}
        </h1>
        <div class="text-xs text-slate-400 flex items-center space-x-4">
            <span>Vistas: <strong class="text-slate-300">{{ $thread->views_count }}</strong></span>
            <span>•</span>
            <span>Respuestas: <strong class="text-cyan-400">{{ $thread->posts->count() }}</strong></span>
            <span>•</span>
            <span>Publicado: <strong>{{ $thread->created_at->format('d/m/Y H:i') }}</strong></span>
        </div>
    </div>

    <!-- Main Original Post -->
    <div class="bg-[#111827] border border-slate-800 rounded-2xl p-6 sm:p-8 shadow-xl mb-8 space-y-6">
        <!-- Author Header -->
        <div class="flex items-center justify-between pb-4 border-b border-slate-800">
            <div class="flex items-center space-x-3">
                <img src="{{ $thread->author->avatar_url }}" alt="{{ $thread->author->name }}" class="w-12 h-12 rounded-xl object-cover border border-cyan-500/40">
                <div>
                    <div class="flex items-center space-x-2">
                        <a href="{{ route('profile.show', $thread->author->name) }}" class="font-bold text-white hover:text-cyan-400 transition-colors">
                            {{ $thread->author->name }}
                        </a>
                        <span class="px-2 py-0.2 rounded text-[10px] font-bold uppercase {{ $thread->author->role === 'admin' ? 'bg-red-950 text-red-400 border border-red-800' : ($thread->author->role === 'moderator' ? 'bg-purple-950 text-purple-400 border border-purple-800' : 'bg-slate-800 text-slate-400') }}">
                            {{ $thread->author->role }}
                        </span>
                    </div>
                    <div class="text-xs text-slate-400 mt-0.5">
                        {{ $thread->author->riot_id ?? ($thread->author->steam_id ?? 'Miembro de la comunidad') }}
                    </div>
                </div>
            </div>

            <!-- Report Button -->
            @auth
                <button type="button" onclick="openReportModal('forum_thread', {{ $thread->id }}, {{ $thread->user_id }})" class="p-2 rounded-lg bg-slate-900 hover:bg-rose-950/40 text-slate-400 hover:text-rose-400 border border-slate-800 transition-all text-xs flex items-center space-x-1.5" title="Reportar contenido inapropiado">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                    <span class="hidden sm:inline">Reportar</span>
                </button>
            @endauth
        </div>

        <!-- Post Content -->
        <div class="text-sm text-slate-200 leading-relaxed whitespace-pre-line">
            {{ $thread->content }}
        </div>
    </div>

    <!-- Replies Stream -->
    <div class="space-y-4 mb-8">
        <h3 class="font-gaming text-lg font-bold text-white tracking-wide">
            RESPUESTAS ({{ $thread->posts->count() }})
        </h3>

        @forelse($thread->posts as $post)
            <div class="bg-[#111827] border border-slate-800/80 rounded-2xl p-6 shadow-md space-y-4">
                <div class="flex items-center justify-between pb-3 border-b border-slate-800/80">
                    <div class="flex items-center space-x-3">
                        <img src="{{ $post->author->avatar_url }}" alt="{{ $post->author->name }}" class="w-10 h-10 rounded-xl object-cover border border-slate-700">
                        <div>
                            <div class="flex items-center space-x-2">
                                <a href="{{ route('profile.show', $post->author->name) }}" class="font-bold text-sm text-white hover:text-cyan-400 transition-colors">
                                    {{ $post->author->name }}
                                </a>
                                @if($post->author->role !== 'user')
                                    <span class="px-2 py-0.2 rounded text-[10px] font-bold uppercase {{ $post->author->role === 'admin' ? 'bg-red-950 text-red-400' : 'bg-purple-950 text-purple-400' }}">
                                        {{ $post->author->role }}
                                    </span>
                                @endif
                            </div>
                            <span class="text-[11px] text-slate-400">{{ $post->created_at->diffForHumans() }}</span>
                        </div>
                    </div>

                    @auth
                        <button type="button" onclick="openReportModal('forum_post', {{ $post->id }}, {{ $post->user_id }})" class="p-1.5 rounded-lg text-slate-500 hover:text-rose-400 transition-colors text-xs" title="Reportar comentario">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                        </button>
                    @endauth
                </div>

                <div class="text-xs sm:text-sm text-slate-300 leading-relaxed whitespace-pre-line">
                    {{ $post->content }}
                </div>
            </div>
        @empty
            <div class="p-6 text-center text-xs text-slate-500 bg-[#111827] rounded-xl border border-slate-800">
                Aún no hay respuestas en este tema. ¡Sé el primero en aportar a la conversación!
            </div>
        @endforelse
    </div>

    <!-- Reply Form -->
    @if(! $thread->is_locked)
        @auth
            <div class="bg-[#111827] border border-slate-800 rounded-2xl p-6 shadow-xl space-y-4">
                <h4 class="font-gaming text-sm font-bold text-white tracking-wide">PUBLICAR UNA RESPUESTA</h4>
                <form action="{{ route('forum.post.store', $thread->id) }}" method="POST" class="space-y-4">
                    @csrf
                    <textarea name="content" rows="4" required placeholder="Escribe tu respuesta aquí..."
                              class="w-full px-4 py-3 rounded-xl bg-slate-900 border border-slate-700/80 text-white placeholder-slate-500 text-sm focus:outline-none focus:border-cyan-500"></textarea>

                    <div class="flex justify-end">
                        <button type="submit" class="px-6 py-2.5 rounded-xl font-gaming text-xs font-bold text-black bg-cyan-400 hover:bg-cyan-300 shadow-lg shadow-cyan-500/20 transition-all">
                            ENVIAR RESPUESTA
                        </button>
                    </div>
                </form>
            </div>
        @else
            <div class="p-6 rounded-2xl bg-slate-900/80 border border-slate-800 text-center space-y-3">
                <p class="text-xs text-slate-400">Debes tener una cuenta de jugador para responder a los temas del foro.</p>
                <a href="{{ route('login') }}" class="inline-block px-5 py-2.5 rounded-xl text-xs font-gaming font-bold text-black bg-cyan-400 hover:bg-cyan-300 transition-all">
                    Iniciar Sesión para Responder
                </a>
            </div>
        @endauth
    @else
        <div class="p-4 rounded-xl bg-rose-950/40 border border-rose-800/60 text-center text-xs text-rose-300 font-semibold">
            🔒 Este tema ha sido cerrado por el equipo de moderación y no admite nuevas respuestas.
        </div>
    @endif
</div>

<!-- Modal Report Component -->
<div id="reportModal" class="hidden fixed inset-0 z-50 bg-black/80 backdrop-blur-sm flex items-center justify-center p-4">
    <div class="bg-[#111827] border border-slate-800 rounded-2xl max-w-md w-full p-6 space-y-4 shadow-2xl">
        <div class="flex items-center justify-between pb-2 border-b border-slate-800">
            <h3 class="font-gaming text-sm font-bold text-white tracking-wide">REPORTAR CONTENIDO</h3>
            <button type="button" onclick="closeReportModal()" class="text-slate-400 hover:text-white">✕</button>
        </div>

        <form action="{{ route('reports.store') }}" method="POST" class="space-y-4">
            @csrf
            <input type="hidden" id="reportable_type" name="reportable_type">
            <input type="hidden" id="reportable_id" name="reportable_id">
            <input type="hidden" id="reported_user_id" name="reported_user_id">

            <div>
                <label for="reason" class="block text-xs font-semibold text-slate-300 uppercase mb-1">Motivo del reporte *</label>
                <select id="reason" name="reason" required class="w-full px-3 py-2 rounded-xl bg-slate-900 border border-slate-700 text-xs text-white">
                    <option value="Lenguaje ofensivo o acoso">Lenguaje ofensivo o acoso</option>
                    <option value="Spam o publicidad no deseada">Spam o publicidad no deseada</option>
                    <option value="Incitación al odio">Incitación al odio</option>
                    <option value="Trampas o contenido malicioso">Trampas o contenido malicioso</option>
                    <option value="Otro motivo">Otro motivo</option>
                </select>
            </div>

            <div>
                <label for="details" class="block text-xs font-semibold text-slate-300 uppercase mb-1">Detalles adicionales</label>
                <textarea id="details" name="details" rows="3" placeholder="Explica brevemente qué regla se ha infringido..."
                          class="w-full px-3 py-2 rounded-xl bg-slate-900 border border-slate-700 text-xs text-white"></textarea>
            </div>

            <div class="flex justify-end space-x-2 pt-2">
                <button type="button" onclick="closeReportModal()" class="px-4 py-2 rounded-xl text-xs font-semibold text-slate-400 hover:text-white bg-slate-800">
                    Cancelar
                </button>
                <button type="submit" class="px-5 py-2 rounded-xl text-xs font-bold text-white bg-rose-600 hover:bg-rose-500 shadow-md shadow-rose-600/30">
                    Enviar Reporte
                </button>
            </div>
        </form>
    </div>
</div>

<script>
function openReportModal(type, id, reportedUserId) {
    document.getElementById('reportable_type').value = type;
    document.getElementById('reportable_id').value = id;
    document.getElementById('reported_user_id').value = reportedUserId || '';
    document.getElementById('reportModal').classList.remove('hidden');
}

function closeReportModal() {
    document.getElementById('reportModal').classList.add('hidden');
}
</script>
@endsection

