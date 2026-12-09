@extends('layouts.app')

@section('title', 'Sala de Chat Global en Vivo')

@section('content')
<div class="py-10 max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
        <div>
            <div class="flex items-center space-x-2">
                <span class="w-2.5 h-2.5 rounded-full bg-emerald-400 animate-pulse"></span>
                <h1 class="font-gaming text-2xl sm:text-3xl font-extrabold text-white tracking-wide">CHAT GLOBAL DE LA COMUNIDAD</h1>
            </div>
            <p class="text-xs text-slate-400 mt-1">Conecta con jugadores en tiempo real, busca compañeros de equipo y comenta los torneos</p>
        </div>

        <div class="flex items-center space-x-2 text-xs">
            <span class="px-3 py-1.5 rounded-xl bg-slate-900 border border-slate-800 text-slate-300 flex items-center space-x-1.5">
                <span class="w-2 h-2 rounded-full bg-emerald-400"></span>
                <span>Conexión en Directo</span>
            </span>
        </div>
    </div>

    <!-- Chat Container -->
    <div class="bg-[#111827] border border-slate-800 rounded-2xl overflow-hidden shadow-2xl flex flex-col h-[600px]">
        <!-- Top Bar inside Chat -->
        <div class="px-6 py-3.5 bg-slate-900/80 border-b border-slate-800 flex items-center justify-between text-xs">
            <div class="flex items-center space-x-2">
                <span class="text-slate-400">Canal:</span>
                <span class="font-bold text-cyan-400 font-gaming">#GENERAL-GAMING</span>
            </div>
            <div class="text-[11px] text-slate-400">
                Norma: Respeto mutuo y juego limpio. Pulsa el icono 🚨 para reportar mensajes inapropiados.
            </div>
        </div>

        <!-- Messages Box -->
        <div id="globalChatBox" class="flex-grow p-6 overflow-y-auto space-y-4">
            <div class="text-center py-4 text-xs text-slate-500">
                Cargando mensajes del canal...
            </div>
        </div>

        <!-- Message Input -->
        <div class="p-4 bg-slate-900/90 border-t border-slate-800">
            @auth
                <form id="globalChatForm" class="flex items-center space-x-3">
                    @csrf
                    <input type="text" id="globalChatInput" required maxlength="500" placeholder="Escribe tu mensaje en el chat público..."
                           class="flex-grow px-4 py-3 rounded-xl bg-slate-950 border border-slate-700/80 text-white placeholder-slate-500 text-xs sm:text-sm focus:outline-none focus:border-cyan-500 transition-all">
                    <button type="submit" class="px-6 py-3 rounded-xl font-gaming text-xs font-bold text-black bg-gradient-to-r from-cyan-400 to-indigo-400 hover:from-cyan-300 shadow-lg shadow-cyan-500/20 transition-all shrink-0">
                        ENVIAR
                    </button>
                </form>
            @else
                <div class="text-center py-2 text-xs text-slate-400 space-y-2">
                    <span>Para participar en el chat en tiempo real necesitas una cuenta de jugador.</span>
                    <div>
                        <a href="{{ route('login') }}" class="inline-block px-4 py-1.5 rounded-lg text-xs font-bold text-black bg-cyan-400 hover:bg-cyan-300">
                            Iniciar Sesión
                        </a>
                    </div>
                </div>
            @endauth
        </div>
    </div>
</div>

<!-- Report Modal -->
<div id="reportModal" class="hidden fixed inset-0 z-50 bg-black/80 backdrop-blur-sm flex items-center justify-center p-4">
    <div class="bg-[#111827] border border-slate-800 rounded-2xl max-w-md w-full p-6 space-y-4 shadow-2xl">
        <div class="flex items-center justify-between pb-2 border-b border-slate-800">
            <h3 class="font-gaming text-sm font-bold text-white tracking-wide">REPORTAR MENSAJE DE CHAT</h3>
            <button type="button" onclick="closeReportModal()" class="text-slate-400 hover:text-white">✕</button>
        </div>

        <form action="{{ route('reports.store') }}" method="POST" class="space-y-4">
            @csrf
            <input type="hidden" id="reportable_type" name="reportable_type" value="chat_message">
            <input type="hidden" id="reportable_id" name="reportable_id">
            <input type="hidden" id="reported_user_id" name="reported_user_id">

            <div>
                <label for="reason" class="block text-xs font-semibold text-slate-300 uppercase mb-1">Motivo del reporte *</label>
                <select id="reason" name="reason" required class="w-full px-3 py-2 rounded-xl bg-slate-900 border border-slate-700 text-xs text-white">
                    <option value="Lenguaje tóxico o insultos">Lenguaje tóxico o insultos</option>
                    <option value="Spam de enlaces o invitaciones">Spam de enlaces o invitaciones</option>
                    <option value="Acoso o amenazas">Acoso o amenazas</option>
                    <option value="Publicación de trampas o hacks">Publicación de trampas o hacks</option>
                </select>
            </div>

            <div>
                <label for="details" class="block text-xs font-semibold text-slate-300 uppercase mb-1">Detalles adicionales</label>
                <textarea id="details" name="details" rows="2" placeholder="Información relevante para los moderadores..."
                          class="w-full px-3 py-2 rounded-xl bg-slate-900 border border-slate-700 text-xs text-white"></textarea>
            </div>

            <div class="flex justify-end space-x-2 pt-2">
                <button type="button" onclick="closeReportModal()" class="px-4 py-2 rounded-xl text-xs font-semibold text-slate-400 hover:text-white bg-slate-800">
                    Cancelar
                </button>
                <button type="submit" class="px-5 py-2 rounded-xl text-xs font-bold text-white bg-rose-600 hover:bg-rose-500 shadow-md">
                    Enviar a Moderación
                </button>
            </div>
        </form>
    </div>
</div>

@section('scripts')
<script>
const currentUserId = {{ Auth::id() ?? 0 }};
const chatBox = document.getElementById('globalChatBox');
let isScrolledToBottom = true;

chatBox.addEventListener('scroll', () => {
    isScrolledToBottom = (chatBox.scrollHeight - chatBox.scrollTop - chatBox.clientHeight) < 50;
});

async function loadMessages() {
    try {
        const res = await fetch("{{ route('chat.messages.get') }}");
        if (res.ok) {
            const data = await res.json();
            let html = '';
            data.messages.forEach(msg => {
                const isMe = msg.user_id === currentUserId;
                const roleBadge = msg.user_role === 'admin'
                    ? '<span class="px-1.5 py-0.2 rounded bg-red-950 text-red-400 font-bold uppercase text-[9px]">Admin</span>'
                    : (msg.user_role === 'moderator'
                        ? '<span class="px-1.5 py-0.2 rounded bg-purple-950 text-purple-400 font-bold uppercase text-[9px]">Mod</span>'
                        : '');

                html += `
                    <div class="flex items-start space-x-3 ${isMe ? 'flex-row-reverse space-x-reverse' : ''}">
                        <img src="${msg.user_avatar}" alt="${msg.user_name}" class="w-8 h-8 rounded-lg object-cover border border-slate-700 shrink-0">
                        <div class="max-w-[75%] space-y-1">
                            <div class="flex items-center space-x-2 text-[10px] text-slate-400 ${isMe ? 'justify-end' : ''}">
                                <a href="/jugador/${msg.user_name}" class="font-bold text-slate-300 hover:text-cyan-400 transition-colors">${msg.user_name}</a>
                                ${roleBadge}
                                <span>${msg.time}</span>
                                ${!isMe && currentUserId > 0 ? `<button onclick="openReportModal(${msg.id}, ${msg.user_id})" class="text-slate-500 hover:text-rose-400 text-xs ml-1" title="Reportar mensaje">🚨</button>` : ''}
                            </div>
                            <div class="p-3 rounded-xl text-xs ${isMe ? 'bg-cyan-600 text-white rounded-tr-none' : 'bg-slate-800 text-slate-200 rounded-tl-none border border-slate-700/60'}">
                                ${msg.message}
                            </div>
                        </div>
                    </div>
                `;
            });
            chatBox.innerHTML = html;
            if (isScrolledToBottom) {
                chatBox.scrollTop = chatBox.scrollHeight;
            }
        }
    } catch (e) {
        // silent polling catch
    }
}

// Initial load & Polling every 3.5s
loadMessages();
setInterval(loadMessages, 3500);

// Form submit
const chatForm = document.getElementById('globalChatForm');
if (chatForm) {
    chatForm.addEventListener('submit', async (e) => {
        e.preventDefault();
        const input = document.getElementById('globalChatInput');
        const text = input.value.trim();
        if (!text) return;

        input.value = '';

        try {
            const token = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
            const res = await fetch("{{ route('chat.messages.send') }}", {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': token,
                    'Accept': 'application/json'
                },
                body: JSON.stringify({ message: text })
            });

            if (res.ok) {
                loadMessages();
            }
        } catch (e) {
            console.error(e);
        }
    });
}

function openReportModal(id, userId) {
    document.getElementById('reportable_id').value = id;
    document.getElementById('reported_user_id').value = userId || '';
    document.getElementById('reportModal').classList.remove('hidden');
}

function closeReportModal() {
    document.getElementById('reportModal').classList.add('hidden');
}
</script>
@endsection
@endsection

