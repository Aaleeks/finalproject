@extends('layouts.app')

@section('title', 'Mis Pedidos')

@section('content')
<div class="py-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="mb-8">
        <h1 class="font-gaming text-3xl font-extrabold text-white tracking-wide">HISTORIAL DE PEDIDOS</h1>
        <p class="text-xs sm:text-sm text-slate-400 mt-1">Consulta tus compras, facturas y estado de envíos de la tienda oficial</p>
    </div>

    <div class="bg-[#111827] border border-slate-800 rounded-2xl overflow-hidden shadow-xl">
        <div class="p-4 bg-slate-900/80 border-b border-slate-800 hidden sm:grid grid-cols-12 gap-4 text-xs font-bold text-slate-400 uppercase">
            <div class="col-span-3">Nº Pedido / Fecha</div>
            <div class="col-span-3">Productos</div>
            <div class="col-span-2 text-center">Estado Pago</div>
            <div class="col-span-2 text-center">Estado Envío</div>
            <div class="col-span-2 text-right">Total / Detalle</div>
        </div>

        <div class="divide-y divide-slate-800">
            @forelse($orders as $order)
                <div class="p-4 sm:p-5 flex flex-col sm:grid sm:grid-cols-12 gap-3 sm:gap-4 items-center">
                    <div class="sm:col-span-3 space-y-1">
                        <span class="font-gaming text-sm font-bold text-white">{{ $order->order_number }}</span>
                        <div class="text-[11px] text-slate-400">{{ $order->created_at->format('d/m/Y H:i') }}</div>
                    </div>

                    <div class="sm:col-span-3 text-xs text-slate-300">
                        {{ $order->items->count() }} artículo(s)
                        <div class="text-[11px] text-slate-500 truncate">{{ $order->items->pluck('product_name')->implode(', ') }}</div>
                    </div>

                    <div class="sm:col-span-2 text-center">
                        <span class="px-2.5 py-1 rounded-full text-[10px] font-bold uppercase {{ $order->payment_status === 'paid' ? 'bg-emerald-950 text-emerald-400 border border-emerald-800' : 'bg-amber-950 text-amber-400 border border-amber-800' }}">
                            {{ $order->payment_status === 'paid' ? 'Pagado' : 'Pendiente' }}
                        </span>
                    </div>

                    <div class="sm:col-span-2 text-center">
                        <span class="px-2.5 py-1 rounded-full text-[10px] font-bold uppercase {{ $order->order_status === 'delivered' ? 'bg-cyan-950 text-cyan-300 border border-cyan-800' : ($order->order_status === 'shipped' ? 'bg-indigo-950 text-indigo-300 border border-indigo-800' : 'bg-slate-800 text-slate-300') }}">
                            {{ ucfirst($order->order_status) }}
                        </span>
                    </div>

                    <div class="sm:col-span-2 text-right space-y-1">
                        <div class="font-gaming text-sm font-bold text-cyan-400">{{ $order->formatted_total }}</div>
                        <a href="{{ route('orders.show', $order->order_number) }}" class="inline-block text-xs text-cyan-400 hover:underline">
                            Ver Recibo →
                        </a>
                    </div>
                </div>
            @empty
                <div class="py-16 text-center text-slate-500 text-xs">
                    Aún no has realizado pedidos en la tienda.
                </div>
            @endforelse
        </div>
    </div>

    <div class="mt-8">
        {{ $orders->links() }}
    </div>
</div>
@endsection

