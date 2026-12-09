@extends('layouts.admin')

@section('page_title', 'Dashboard de Administración')

@section('content')
<div class="space-y-8">
    <!-- Welcome Banner -->
    <div class="p-6 rounded-2xl bg-gradient-to-r from-amber-950/60 via-slate-900 to-indigo-950/60 border border-amber-500/30 flex flex-col sm:flex-row items-center justify-between gap-4">
        <div class="space-y-1 text-center sm:text-left">
            <h2 class="font-gaming text-xl font-bold text-white">¡Bienvenido al Panel de Control, {{ Auth::user()->name }}!</h2>
            <p class="text-xs text-slate-300">Gestiona torneos, valida resultados, modera la comunidad y supervisa la tienda sin necesidad de terminal.</p>
        </div>
        <div class="flex items-center space-x-2 shrink-0">
            <a href="{{ route('admin.tournaments.create') }}" class="px-4 py-2 rounded-xl text-xs font-gaming font-bold text-black bg-amber-400 hover:bg-amber-300 shadow-md transition-all">
                + Crear Torneo
            </a>
            <a href="{{ route('admin.products.create') }}" class="px-4 py-2 rounded-xl text-xs font-gaming font-bold text-white bg-slate-800 hover:bg-slate-700 border border-slate-700 transition-all">
                + Producto
            </a>
        </div>
    </div>

    <!-- Metrics Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
        <!-- Metric 1: Users -->
        <div class="bg-[#111827] border border-slate-800 p-5 rounded-2xl shadow-lg space-y-2">
            <div class="flex items-center justify-between text-slate-400 text-xs">
                <span class="font-bold uppercase tracking-wider">Total Usuarios</span>
                <span class="p-2 rounded-xl bg-slate-800 text-cyan-400">👥</span>
            </div>
            <div class="font-gaming text-3xl font-extrabold text-white">{{ $metrics['total_users'] }}</div>
            <div class="text-[11px] text-cyan-400"><a href="{{ route('admin.users') }}" class="hover:underline">Gestionar usuarios →</a></div>
        </div>

        <!-- Metric 2: Active Tournaments -->
        <div class="bg-[#111827] border border-slate-800 p-5 rounded-2xl shadow-lg space-y-2">
            <div class="flex items-center justify-between text-slate-400 text-xs">
                <span class="font-bold uppercase tracking-wider">Torneos Activos</span>
                <span class="p-2 rounded-xl bg-slate-800 text-amber-400">🏆</span>
            </div>
            <div class="font-gaming text-3xl font-extrabold text-white">{{ $metrics['active_tournaments'] }}</div>
            <div class="text-[11px] text-amber-400"><a href="{{ route('admin.tournaments') }}" class="hover:underline">Ver competiciones →</a></div>
        </div>

        <!-- Metric 3: Shop Revenue -->
        <div class="bg-[#111827] border border-slate-800 p-5 rounded-2xl shadow-lg space-y-2">
            <div class="flex items-center justify-between text-slate-400 text-xs">
                <span class="font-bold uppercase tracking-wider">Ingresos Tienda</span>
                <span class="p-2 rounded-xl bg-slate-800 text-emerald-400">💳</span>
            </div>
            <div class="font-gaming text-3xl font-extrabold text-emerald-400">{{ number_format($metrics['total_revenue'], 2, ',', '.') }} €</div>
            <div class="text-[11px] text-slate-400">Total en {{ $metrics['total_orders'] }} pedidos</div>
        </div>

        <!-- Metric 4: Pending Reports -->
        <div class="bg-[#111827] border border-slate-800 p-5 rounded-2xl shadow-lg space-y-2">
            <div class="flex items-center justify-between text-slate-400 text-xs">
                <span class="font-bold uppercase tracking-wider">Reportes Pendientes</span>
                <span class="p-2 rounded-xl bg-slate-800 text-rose-400">🚨</span>
            </div>
            <div class="font-gaming text-3xl font-extrabold {{ $metrics['pending_reports'] > 0 ? 'text-rose-400 animate-pulse' : 'text-slate-300' }}">
                {{ $metrics['pending_reports'] }}
            </div>
            <div class="text-[11px] text-rose-400"><a href="{{ route('admin.reports') }}" class="hover:underline">Revisar cola de moderación →</a></div>
        </div>
    </div>

    <!-- Split Grid: Recent Orders & Pending Reports -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
        <!-- Recent Orders -->
        <div class="lg:col-span-6 bg-[#111827] border border-slate-800 rounded-2xl p-6 shadow-xl space-y-4">
            <div class="flex items-center justify-between">
                <h3 class="font-gaming text-sm font-bold text-white tracking-wide">ÚLTIMOS PEDIDOS DE LA TIENDA</h3>
                <a href="{{ route('admin.orders') }}" class="text-xs text-amber-400 hover:underline">Ver todos →</a>
            </div>

            <div class="divide-y divide-slate-800">
                @forelse($recentOrders as $order)
                    <div class="py-3 flex items-center justify-between text-xs">
                        <div>
                            <div class="font-bold text-white">{{ $order->order_number }}</div>
                            <div class="text-[11px] text-slate-400">{{ $order->shipping_name }} • {{ $order->created_at->format('d/m H:i') }}</div>
                        </div>
                        <div class="text-right">
                            <div class="font-gaming font-bold text-cyan-400">{{ $order->formatted_total }}</div>
                            <span class="inline-block px-2 py-0.2 rounded text-[10px] font-bold uppercase {{ $order->order_status === 'delivered' ? 'bg-cyan-950 text-cyan-300' : 'bg-slate-800 text-slate-300' }}">
                                {{ $order->order_status }}
                            </span>
                        </div>
                    </div>
                @empty
                    <p class="text-xs text-slate-500 py-4 text-center">No hay pedidos recientes.</p>
                @endforelse
            </div>
        </div>

        <!-- Pending Moderation Reports -->
        <div class="lg:col-span-6 bg-[#111827] border border-slate-800 rounded-2xl p-6 shadow-xl space-y-4">
            <div class="flex items-center justify-between">
                <h3 class="font-gaming text-sm font-bold text-white tracking-wide">COLA DE REPORTES & MODERACIÓN</h3>
                <a href="{{ route('admin.reports') }}" class="text-xs text-rose-400 hover:underline">Ver centro de reportes →</a>
            </div>

            <div class="divide-y divide-slate-800">
                @forelse($pendingReports as $rep)
                    <div class="py-3 flex items-center justify-between text-xs">
                        <div class="space-y-0.5">
                            <span class="px-2 py-0.2 rounded text-[9px] font-bold uppercase bg-rose-950 text-rose-400 border border-rose-800">
                                {{ $rep->reportable_type }}
                            </span>
                            <div class="font-bold text-slate-200 truncate max-w-xs">{{ $rep->reason }}</div>
                            <div class="text-[10px] text-slate-400">Por: {{ $rep->reporter->name }}</div>
                        </div>
                        <a href="{{ route('admin.reports') }}" class="px-3 py-1 rounded-lg bg-slate-800 hover:bg-slate-700 text-slate-200 text-xs font-semibold">
                            Revisar
                        </a>
                    </div>
                @empty
                    <div class="py-8 text-center text-xs text-emerald-400 flex flex-col items-center justify-center space-y-1">
                        <span>✓ No hay reportes pendientes de moderación</span>
                        <span class="text-slate-500 text-[11px]">La comunidad está limpia y en orden</span>
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection

