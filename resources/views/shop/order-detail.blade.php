@extends('layouts.app')

@section('title', 'Recibo de Pedido ' . $order->order_number)

@section('content')
<div class="py-10 max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="flex items-center justify-between mb-6">
        <a href="{{ route('orders.index') }}" class="text-xs text-cyan-400 hover:underline">
            ← Volver a mis pedidos
        </a>
        <button onclick="window.print()" class="px-3.5 py-1.5 rounded-xl bg-slate-800 hover:bg-slate-700 text-slate-200 text-xs font-semibold flex items-center space-x-1.5 transition-all">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
            <span>Imprimir / Guardar Factura</span>
        </button>
    </div>

    <!-- Invoice Card -->
    <div class="bg-[#111827] border border-slate-800 rounded-2xl p-8 sm:p-10 shadow-2xl space-y-8" id="invoice">
        <!-- Top Invoice Header -->
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-6 border-b border-slate-800">
            <div class="space-y-1">
                <div class="flex items-center space-x-2">
                    <span class="font-gaming text-xl font-bold tracking-wider text-cyan-400">E-SPORTS</span>
                    <span class="font-gaming text-xl font-bold text-white">HUB</span>
                </div>
                <div class="text-xs text-slate-400">Plataforma Oficial de Competición & Merchandising</div>
            </div>

            <div class="sm:text-right space-y-1">
                <div class="font-gaming text-lg font-bold text-white">PEDIDO #{{ $order->order_number }}</div>
                <div class="text-xs text-slate-400">Fecha: {{ $order->created_at->format('d/m/Y H:i') }}</div>
                <span class="inline-block px-2.5 py-0.5 rounded text-[10px] font-bold uppercase bg-emerald-950 text-emerald-400 border border-emerald-800">
                    {{ $order->payment_status === 'paid' ? 'PAGADO (Completado)' : 'Pendiente' }}
                </span>
            </div>
        </div>

        <!-- Info Columns -->
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-8 text-xs">
            <!-- Customer & Shipping -->
            <div class="space-y-2 p-4 rounded-xl bg-slate-900/60 border border-slate-800">
                <span class="font-bold uppercase tracking-wider text-cyan-400 block mb-1">Destinatario & Envío:</span>
                <div class="font-bold text-white text-sm">{{ $order->shipping_name }}</div>
                <div class="text-slate-300">{{ $order->shipping_address }}</div>
                <div class="text-slate-300">{{ $order->shipping_postal_code }} - {{ $order->shipping_city }} ({{ $order->shipping_country }})</div>
                <div class="text-slate-400">Email: {{ $order->shipping_email }}</div>
            </div>

            <!-- Payment Breakdown -->
            <div class="space-y-2 p-4 rounded-xl bg-slate-900/60 border border-slate-800">
                <span class="font-bold uppercase tracking-wider text-cyan-400 block mb-1">Detalles de la Transacción:</span>
                <div class="text-slate-300">Método: <strong class="text-white uppercase">{{ $order->payment_method }}</strong></div>
                <div class="text-slate-300">ID de Transacción: <span class="font-mono text-cyan-300">{{ $order->transaction_id }}</span></div>
                <div class="text-slate-300">Estado logístico: <strong class="text-amber-400 uppercase">{{ $order->order_status }}</strong></div>
                @if($order->customer_notes)
                    <div class="text-slate-400 italic">Notas: "{{ $order->customer_notes }}"</div>
                @endif
            </div>
        </div>

        <!-- Products Table -->
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-slate-900 text-slate-400 uppercase font-bold border-b border-slate-800">
                    <tr>
                        <th class="p-3">Descripción del Producto</th>
                        <th class="p-3 text-center">Cantidad</th>
                        <th class="p-3 text-right">Precio Unitario</th>
                        <th class="p-3 text-right">Importe Total</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-800">
                    @foreach($order->items as $item)
                        <tr>
                            <td class="p-3 font-semibold text-white">{{ $item->product_name }}</td>
                            <td class="p-3 text-center text-slate-300">{{ $item->quantity }}</td>
                            <td class="p-3 text-right text-slate-300">{{ number_format($item->price, 2, ',', '.') }} €</td>
                            <td class="p-3 text-right font-gaming font-bold text-slate-200">{{ number_format($item->price * $item->quantity, 2, ',', '.') }} €</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <!-- Totals Breakdown -->
        <div class="flex justify-end pt-4 border-t border-slate-800">
            <div class="w-64 space-y-2 text-xs">
                <div class="flex items-center justify-between text-slate-400">
                    <span>Subtotal:</span>
                    <span class="font-semibold text-white">{{ number_format($order->subtotal, 2, ',', '.') }} €</span>
                </div>
                <div class="flex items-center justify-between text-slate-400">
                    <span>Envío:</span>
                    <span class="font-semibold text-white">{{ number_format($order->shipping, 2, ',', '.') }} €</span>
                </div>
                <div class="flex items-center justify-between text-sm pt-2 border-t border-slate-800">
                    <span class="font-bold text-white">TOTAL:</span>
                    <span class="font-gaming text-xl font-extrabold text-cyan-400">{{ $order->formatted_total }}</span>
                </div>
            </div>
        </div>

        <!-- Legal Disclaimer Note -->
        <div class="text-[11px] text-slate-500 pt-6 border-t border-slate-800/80 text-center">
            Factura simplificada emitida por E-Sports Hub S.L. De conformidad con la normativa de protección de datos (RGPD), tus datos han sido tratados exclusivamente para la gestión y entrega de tu pedido.
        </div>
    </div>
</div>
@endsection

