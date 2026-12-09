@extends('layouts.admin')

@section('page_title', 'Gestión de Pedidos de la Tienda')

@section('content')
<div class="space-y-6">
    <div class="flex items-center justify-between">
        <div>
            <h2 class="font-gaming text-lg font-bold text-white">PEDIDOS DE CLIENTES</h2>
            <p class="text-xs text-slate-400">Control de envíos de merchandising oficial, facturación y estados de cobro</p>
        </div>
    </div>

    <!-- Filter -->
    <div class="bg-[#111827] border border-slate-800 p-4 rounded-2xl shadow-lg">
        <form method="GET" action="{{ route('admin.orders') }}" class="grid grid-cols-1 sm:grid-cols-12 gap-4">
            <div class="sm:col-span-5">
                <select name="status" class="w-full px-3.5 py-2 rounded-xl bg-slate-900 border border-slate-700 text-xs text-white">
                    <option value="">Todos los Estados de Envío</option>
                    <option value="processing" {{ request('status') === 'processing' ? 'selected' : '' }}>En Preparación (Processing)</option>
                    <option value="shipped" {{ request('status') === 'shipped' ? 'selected' : '' }}>Enviado (Shipped)</option>
                    <option value="delivered" {{ request('status') === 'delivered' ? 'selected' : '' }}>Entregado (Delivered)</option>
                    <option value="cancelled" {{ request('status') === 'cancelled' ? 'selected' : '' }}>Cancelado</option>
                </select>
            </div>

            <div class="sm:col-span-5">
                <select name="payment_status" class="w-full px-3.5 py-2 rounded-xl bg-slate-900 border border-slate-700 text-xs text-white">
                    <option value="">Todos los Estados de Pago</option>
                    <option value="paid" {{ request('payment_status') === 'paid' ? 'selected' : '' }}>Pagado</option>
                    <option value="pending" {{ request('payment_status') === 'pending' ? 'selected' : '' }}>Pendiente</option>
                    <option value="refunded" {{ request('payment_status') === 'refunded' ? 'selected' : '' }}>Reembolsado</option>
                </select>
            </div>

            <div class="sm:col-span-2">
                <button type="submit" class="w-full py-2 px-4 rounded-xl font-gaming text-xs font-bold text-black bg-amber-400 hover:bg-amber-300">
                    FILTRAR
                </button>
            </div>
        </form>
    </div>

    <!-- Table -->
    <div class="bg-[#111827] border border-slate-800 rounded-2xl overflow-hidden shadow-xl">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-slate-900/90 text-slate-400 font-bold uppercase border-b border-slate-800">
                    <tr>
                        <th class="p-4">Pedido / Cliente</th>
                        <th class="p-4">Artículos</th>
                        <th class="p-4">Total / Método</th>
                        <th class="p-4">Actualizar Estados</th>
                        <th class="p-4 text-right">Factura</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-800">
                    @forelse($orders as $order)
                        <tr class="hover:bg-slate-900/40 transition-colors">
                            <td class="p-4 space-y-1">
                                <span class="font-gaming font-bold text-white text-sm">{{ $order->order_number }}</span>
                                <div class="text-[11px] text-slate-300 font-semibold">{{ $order->shipping_name }}</div>
                                <div class="text-[10px] text-slate-400">{{ $order->shipping_city }} • {{ $order->created_at->format('d/m/Y H:i') }}</div>
                            </td>

                            <td class="p-4 text-xs text-slate-300">
                                {{ $order->items->count() }} producto(s):
                                <ul class="text-[11px] text-slate-400 list-disc pl-4 mt-1">
                                    @foreach($order->items as $it)
                                        <li>{{ $it->quantity }}x {{ $it->product_name }}</li>
                                    @endforeach
                                </ul>
                            </td>

                            <td class="p-4 space-y-1">
                                <div class="font-gaming font-bold text-cyan-400 text-sm">{{ $order->formatted_total }}</div>
                                <span class="inline-block px-2 py-0.2 rounded text-[10px] font-bold uppercase bg-slate-800 text-slate-300">
                                    {{ $order->payment_method }}
                                </span>
                            </td>

                            <td class="p-4">
                                <form action="{{ route('admin.orders.status', $order->id) }}" method="POST" class="flex items-center space-x-2">
                                    @csrf
                                    @method('PUT')
                                    <select name="order_status" class="px-2 py-1 rounded bg-slate-900 border border-slate-700 text-xs text-slate-200">
                                        <option value="processing" {{ $order->order_status === 'processing' ? 'selected' : '' }}>Preparación</option>
                                        <option value="shipped" {{ $order->order_status === 'shipped' ? 'selected' : '' }}>Enviado</option>
                                        <option value="delivered" {{ $order->order_status === 'delivered' ? 'selected' : '' }}>Entregado</option>
                                        <option value="cancelled" {{ $order->order_status === 'cancelled' ? 'selected' : '' }}>Cancelado</option>
                                    </select>

                                    <select name="payment_status" class="px-2 py-1 rounded bg-slate-900 border border-slate-700 text-xs text-slate-200">
                                        <option value="paid" {{ $order->payment_status === 'paid' ? 'selected' : '' }}>Pagado</option>
                                        <option value="pending" {{ $order->payment_status === 'pending' ? 'selected' : '' }}>Pendiente</option>
                                        <option value="refunded" {{ $order->payment_status === 'refunded' ? 'selected' : '' }}>Reembolsado</option>
                                    </select>

                                    <button type="submit" class="px-2.5 py-1 rounded bg-amber-400 text-black font-bold text-xs hover:bg-amber-300">
                                        Guardar
                                    </button>
                                </form>
                            </td>

                            <td class="p-4 text-right">
                                <a href="{{ route('orders.show', $order->order_number) }}" target="_blank" class="px-3 py-1.5 rounded-lg bg-slate-800 hover:bg-slate-700 text-cyan-400 text-xs font-semibold inline-block">
                                    Ver Recibo
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="py-12 text-center text-slate-500">No hay pedidos registrados.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div>
        {{ $orders->links() }}
    </div>
</div>
@endsection

