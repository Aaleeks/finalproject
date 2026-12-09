@extends('layouts.app')

@section('title', 'Cesta de la Compra')

@section('content')
<div class="py-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="flex items-center space-x-2 text-xs text-slate-400 mb-6">
        <a href="{{ route('shop.index') }}" class="text-cyan-400 hover:underline">← Volver a la Tienda</a>
        <span>•</span>
        <span class="text-white font-semibold">Cesta de Compra</span>
    </div>

    <h1 class="font-gaming text-3xl font-extrabold text-white tracking-wide mb-8">TU CESTA DE COMPRA</h1>

    @if(empty($cart))
        <div class="py-20 text-center bg-[#111827] border border-slate-800 rounded-2xl shadow-xl space-y-4">
            <svg class="w-16 h-16 text-slate-600 mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/></svg>
            <h3 class="font-gaming text-lg font-bold text-slate-300">Tu cesta está vacía</h3>
            <p class="text-xs text-slate-400 max-w-sm mx-auto">No tienes productos añadidos en tu pedido actual. Explora la tienda para conseguir ropa de equipo y periféricos.</p>
            <div class="pt-2">
                <a href="{{ route('shop.index') }}" class="px-6 py-3 rounded-xl font-gaming text-xs font-bold text-black bg-cyan-400 hover:bg-cyan-300 shadow-lg shadow-cyan-500/20 transition-all inline-block">
                    IR A LA TIENDA
                </a>
            </div>
        </div>
    @else
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
            <!-- Items Table -->
            <div class="lg:col-span-8 bg-[#111827] border border-slate-800 rounded-2xl overflow-hidden shadow-xl">
                <div class="p-4 bg-slate-900/80 border-b border-slate-800 hidden sm:grid grid-cols-12 gap-4 text-xs font-bold text-slate-400 uppercase">
                    <div class="col-span-6">Producto</div>
                    <div class="col-span-2 text-center">Precio</div>
                    <div class="col-span-2 text-center">Cantidad</div>
                    <div class="col-span-2 text-right">Subtotal</div>
                </div>

                <div class="divide-y divide-slate-800">
                    @foreach($cart as $item)
                        <div class="p-4 sm:p-5 flex flex-col sm:grid sm:grid-cols-12 gap-4 items-center">
                            <!-- Product Details -->
                            <div class="sm:col-span-6 flex items-center space-x-3 w-full sm:w-auto">
                                <img src="{{ $item['image'] }}" alt="{{ $item['name'] }}" class="w-16 h-16 rounded-xl object-cover border border-slate-800 shrink-0">
                                <div>
                                    <h4 class="font-bold text-sm text-white line-clamp-1">{{ $item['name'] }}</h4>
                                    <span class="text-[11px] text-cyan-400 uppercase font-semibold">{{ ucfirst($item['category']) }}</span>

                                    <form action="{{ route('shop.cart.remove', $item['id']) }}" method="POST" class="mt-1">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-[11px] text-rose-400 hover:underline">Eliminar</button>
                                    </form>
                                </div>
                            </div>

                            <!-- Unit Price -->
                            <div class="sm:col-span-2 text-center text-xs font-semibold text-slate-300">
                                {{ number_format($item['price'], 2, ',', '.') }} €
                            </div>

                            <!-- Quantity Selector Form -->
                            <div class="sm:col-span-2 flex items-center justify-center">
                                <form action="{{ route('shop.cart.update', $item['id']) }}" method="POST" class="flex items-center space-x-1">
                                    @csrf
                                    @method('PUT')
                                    <input type="number" name="quantity" min="1" max="50" value="{{ $item['quantity'] }}"
                                           class="w-14 px-2 py-1 rounded-lg bg-slate-900 border border-slate-700 text-center text-xs text-white">
                                    <button type="submit" class="p-1 rounded bg-slate-800 hover:bg-slate-700 text-slate-300 text-xs" title="Actualizar">✓</button>
                                </form>
                            </div>

                            <!-- Item Total -->
                            <div class="sm:col-span-2 text-right font-gaming text-sm font-bold text-cyan-400">
                                {{ number_format($item['price'] * $item['quantity'], 2, ',', '.') }} €
                            </div>
                        </div>
                    @endforeach
                </div>

                <!-- Footer Clear Cart -->
                <div class="p-4 bg-slate-900/60 border-t border-slate-800 flex items-center justify-between">
                    <form action="{{ route('shop.cart.clear') }}" method="POST">
                        @csrf
                        <button type="submit" class="text-xs text-slate-400 hover:text-rose-400 transition-colors">
                            Vaciar Cesta Completa
                        </button>
                    </form>

                    <a href="{{ route('shop.index') }}" class="text-xs text-cyan-400 hover:underline">
                        + Continuar comprando
                    </a>
                </div>
            </div>

            <!-- Order Summary -->
            <div class="lg:col-span-4 bg-[#111827] border border-slate-800 rounded-2xl p-6 shadow-xl space-y-6 h-fit">
                <h3 class="font-gaming text-base font-bold text-white tracking-wide">RESUMEN DEL PEDIDO</h3>

                <div class="space-y-3 text-xs">
                    <div class="flex items-center justify-between text-slate-300">
                        <span>Subtotal de productos:</span>
                        <span class="font-bold text-white">{{ number_format($subtotal, 2, ',', '.') }} €</span>
                    </div>

                    <div class="flex items-center justify-between text-slate-300">
                        <span>Gastos de envío:</span>
                        @if($shipping === 0.0)
                            <span class="font-bold text-emerald-400 uppercase">Gratis (>60€)</span>
                        @else
                            <span class="font-bold text-white">{{ number_format($shipping, 2, ',', '.') }} €</span>
                        @endif
                    </div>

                    <div class="pt-3 border-t border-slate-800 flex items-center justify-between text-sm">
                        <span class="font-bold text-white">Total a pagar:</span>
                        <span class="font-gaming text-xl font-extrabold text-cyan-400">{{ number_format($total, 2, ',', '.') }} €</span>
                    </div>
                </div>

                <div class="space-y-2">
                    <a href="{{ route('shop.checkout') }}" class="block w-full py-3.5 px-4 rounded-xl text-center font-gaming text-xs font-bold tracking-wider uppercase text-black bg-gradient-to-r from-cyan-400 to-indigo-400 hover:from-cyan-300 shadow-lg shadow-cyan-500/25 transition-all">
                        TRAMITAR PEDIDO →
                    </a>
                    <p class="text-[10px] text-slate-500 text-center">Pagos 100% seguros y cifrados vía Stripe / PayPal</p>
                </div>
            </div>
        </div>
    @endif
</div>
@endsection

