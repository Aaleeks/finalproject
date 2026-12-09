@extends('layouts.app')

@section('title', 'Finalizar Compra')

@section('content')
<div class="py-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="flex items-center space-x-2 text-xs text-slate-400 mb-6">
        <a href="{{ route('shop.cart') }}" class="text-cyan-400 hover:underline">← Volver a la Cesta</a>
        <span>•</span>
        <span class="text-white font-semibold">Checkout Seguro</span>
    </div>

    <h1 class="font-gaming text-3xl font-extrabold text-white tracking-wide mb-8">FINALIZAR COMPRA</h1>

    <form action="{{ route('shop.checkout.process') }}" method="POST">
        @csrf

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
            <!-- Left: Shipping & Payment Details -->
            <div class="lg:col-span-7 space-y-6">

                <!-- 1. Shipping Details -->
                <div class="bg-[#111827] border border-slate-800 rounded-2xl p-6 shadow-xl space-y-4">
                    <h3 class="font-gaming text-sm font-bold text-white tracking-wider flex items-center space-x-2">
                        <span class="w-6 h-6 rounded-full bg-cyan-500 text-black flex items-center justify-center text-xs font-bold">1</span>
                        <span>DATOS DE ENVÍO Y FACTURACIÓN</span>
                    </h3>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-semibold text-slate-300 uppercase mb-1">Nombre Completo *</label>
                            <input type="text" name="shipping_name" required value="{{ old('shipping_name', $user->name ?? '') }}"
                                   class="w-full px-3.5 py-2.5 rounded-xl bg-slate-900 border border-slate-700 text-white text-xs focus:outline-none focus:border-cyan-500">
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-slate-300 uppercase mb-1">Correo Electrónico *</label>
                            <input type="email" name="shipping_email" required value="{{ old('shipping_email', $user->email ?? '') }}"
                                   class="w-full px-3.5 py-2.5 rounded-xl bg-slate-900 border border-slate-700 text-white text-xs focus:outline-none focus:border-cyan-500">
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-300 uppercase mb-1">Dirección de Entrega *</label>
                        <input type="text" name="shipping_address" required value="{{ old('shipping_address', 'Calle Gran Vía 12, 4º B') }}"
                               class="w-full px-3.5 py-2.5 rounded-xl bg-slate-900 border border-slate-700 text-white text-xs focus:outline-none focus:border-cyan-500">
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                        <div>
                            <label class="block text-xs font-semibold text-slate-300 uppercase mb-1">Ciudad *</label>
                            <input type="text" name="shipping_city" required value="{{ old('shipping_city', 'Madrid') }}"
                                   class="w-full px-3.5 py-2.5 rounded-xl bg-slate-900 border border-slate-700 text-white text-xs focus:outline-none focus:border-cyan-500">
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-slate-300 uppercase mb-1">Código Postal *</label>
                            <input type="text" name="shipping_postal_code" required value="{{ old('shipping_postal_code', '28013') }}"
                                   class="w-full px-3.5 py-2.5 rounded-xl bg-slate-900 border border-slate-700 text-white text-xs focus:outline-none focus:border-cyan-500">
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-slate-300 uppercase mb-1">País *</label>
                            <input type="text" name="shipping_country" required value="{{ old('shipping_country', 'España') }}"
                                   class="w-full px-3.5 py-2.5 rounded-xl bg-slate-900 border border-slate-700 text-white text-xs focus:outline-none focus:border-cyan-500">
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-300 uppercase mb-1">Notas de Entrega (Opcional)</label>
                        <textarea name="customer_notes" rows="2" placeholder="Instrucciones para el repartidor..."
                                  class="w-full px-3.5 py-2 rounded-xl bg-slate-900 border border-slate-700 text-white text-xs focus:outline-none focus:border-cyan-500">{{ old('customer_notes') }}</textarea>
                    </div>
                </div>

                <!-- 2. Payment Method Selector -->
                <div class="bg-[#111827] border border-slate-800 rounded-2xl p-6 shadow-xl space-y-4">
                    <h3 class="font-gaming text-sm font-bold text-white tracking-wider flex items-center space-x-2">
                        <span class="w-6 h-6 rounded-full bg-cyan-500 text-black flex items-center justify-center text-xs font-bold">2</span>
                        <span>MÉTODO DE PAGO</span>
                    </h3>

                    <div class="space-y-3">
                        <!-- Option A: Stripe Card -->
                        <label class="p-4 rounded-xl bg-slate-900/80 border border-slate-700/80 flex items-center justify-between cursor-pointer hover:border-cyan-500/50 transition-all">
                            <div class="flex items-center space-x-3">
                                <input type="radio" name="payment_method" value="stripe" checked class="h-4 w-4 text-cyan-500 focus:ring-cyan-500 bg-slate-950 border-slate-700">
                                <div>
                                    <span class="font-bold text-sm text-white block">Tarjeta de Crédito / Débito (Stripe API)</span>
                                    <span class="text-[11px] text-slate-400">Visa, Mastercard, American Express</span>
                                </div>
                            </div>
                            <span class="font-gaming text-xs font-bold text-indigo-400">STRIPE</span>
                        </label>

                        <!-- Option B: PayPal -->
                        <label class="p-4 rounded-xl bg-slate-900/80 border border-slate-700/80 flex items-center justify-between cursor-pointer hover:border-cyan-500/50 transition-all">
                            <div class="flex items-center space-x-3">
                                <input type="radio" name="payment_method" value="paypal" class="h-4 w-4 text-cyan-500 focus:ring-cyan-500 bg-slate-950 border-slate-700">
                                <div>
                                    <span class="font-bold text-sm text-white block">PayPal Express Checkout</span>
                                    <span class="text-[11px] text-slate-400">Paga con tu saldo de PayPal o cuenta vinculada</span>
                                </div>
                            </div>
                            <span class="font-gaming text-xs font-bold text-sky-400">PAYPAL</span>
                        </label>

                        <!-- Option C: Demo Instant Processing Card -->
                        <label class="p-4 rounded-xl bg-cyan-950/30 border border-cyan-800/60 flex items-center justify-between cursor-pointer hover:border-cyan-500 transition-all">
                            <div class="flex items-center space-x-3">
                                <input type="radio" name="payment_method" value="test_card" class="h-4 w-4 text-cyan-500 focus:ring-cyan-500 bg-slate-950 border-slate-700">
                                <div>
                                    <span class="font-bold text-sm text-cyan-300 block">Tarjeta de Prueba Evaluador (Instantánea)</span>
                                    <span class="text-[11px] text-slate-400">Simulación oficial de pasarela sin cargos reales para pruebas</span>
                                </div>
                            </div>
                            <span class="px-2 py-0.5 rounded bg-cyan-900 text-cyan-200 text-[10px] font-bold">TEST MODE</span>
                        </label>
                    </div>

                    <!-- Simulated Card Inputs -->
                    <div class="p-4 rounded-xl bg-slate-950 border border-slate-800 space-y-3">
                        <div class="text-[11px] font-bold text-slate-400 uppercase">Datos de Tarjeta (Stripe Sandbox):</div>
                        <div>
                            <input type="text" readonly value="4242 •••• •••• 4242"
                                   class="w-full px-3 py-2 rounded-lg bg-slate-900 border border-slate-800 text-xs font-mono text-cyan-400">
                        </div>
                        <div class="grid grid-cols-2 gap-3">
                            <input type="text" readonly value="12/28" class="px-3 py-2 rounded-lg bg-slate-900 border border-slate-800 text-xs font-mono text-slate-300">
                            <input type="text" readonly value="CVC: 123" class="px-3 py-2 rounded-lg bg-slate-900 border border-slate-800 text-xs font-mono text-slate-300">
                        </div>
                    </div>
                </div>

            </div>

            <!-- Right: Order Summary -->
            <div class="lg:col-span-5 bg-[#111827] border border-slate-800 rounded-2xl p-6 shadow-xl space-y-6 h-fit">
                <h3 class="font-gaming text-base font-bold text-white tracking-wide">RESUMEN DEL PEDIDO</h3>

                <div class="divide-y divide-slate-800 max-h-64 overflow-y-auto pr-1">
                    @foreach($cart as $item)
                        <div class="py-3 flex items-center justify-between">
                            <div class="flex items-center space-x-3">
                                <img src="{{ $item['image'] }}" class="w-10 h-10 rounded-lg object-cover border border-slate-800">
                                <div>
                                    <h5 class="text-xs font-bold text-white line-clamp-1">{{ $item['name'] }}</h5>
                                    <span class="text-[10px] text-slate-400">Cant: {{ $item['quantity'] }}</span>
                                </div>
                            </div>
                            <span class="font-gaming text-xs font-bold text-slate-200">
                                {{ number_format($item['price'] * $item['quantity'], 2, ',', '.') }} €
                            </span>
                        </div>
                    @endforeach
                </div>

                <div class="space-y-2.5 text-xs pt-4 border-t border-slate-800">
                    <div class="flex items-center justify-between text-slate-300">
                        <span>Subtotal:</span>
                        <span class="font-bold text-white">{{ number_format($subtotal, 2, ',', '.') }} €</span>
                    </div>

                    <div class="flex items-center justify-between text-slate-300">
                        <span>Envío:</span>
                        <span class="font-bold {{ $shipping == 0 ? 'text-emerald-400' : 'text-white' }}">
                            {{ $shipping == 0 ? 'Gratuito' : number_format($shipping, 2, ',', '.') . ' €' }}
                        </span>
                    </div>

                    <div class="pt-3 border-t border-slate-800 flex items-center justify-between text-sm">
                        <span class="font-bold text-white">Importe Total:</span>
                        <span class="font-gaming text-2xl font-extrabold text-cyan-400">{{ number_format($total, 2, ',', '.') }} €</span>
                    </div>
                </div>

                <button type="submit" class="w-full py-4 px-4 rounded-xl font-gaming text-sm font-bold tracking-wider uppercase text-black bg-gradient-to-r from-emerald-400 via-teal-300 to-cyan-400 hover:from-emerald-300 shadow-xl shadow-emerald-500/25 transition-all">
                    PAGAR Y COMPLETAR PEDIDO ({{ number_format($total, 2, ',', '.') }} €)
                </button>
            </div>
        </div>
    </form>
</div>
@endsection

