@extends('layouts.admin')

@section('page_title', 'Gestión de Usuarios & Roles')

@section('content')
<div class="space-y-6">
    <!-- Top Filter Bar -->
    <div class="bg-[#111827] border border-slate-800 p-4 rounded-2xl shadow-lg">
        <form method="GET" action="{{ route('admin.users') }}" class="grid grid-cols-1 sm:grid-cols-12 gap-4">
            <div class="sm:col-span-5">
                <input type="text" name="search" value="{{ request('search') }}"
                       placeholder="Buscar por nombre, email o Riot ID..."
                       class="w-full px-3.5 py-2 rounded-xl bg-slate-900 border border-slate-700 text-xs text-white placeholder-slate-500 focus:outline-none focus:border-amber-500">
            </div>

            <div class="sm:col-span-3">
                <select name="role" class="w-full px-3.5 py-2 rounded-xl bg-slate-900 border border-slate-700 text-xs text-white focus:outline-none focus:border-amber-500">
                    <option value="">Todos los Roles</option>
                    <option value="user" {{ request('role') === 'user' ? 'selected' : '' }}>Usuario / Jugador</option>
                    <option value="moderator" {{ request('role') === 'moderator' ? 'selected' : '' }}>Moderador</option>
                    <option value="admin" {{ request('role') === 'admin' ? 'selected' : '' }}>Administrador</option>
                </select>
            </div>

            <div class="sm:col-span-2">
                <select name="status" class="w-full px-3.5 py-2 rounded-xl bg-slate-900 border border-slate-700 text-xs text-white focus:outline-none focus:border-amber-500">
                    <option value="">Cualquier Estado</option>
                    <option value="active" {{ request('status') === 'active' ? 'selected' : '' }}>Activos</option>
                    <option value="banned" {{ request('status') === 'banned' ? 'selected' : '' }}>Baneados</option>
                </select>
            </div>

            <div class="sm:col-span-2">
                <button type="submit" class="w-full py-2 px-4 rounded-xl font-gaming text-xs font-bold text-black bg-amber-400 hover:bg-amber-300 transition-all">
                    FILTRAR
                </button>
            </div>
        </form>
    </div>

    <!-- Users Table -->
    <div class="bg-[#111827] border border-slate-800 rounded-2xl overflow-hidden shadow-xl">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-slate-900/90 text-slate-400 font-bold uppercase border-b border-slate-800">
                    <tr>
                        <th class="p-4">Usuario</th>
                        <th class="p-4">Game IDs</th>
                        <th class="p-4 text-center">Rol Actual</th>
                        <th class="p-4 text-center">Estado</th>
                        <th class="p-4 text-right">Acciones de Gestión</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-800">
                    @forelse($users as $user)
                        <tr class="hover:bg-slate-900/40 transition-colors">
                            <!-- User info -->
                            <td class="p-4">
                                <div class="flex items-center space-x-3">
                                    <img src="{{ $user->avatar_url }}" alt="{{ $user->name }}" class="w-10 h-10 rounded-xl object-cover border border-slate-700 shrink-0">
                                    <div>
                                        <a href="{{ route('profile.show', $user->name) }}" target="_blank" class="font-bold text-white hover:text-cyan-400 transition-colors">
                                            {{ $user->name }}
                                        </a>
                                        <div class="text-[11px] text-slate-400">{{ $user->email }}</div>
                                        <span class="text-[10px] text-slate-500">Alta: {{ $user->created_at->format('d/m/Y') }}</span>
                                    </div>
                                </div>
                            </td>

                            <!-- Game IDs -->
                            <td class="p-4 text-[11px] space-y-0.5">
                                @if($user->riot_id)
                                    <div>Riot: <strong class="text-rose-300">{{ $user->riot_id }}</strong></div>
                                @endif
                                @if($user->steam_id)
                                    <div>Steam: <strong class="text-sky-300">{{ $user->steam_id }}</strong></div>
                                @endif
                                @if(!$user->riot_id && !$user->steam_id)
                                    <span class="text-slate-500 italic">Sin IDs</span>
                                @endif
                            </td>

                            <!-- Role Changer -->
                            <td class="p-4 text-center">
                                <form action="{{ route('admin.users.role', $user->id) }}" method="POST" class="inline-flex items-center space-x-1">
                                    @csrf
                                    @method('PUT')
                                    <select name="role" onchange="this.form.submit()" class="px-2.5 py-1 rounded-lg text-xs font-bold uppercase {{ $user->role === 'admin' ? 'bg-red-950 text-red-300 border border-red-800' : ($user->role === 'moderator' ? 'bg-purple-950 text-purple-300 border border-purple-800' : 'bg-slate-900 text-slate-300 border border-slate-700') }}">
                                        <option value="user" {{ $user->role === 'user' ? 'selected' : '' }}>USER</option>
                                        <option value="moderator" {{ $user->role === 'moderator' ? 'selected' : '' }}>MOD</option>
                                        <option value="admin" {{ $user->role === 'admin' ? 'selected' : '' }}>ADMIN</option>
                                    </select>
                                </form>
                            </td>

                            <!-- Status -->
                            <td class="p-4 text-center">
                                @if($user->is_banned)
                                    <span class="px-2.5 py-1 rounded-full text-[10px] font-bold uppercase bg-rose-950 text-rose-400 border border-rose-800" title="{{ $user->ban_reason }}">
                                        Baneado
                                    </span>
                                @else
                                    <span class="px-2.5 py-1 rounded-full text-[10px] font-bold uppercase bg-emerald-950 text-emerald-400 border border-emerald-800">
                                        Activo
                                    </span>
                                @endif
                            </td>

                            <!-- Actions -->
                            <td class="p-4 text-right space-x-2">
                                <!-- Ban / Unban Form -->
                                <form action="{{ route('admin.users.ban', $user->id) }}" method="POST" class="inline-block">
                                    @csrf
                                    @if($user->is_banned)
                                        <button type="submit" class="px-2.5 py-1 rounded-lg bg-emerald-950 hover:bg-emerald-900 text-emerald-300 border border-emerald-800 text-xs font-semibold">
                                            Desbanear
                                        </button>
                                    @else
                                        <button type="button" onclick="promptBan({{ $user->id }}, '{{ $user->name }}')" class="px-2.5 py-1 rounded-lg bg-rose-950 hover:bg-rose-900 text-rose-300 border border-rose-800 text-xs font-semibold">
                                            Suspender
                                        </button>
                                    @endif
                                </form>

                                <!-- Delete Form -->
                                @if($user->id !== Auth::id())
                                    <form action="{{ route('admin.users.delete', $user->id) }}" method="POST" class="inline-block" onsubmit="return confirm('¿Eliminar usuario {{ $user->name }} definitivamente?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="p-1.5 rounded-lg text-slate-500 hover:text-rose-400 hover:bg-slate-800 transition-colors" title="Eliminar usuario">
                                            🗑️
                                        </button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="py-12 text-center text-slate-500">No se encontraron usuarios coincidentes.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div>
        {{ $users->links() }}
    </div>
</div>

<!-- Ban Reason Modal -->
<div id="banModal" class="hidden fixed inset-0 z-50 bg-black/80 flex items-center justify-center p-4">
    <div class="bg-[#111827] border border-slate-800 rounded-2xl max-w-md w-full p-6 space-y-4 shadow-2xl">
        <h3 class="font-gaming text-sm font-bold text-rose-400" id="banModalTitle">Suspender Usuario</h3>

        <form id="banModalForm" method="POST" class="space-y-4">
            @csrf
            <div>
                <label for="ban_reason" class="block text-xs font-semibold text-slate-300 mb-1">Motivo de la suspensión *</label>
                <textarea id="ban_reason" name="ban_reason" rows="3" required placeholder="Explica la causa del baneo (toxicidad, trampas, incumplimiento)..."
                          class="w-full px-3 py-2 rounded-xl bg-slate-900 border border-slate-700 text-xs text-white"></textarea>
            </div>

            <div class="flex justify-end space-x-2">
                <button type="button" onclick="closeBanModal()" class="px-4 py-2 rounded-xl text-xs font-semibold text-slate-400 bg-slate-800">
                    Cancelar
                </button>
                <button type="submit" class="px-4 py-2 rounded-xl text-xs font-bold text-white bg-rose-600 hover:bg-rose-500">
                    Confirmar Suspensión
                </button>
            </div>
        </form>
    </div>
</div>

<script>
function promptBan(userId, userName) {
    document.getElementById('banModalTitle').innerText = 'Suspender Cuenta de ' + userName;
    document.getElementById('banModalForm').action = '/admin/usuarios/' + userId + '/ban';
    document.getElementById('banModal').classList.remove('hidden');
}

function closeBanModal() {
    document.getElementById('banModal').classList.add('hidden');
}
</script>
@endsection

