@extends('layouts.app')

@section('title', 'Sala de Partida #' . $match->id . ' - ' . $match->tournament->title)

@section('content')
<div class="py-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <!-- Breadcrumb -->
    <div class="flex items-center space-x-2 text-xs text-slate-400 mb-6">
        <a href="{{ route('tournaments.show', $match->tournament->slug) }}" class="text-cyan-400 hover:underline">
            ← {{ $match->tournament->title }}
        </a>
        <span>•</span>
        <a href="{{ route('tournaments.brackets', $match->tournament->slug) }}" class="text-slate-400 hover:text-white">
            Cuadro de Brackets
        </a>
        <span>•</span>
        <span class="text-white font-semibold">{{ $match->round_name }} (Partida #{{ $match->match_number }})</span>
    </div>

    <!-- Match Header Banner -->
    <div class="bg-[#111827] border {{ $match->status === 'dispute' ? 'border-rose-500/60 shadow-rose-950/40' : 'border-slate-800' }} rounded-2xl p-6 sm:p-8 mb-8 shadow-2xl relative overflow-hidden">
        <div class="flex flex-col md:flex-row items-center justify-between gap-6">

            <!-- Player 1 -->
            <div class="flex-1 flex flex-col items-center sm:items-start text-center sm:text-left space-y-2">
                @if($match->player1)
                    <div class="flex items-center space-x-3">
                        <img src="{{ $match->player1->avatar_url }}" alt="{{ $match->player1->name }}" class="w-16 h-16 rounded-2xl object-cover border-2 {{ $match->winner_id === $match->player1_id ? 'border-emerald-400 shadow-lg shadow-emerald-500/30' : 'border-slate-700' }}">
                        <div>
                            <div class="flex items-center space-x-2">
                                <a href="{{ route('profile.show', $match->player1->name) }}" class="font-gaming text-lg font-bold text-white hover:text-cyan-400 transition-colors">
                                    {{ $match->player1->name }}
                                </a>
                                @if($match->winner_id === $match->player1_id)
                                    <span class="px-2 py-0.5 rounded text-[10px] font-bold font-gaming bg-emerald-950 text-emerald-300 border border-emerald-600">GANADOR 🏆</span>
                                @endif
                            </div>
                            <div class="text-xs text-slate-400 mt-0.5">
                                Game ID: <strong class="text-cyan-300">{{ $match->player1->riot_id ?? ($match->player1->steam_id ?? 'No especificado') }}</strong>
                            </div>
                        </div>
                    </div>
                @else
                    <div class="flex items-center space-x-3 opacity-60">
                        <div class="w-16 h-16 rounded-2xl bg-slate-800 flex items-center justify-center text-xl text-slate-500 font-bold">?</div>
                        <div>
                            <div class="font-gaming text-lg font-bold text-slate-500 italic">Por Determinar</div>
                        </div>
                    </div>
                @endif
            </div>

            <!-- Score & Status -->
            <div class="flex flex-col items-center justify-center px-6 py-2 text-center">
                <div class="font-gaming text-4xl sm:text-5xl font-extrabold tracking-wider text-white">
                    {{ $match->player1_score }} <span class="text-slate-600">-</span> {{ $match->player2_score }}
                </div>
                <span class="mt-2 px-3 py-1 rounded-full text-xs font-bold uppercase tracking-wider {{ $match->status === 'finished' ? 'bg-emerald-950 text-emerald-400 border border-emerald-800' : ($match->status === 'ongoing' ? 'bg-amber-950 text-amber-400 border border-amber-800 animate-pulse' : ($match->status === 'dispute' ? 'bg-rose-950 text-rose-400 border border-rose-800' : 'bg-slate-800 text-slate-400')) }}">
                    {{ $match->status === 'finished' ? 'Partida Finalizada' : ($match->status === 'ongoing' ? 'En Disputa Directa' : ($match->status === 'dispute' ? 'En Disputa Arbitral' : 'En Espera')) }}
                </span>
                <span class="text-[11px] text-slate-500 mt-1">Juego: {{ $match->tournament->game }}</span>
            </div>

            <!-- Player 2 -->
            <div class="flex-1 flex flex-col items-center sm:items-end text-center sm:text-right space-y-2">
                @if($match->player2)
                    <div class="flex flex-row-reverse sm:flex-row items-center space-x-3 sm:space-x-reverse">
                        <div>
                            <div class="flex items-center justify-end space-x-2">
                                @if($match->winner_id === $match->player2_id)
                                    <span class="px-2 py-0.5 rounded text-[10px] font-bold font-gaming bg-emerald-950 text-emerald-300 border border-emerald-600">GANADOR 🏆</span>
                                @endif
                                <a href="{{ route('profile.show', $match->player2->name) }}" class="font-gaming text-lg font-bold text-white hover:text-cyan-400 transition-colors">
                                    {{ $match->player2->name }}
                                </a>
                            </div>
                            <div class="text-xs text-slate-400 mt-0.5">
                                Game ID: <strong class="text-cyan-300">{{ $match->player2->riot_id ?? ($match->player2->steam_id ?? 'No especificado') }}</strong>
                            </div>
                        </div>
                        <img src="{{ $match->player2->avatar_url }}" alt="{{ $match->player2->name }}" class="w-16 h-16 rounded-2xl object-cover border-2 {{ $match->winner_id === $match->player2_id ? 'border-emerald-400 shadow-lg shadow-emerald-500/30' : 'border-slate-700' }}">
                    </div>
                @else
                    <div class="flex items-center space-x-3 opacity-60">
                        <div>
                            <div class="font-gaming text-lg font-bold text-slate-500 italic">Por Determinar</div>
                        </div>
                        <div class="w-16 h-16 rounded-2xl bg-slate-800 flex items-center justify-center text-xl text-slate-500 font-bold">?</div>
                    </div>
                @endif
            </div>

        </div>

        @if($match->status === 'dispute')
            <div class="mt-6 p-4 rounded-xl bg-rose-950/80 border border-rose-500/40 text-rose-200 text-xs">
                <div class="font-bold uppercase tracking-wider mb-1 flex items-center space-x-1.5">
                    <svg class="w-4 h-4 text-rose-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                    <span>INCIDENCIA / DISPUTA EN CURSO</span>
                </div>
                <p><strong>Motivo reportado:</strong> {{ $match->dispute_reason }}</p>
                <p class="text-[11px] text-rose-300 mt-1">Un moderador o administrador está revisando la partida. Podéis aportar capturas o comentarios a través del chat de la sala.</p>
            </div>
        @endif
    </div>

    <!-- Grid: Chat & Result Submission -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">

        <!-- Left: Private Match Chat -->
        <div class="lg:col-span-7 bg-[#111827] border border-slate-800 rounded-2xl p-6 flex flex-col h-[520px] shadow-xl">
            <div class="flex items-center justify-between pb-3 border-b border-slate-800">
                <div class="flex items-center space-x-2">
                    <div class="w-2.5 h-2.5 rounded-full bg-emerald-400 animate-pulse"></div>
                    <h3 class="font-gaming text-sm font-bold text-white tracking-wider">CHAT PRIVADO DE LA PARTIDA</h3>
                </div>
                <span class="text-[11px] text-slate-400 font-medium">Solo rivales y moderadores</span>
            </div>

            <!-- Messages Stream -->
            <div id="matchChatMessages" class="flex-grow overflow-y-auto py-4 space-y-3 pr-2">
                @forelse($match->messages as $msg)
                    <div class="flex items-start space-x-3 {{ Auth::check() && $msg->user_id === Auth::id() ? 'flex-row-reverse space-x-reverse' : '' }}">
                        <img src="{{ $msg->user->avatar_url }}" alt="{{ $msg->user->name }}" class="w-8 h-8 rounded-lg object-cover border border-slate-700 shrink-0">
                        <div class="max-w-[75%] space-y-1">
                            <div class="flex items-center space-x-2 text-[10px] text-slate-400 {{ Auth::check() && $msg->user_id === Auth::id() ? 'justify-end' : '' }}">
                                <span class="font-bold text-slate-300">{{ $msg->user->name }}</span>
                                @if($msg->user->canModerate())
                                    <span class="px-1.5 py-0.2 rounded bg-amber-950 text-amber-400 font-bold uppercase text-[9px]">Árbitro</span>
                                @endif
                                <span>{{ $msg->created_at->format('H:i') }}</span>
                            </div>
                            <div class="p-3 rounded-xl text-xs {{ Auth::check() && $msg->user_id === Auth::id() ? 'bg-cyan-600 text-white rounded-tr-none' : 'bg-slate-800/90 text-slate-200 rounded-tl-none border border-slate-700/60' }}">
                                {{ $msg->message }}
                            </div>
                        </div>
                    </div>
                @empty
                    <div id="noChatMsg" class="h-full flex items-center justify-center text-xs text-slate-500 italic">
                        No hay mensajes en esta sala. Usa el chat para acordar la sala de juego o compartir contraseñas.
                    </div>
                @endforelse
            </div>

            <!-- Send Message Input Form -->
            @if(Auth::check() && ($isParticipant || $canModerate))
                <form id="matchChatForm" action="{{ route('matches.messages.send', $match->id) }}" method="POST" class="pt-3 border-t border-slate-800 flex items-center space-x-2">
                    @csrf
                    <input type="text" id="matchChatInput" name="message" required maxlength="500" placeholder="Escribe un mensaje para tu rival o árbitro..."
                           class="flex-grow px-4 py-2.5 rounded-xl bg-slate-900 border border-slate-700 text-white placeholder-slate-500 text-xs focus:outline-none focus:border-cyan-500">
                    <button type="submit" class="px-5 py-2.5 rounded-xl font-gaming text-xs font-bold text-black bg-cyan-400 hover:bg-cyan-300 transition-all shrink-0">
                        ENVIAR
                    </button>
                </form>
            @else
                <div class="pt-3 border-t border-slate-800 text-center text-xs text-slate-500">
                    Solo los jugadores participantes o el árbitro pueden escribir en este chat.
                </div>
            @endif
        </div>

        <!-- Right: Actions, Score Submission & Proof -->
        <div class="lg:col-span-5 space-y-6">

            <!-- Submit Result Card -->
            @if($match->status !== 'finished' && Auth::check() && ($isParticipant || $canModerate))
                <div class="bg-[#111827] border border-cyan-500/30 rounded-2xl p-6 shadow-xl space-y-4">
                    <div>
                        <h3 class="font-gaming text-sm font-bold text-white tracking-wider">REPORTAR RESULTADO FINAL</h3>
                        <p class="text-xs text-slate-400 mt-1">Ingresa el resultado final de los mapas/puntos para cerrar el match.</p>
                    </div>

                    <form action="{{ route('matches.result', $match->id) }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                        @csrf

                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label class="block text-[11px] font-bold text-slate-300 uppercase mb-1 truncate">
                                    {{ $match->player1 ? $match->player1->name : 'Jugador 1' }}
                                </label>
                                <input type="number" name="player1_score" min="0" max="99" required value="{{ $match->player1_score }}"
                                       class="w-full px-3 py-2 rounded-xl bg-slate-900 border border-slate-700 text-center font-gaming text-lg text-white focus:outline-none focus:border-cyan-500">
                            </div>

                            <div>
                                <label class="block text-[11px] font-bold text-slate-300 uppercase mb-1 truncate">
                                    {{ $match->player2 ? $match->player2->name : 'Jugador 2' }}
                                </label>
                                <input type="number" name="player2_score" min="0" max="99" required value="{{ $match->player2_score }}"
                                       class="w-full px-3 py-2 rounded-xl bg-slate-900 border border-slate-700 text-center font-gaming text-lg text-white focus:outline-none focus:border-cyan-500">
                            </div>
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-slate-300 mb-1">Captura de Pantalla de Victoria (Opcional pero recomendada)</label>
                            <input type="file" name="proof_image" accept="image/*"
                                   class="w-full text-xs text-slate-400 file:mr-3 file:py-2 file:px-3 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-slate-800 file:text-slate-200 hover:file:bg-slate-700">
                        </div>

                        <button type="submit" class="w-full py-3 px-4 rounded-xl font-gaming text-xs font-bold text-black bg-gradient-to-r from-emerald-400 to-teal-400 hover:from-emerald-300 shadow-lg shadow-emerald-500/20 transition-all">
                            VALIDAR Y ENVIAR RESULTADO
                        </button>
                    </form>
                </div>
            @endif

            <!-- Proof of victory display if exists -->
            @if($match->proof_image)
                <div class="bg-[#111827] border border-slate-800 rounded-2xl p-6 shadow-xl space-y-3">
                    <h3 class="font-gaming text-xs font-bold text-white tracking-wider uppercase">Captura de Victoria Adjunta</h3>
                    <a href="{{ asset('storage/' . $match->proof_image) }}" target="_blank" class="block rounded-xl overflow-hidden border border-slate-700 group">
                        <img src="{{ asset('storage/' . $match->proof_image) }}" alt="Captura de resultado" class="w-full h-44 object-cover group-hover:scale-105 transition-transform duration-300">
                    </a>
                </div>
            @endif

            <!-- Open Dispute Button / Form -->
            @if($match->status !== 'dispute' && $match->status !== 'finished' && Auth::check() && $isParticipant)
                <div class="bg-[#111827] border border-slate-800 rounded-2xl p-6 shadow-xl space-y-3">
                    <div>
                        <h4 class="font-gaming text-xs font-bold text-rose-400 uppercase tracking-wider">¿Problemas con el rival?</h4>
                        <p class="text-[11px] text-slate-400 mt-1">Si el rival no se presenta, usa hacks o hay discrepancias en el marcador, abre una disputa.</p>
                    </div>

                    <form action="{{ route('matches.dispute', $match->id) }}" method="POST" class="space-y-3">
                        @csrf
                        <textarea name="dispute_reason" rows="2" required placeholder="Describe brevemente el motivo de la disputa arbitral..."
                                  class="w-full px-3 py-2 rounded-xl bg-slate-900 border border-slate-700 text-xs text-white placeholder-slate-500 focus:outline-none focus:border-rose-500"></textarea>

                        <button type="submit" class="w-full py-2.5 px-3 rounded-xl text-xs font-bold text-rose-300 bg-rose-950/60 hover:bg-rose-900 border border-rose-800/80 transition-all">
                            Abrir Disputa Arbitral
                        </button>
                    </form>
                </div>
            @endif

        </div>

    </div>
</div>

@section('scripts')
<script>
// Auto scroll to bottom of chat
const chatBox = document.getElementById('matchChatMessages');
if (chatBox) {
    chatBox.scrollTop = chatBox.scrollHeight;
}

// Auto polling for match chat
setInterval(async () => {
    try {
        const res = await fetch("{{ route('matches.messages.get', $match->id) }}");
        if (res.ok) {
            const data = await res.json();
            const currentUserId = {{ Auth::id() ?? 0 }};
            if (data.messages && data.messages.length > 0) {
                const noMsg = document.getElementById('noChatMsg');
                if (noMsg) noMsg.remove();

                let html = '';
                data.messages.forEach(msg => {
                    const isMe = msg.user_id === currentUserId;
                    html += `
                        <div class="flex items-start space-x-3 ${isMe ? 'flex-row-reverse space-x-reverse' : ''}">
                            <img src="${msg.user_avatar}" alt="${msg.user_name}" class="w-8 h-8 rounded-lg object-cover border border-slate-700 shrink-0">
                            <div class="max-w-[75%] space-y-1">
                                <div class="flex items-center space-x-2 text-[10px] text-slate-400 ${isMe ? 'justify-end' : ''}">
                                    <span class="font-bold text-slate-300">${msg.user_name}</span>
                                    <span>${msg.time}</span>
                                </div>
                                <div class="p-3 rounded-xl text-xs ${isMe ? 'bg-cyan-600 text-white rounded-tr-none' : 'bg-slate-800/90 text-slate-200 rounded-tl-none border border-slate-700/60'}">
                                    ${msg.text}
                                </div>
                            </div>
                        </div>
                    `;
                });
                chatBox.innerHTML = html;
            }
        }
    } catch (e) {
        // silent fail in polling
    }
}, 5000);
</script>
@endsection
@endsection

