@extends('layouts.app')

@section('title', $product->name . ' - Tienda Oficial')

@section('content')
<div class="py-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="flex items-center space-x-2 text-xs text-slate-400 mb-6">
        <a href="{{ route('shop.index') }}" class="text-cyan-400 hover:underline">← Catálogo de Tienda</a>
        <span>•</span>
        <span class="text-white font-semibold truncate">{{ $product->name }}</span>
    </div>

    <!-- Product Card Hero -->
    <div class="bg-[#111827] border border-slate-800 rounded-2xl overflow-hidden shadow-2xl p-6 sm:p-10 mb-12">
        <div class="grid grid-cols-1 md:grid-cols-12 gap-8 items-center">
            <!-- Left: Product Image -->
            <div class="md:col-span-6 rounded-2xl overflow-hidden border border-slate-800 bg-slate-900">
                <img src="{{ $product->image }}" alt="{{ $product->name }}" class="w-full h-80 sm:h-96 object-cover">
            </div>

            <!-- Right: Product Info & Form -->
            <div class="md:col-span-6 space-y-6">
                <div>
                    <span class="px-2.5 py-1 rounded-lg text-xs font-bold uppercase tracking-wider bg-slate-900 border border-slate-800 text-cyan-400">
                        {{ ucfirst($product->category) }}
                    </span>
                    <h1 class="font-gaming text-2xl sm:text-3xl font-bold text-white mt-3">
                        {{ $product->name }}
                    </h1>
                    <div class="font-gaming text-3xl font-extrabold text-cyan-400 mt-2">
                        {{ $product->formatted_price }}
                    </div>
                </div>

                <div class="border-t border-b border-slate-800 py-4 text-xs sm:text-sm text-slate-300 leading-relaxed whitespace-pre-line">
                    {{ $product->description }}
                </div>

                <!-- Stock status -->
                <div class="flex items-center space-x-2 text-xs">
                    <span class="w-2.5 h-2.5 rounded-full {{ $product->stock > 0 ? 'bg-emerald-400' : 'bg-rose-500' }}"></span>
                    <span class="font-medium text-slate-300">
                        {{ $product->stock > 0 ? 'En Stock (' . $product->stock . ' disponibles)' : 'Agotado temporalmente' }}
                    </span>
                </div>

                <!-- Add to cart Form -->
                @if($product->stock > 0)
                    <form action="{{ route('shop.cart.add', $product) }}" method="POST" class="space-y-4">
                        @csrf
                        <div class="flex items-center space-x-4">
                            <label for="quantity" class="text-xs font-bold uppercase text-slate-400">Cantidad:</label>
                            <input type="number" id="quantity" name="quantity" min="1" max="{{ $product->stock }}" value="1"
                                   class="w-20 px-3 py-2 rounded-xl bg-slate-900 border border-slate-700 text-center font-bold text-white text-sm focus:outline-none focus:border-cyan-500">
                        </div>

                        <button type="submit" class="w-full sm:w-auto px-8 py-3.5 rounded-xl font-gaming text-xs font-bold tracking-wider uppercase text-black bg-gradient-to-r from-cyan-400 to-indigo-400 hover:from-cyan-300 shadow-xl shadow-cyan-500/25 transition-all">
                            AÑADIR A LA CESTA DE COMPRA
                        </button>
                    </form>
                @else
                    <button disabled class="w-full sm:w-auto px-8 py-3.5 rounded-xl font-gaming text-xs font-bold text-slate-500 bg-slate-800 border border-slate-700 cursor-not-allowed">
                        PRODUCTO AGOTADO
                    </button>
                @endif
            </div>
        </div>
    </div>

    <!-- Related Products -->
    @if($related->isNotEmpty())
        <div class="space-y-6">
            <h2 class="font-gaming text-xl font-bold text-white">TAMBIÉN TE PUEDE INTERESAR</h2>
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-6">
                @foreach($related as $rel)
                    <div class="bg-[#111827] border border-slate-800 rounded-2xl overflow-hidden p-4 flex flex-col justify-between hover:border-slate-700 transition-all">
                        <img src="{{ $rel->image }}" alt="{{ $rel->name }}" class="w-full h-44 object-cover rounded-xl mb-3">
                        <div class="space-y-1">
                            <h4 class="font-bold text-sm text-white line-clamp-1">{{ $rel->name }}</h4>
                            <div class="font-gaming text-sm font-bold text-cyan-400">{{ $rel->formatted_price }}</div>
                        </div>
                        <a href="{{ route('shop.show', $rel->slug) }}" class="mt-4 block w-full py-2 rounded-xl bg-slate-900 hover:bg-slate-800 border border-slate-700 text-center text-xs font-bold text-slate-300 hover:text-white transition-all">
                            Ver Producto
                        </a>
                    </div>
                @endforeach
            </div>
        </div>
    @endif
</div>
@endsection

