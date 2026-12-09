@extends('layouts.app')

@section('title', 'Tienda Oficial de E-Sports')

@section('content')
<div class="py-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-8">
        <div>
            <h1 class="font-gaming text-3xl sm:text-4xl font-extrabold text-white tracking-wide">TIENDA OFICIAL ESPORTS</h1>
            <p class="text-xs sm:text-sm text-slate-400 mt-2">Merchandising oficial del club, periféricos de competición y pases VIP de temporada</p>
        </div>

        <a href="{{ route('shop.cart') }}" class="px-5 py-2.5 rounded-xl bg-slate-900 border border-slate-700/80 hover:border-cyan-500/40 text-slate-200 text-xs font-semibold flex items-center space-x-2 transition-all">
            <svg class="w-4 h-4 text-cyan-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/></svg>
            <span>Ver Mi Cesta</span>
            @php $cartCnt = array_sum(array_column(session('cart', []), 'quantity')); @endphp
            @if($cartCnt > 0)
                <span class="px-2 py-0.5 rounded-full bg-cyan-500 text-black font-bold text-[10px]">{{ $cartCnt }}</span>
            @endif
        </a>
    </div>

    <!-- Filter Bar -->
    <div class="bg-[#111827] border border-slate-800 rounded-2xl p-4 mb-8 shadow-lg">
        <form method="GET" action="{{ route('shop.index') }}" class="grid grid-cols-1 sm:grid-cols-12 gap-4">
            <div class="sm:col-span-6">
                <input type="text" name="search" value="{{ request('search') }}"
                       placeholder="Buscar por nombre de producto..."
                       class="w-full px-4 py-2.5 rounded-xl bg-slate-900 border border-slate-700 text-white placeholder-slate-500 text-xs focus:outline-none focus:border-cyan-500">
            </div>

            <div class="sm:col-span-4">
                <select name="category" class="w-full px-4 py-2.5 rounded-xl bg-slate-900 border border-slate-700 text-white text-xs focus:outline-none focus:border-cyan-500">
                    <option value="">Todas las Categorías</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat }}" {{ request('category') === $cat ? 'selected' : '' }}>{{ ucfirst($cat) }}</option>
                    @endforeach
                </select>
            </div>

            <div class="sm:col-span-2">
                <button type="submit" class="w-full py-2.5 px-4 rounded-xl font-gaming text-xs font-bold text-black bg-cyan-400 hover:bg-cyan-300 transition-all">
                    BUSCAR
                </button>
            </div>
        </form>
    </div>

    <!-- Products Grid -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse($products as $product)
            <div class="bg-[#111827] border border-slate-800 hover:border-cyan-500/40 rounded-2xl overflow-hidden shadow-xl flex flex-col justify-between transition-all duration-300 hover:-translate-y-1 group">
                <div>
                    <!-- Product Image -->
                    <div class="relative h-56 overflow-hidden bg-slate-900">
                        <img src="{{ $product->image }}" alt="{{ $product->name }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                        <span class="absolute top-3 left-3 px-2.5 py-1 rounded-lg text-[11px] font-bold uppercase tracking-wider bg-black/80 backdrop-blur-md text-cyan-400 border border-cyan-500/30">
                            {{ ucfirst($product->category) }}
                        </span>
                        @if($product->stock <= 0)
                            <span class="absolute top-3 right-3 px-2.5 py-1 rounded-lg text-[10px] font-bold uppercase bg-rose-950/90 text-rose-300 border border-rose-700">
                                Agotado
                            </span>
                        @elseif($product->stock < 5)
                            <span class="absolute top-3 right-3 px-2.5 py-1 rounded-lg text-[10px] font-bold uppercase bg-amber-950/90 text-amber-300 border border-amber-700">
                                ¡Últimas {{ $product->stock }} unidades!
                            </span>
                        @endif
                    </div>

                    <!-- Details -->
                    <div class="p-6 space-y-3">
                        <div class="flex items-center justify-between">
                            <span class="font-gaming text-lg font-extrabold text-cyan-400">
                                {{ $product->formatted_price }}
                            </span>
                            <span class="text-[11px] text-slate-400">Stock: {{ $product->stock }}</span>
                        </div>

                        <a href="{{ route('shop.show', $product->slug) }}" class="block">
                            <h3 class="font-bold text-sm text-white group-hover:text-cyan-400 transition-colors line-clamp-1">
                                {{ $product->name }}
                            </h3>
                        </a>

                        <p class="text-xs text-slate-400 line-clamp-2 leading-relaxed">
                            {{ $product->description }}
                        </p>
                    </div>
                </div>

                <!-- Footer Cart Button -->
                <div class="p-6 pt-0">
                    <form action="{{ route('shop.cart.add', $product) }}" method="POST">
                        @csrf
                        <button type="submit" {{ $product->stock <= 0 ? 'disabled' : '' }} class="w-full py-2.5 px-4 rounded-xl text-center font-tech text-sm font-bold tracking-wider uppercase text-black bg-gradient-to-r from-cyan-400 to-indigo-400 hover:from-cyan-300 shadow-md shadow-cyan-500/20 transition-all flex items-center justify-center space-x-2 {{ $product->stock <= 0 ? 'opacity-50 cursor-not-allowed' : '' }}">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/></svg>
                            <span>{{ $product->stock <= 0 ? 'AGOTADO' : 'AÑADIR A LA CESTA' }}</span>
                        </button>
                    </form>
                </div>
            </div>
        @empty
            <div class="col-span-full py-16 text-center bg-[#111827] border border-slate-800 rounded-2xl">
                <p class="text-xs text-slate-400">No se encontraron productos en esta categoría.</p>
            </div>
        @endforelse
    </div>

    <div class="mt-8">
        {{ $products->links() }}
    </div>
</div>
@endsection

