@extends('layouts.admin')

@section('page_title', 'Catálogo de Productos de la Tienda')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h2 class="font-gaming text-lg font-bold text-white">INVENTARIO DE PRODUCTOS</h2>
            <p class="text-xs text-slate-400">Añade o edita merchandise, periféricos y pases de torneo VIP</p>
        </div>
        <a href="{{ route('admin.products.create') }}" class="px-5 py-2.5 rounded-xl font-gaming text-xs font-bold text-black bg-amber-400 hover:bg-amber-300 shadow-md transition-all self-start sm:self-auto">
            + NUEVO PRODUCTO
        </a>
    </div>

    <div class="bg-[#111827] border border-slate-800 rounded-2xl overflow-hidden shadow-xl">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-slate-900/90 text-slate-400 font-bold uppercase border-b border-slate-800">
                    <tr>
                        <th class="p-4">Producto</th>
                        <th class="p-4">Categoría</th>
                        <th class="p-4">Precio</th>
                        <th class="p-4 text-center">Stock</th>
                        <th class="p-4 text-center">Estado</th>
                        <th class="p-4 text-right">Acciones</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-800">
                    @forelse($products as $prod)
                        <tr class="hover:bg-slate-900/40 transition-colors">
                            <td class="p-4">
                                <div class="flex items-center space-x-3">
                                    <img src="{{ $prod->image }}" class="w-12 h-12 rounded-xl object-cover border border-slate-800 shrink-0">
                                    <div>
                                        <div class="font-bold text-white">{{ $prod->name }}</div>
                                        <div class="text-[10px] text-slate-400 font-mono">{{ $prod->slug }}</div>
                                    </div>
                                </div>
                            </td>

                            <td class="p-4">
                                <span class="px-2.5 py-0.5 rounded text-[10px] font-bold uppercase bg-slate-900 text-slate-300 border border-slate-700">
                                    {{ $prod->category }}
                                </span>
                            </td>

                            <td class="p-4 font-gaming font-bold text-cyan-400">
                                {{ $prod->formatted_price }}
                            </td>

                            <td class="p-4 text-center">
                                <span class="font-bold {{ $prod->stock <= 0 ? 'text-rose-400' : ($prod->stock < 5 ? 'text-amber-400' : 'text-slate-200') }}">
                                    {{ $prod->stock }} uds.
                                </span>
                            </td>

                            <td class="p-4 text-center">
                                <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase {{ $prod->is_active ? 'bg-emerald-950 text-emerald-400 border border-emerald-800' : 'bg-slate-800 text-slate-400' }}">
                                    {{ $prod->is_active ? 'Activo' : 'Oculto' }}
                                </span>
                            </td>

                            <td class="p-4 text-right space-x-2">
                                <a href="{{ route('admin.products.edit', $prod->id) }}" class="px-2.5 py-1 rounded-lg bg-slate-800 hover:bg-slate-700 text-slate-200 text-xs font-semibold inline-block">
                                    Editar
                                </a>

                                <form action="{{ route('admin.products.delete', $prod->id) }}" method="POST" class="inline-block" onsubmit="return confirm('¿Eliminar producto?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="p-1 text-slate-500 hover:text-rose-400">
                                        🗑️
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-12 text-center text-slate-500">No hay productos en inventario.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div>
        {{ $products->links() }}
    </div>
</div>
@endsection

