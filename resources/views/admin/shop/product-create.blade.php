@extends('layouts.admin')

@section('page_title', 'Añadir Producto a la Tienda')

@section('content')
<div class="max-w-3xl mx-auto space-y-6">
    <div class="flex items-center space-x-2 text-xs text-slate-400">
        <a href="{{ route('admin.products') }}" class="text-amber-400 hover:underline">← Volver a Productos</a>
        <span>•</span>
        <span class="text-white">Nuevo Producto</span>
    </div>

    <div class="bg-[#111827] border border-slate-800 rounded-2xl p-6 sm:p-8 shadow-xl space-y-6">
        <div>
            <h2 class="font-gaming text-lg font-bold text-white tracking-wide">CREAR ARTÍCULO PARA LA TIENDA</h2>
        </div>

        <form action="{{ route('admin.products.store') }}" method="POST" class="space-y-4">
            @csrf

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-semibold uppercase text-slate-300 mb-1">Nombre del Producto *</label>
                    <input type="text" name="name" required value="{{ old('name') }}" placeholder="Ej: Camiseta Esports 2026"
                           class="w-full px-3.5 py-2.5 rounded-xl bg-slate-900 border border-slate-700 text-xs text-white focus:outline-none focus:border-amber-500">
                    @error('name')
                        <p class="mt-1 text-xs text-rose-400">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-xs font-semibold uppercase text-slate-300 mb-1">Categoría *</label>
                    <select name="category" required class="w-full px-3.5 py-2.5 rounded-xl bg-slate-900 border border-slate-700 text-xs text-white focus:outline-none focus:border-amber-500">
                        <option value="merchandise">Merchandise / Ropa</option>
                        <option value="peripherals">Periféricos Gaming</option>
                        <option value="passes">Pases VIP / Digital</option>
                    </select>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-semibold uppercase text-slate-300 mb-1">Precio (€) *</label>
                    <input type="number" step="0.01" name="price" required value="{{ old('price', '29.99') }}"
                           class="w-full px-3.5 py-2.5 rounded-xl bg-slate-900 border border-slate-700 text-xs text-white focus:outline-none focus:border-amber-500">
                </div>

                <div>
                    <label class="block text-xs font-semibold uppercase text-slate-300 mb-1">Stock Disponible *</label>
                    <input type="number" name="stock" required value="{{ old('stock', '25') }}"
                           class="w-full px-3.5 py-2.5 rounded-xl bg-slate-900 border border-slate-700 text-xs text-white focus:outline-none focus:border-amber-500">
                </div>
            </div>

            <div>
                <label class="block text-xs font-semibold uppercase text-slate-300 mb-1">URL de la Imagen *</label>
                <input type="url" name="image" required value="{{ old('image', 'https://images.unsplash.com/photo-1583743814966-8936f5b7be1a?w=600') }}"
                       class="w-full px-3.5 py-2.5 rounded-xl bg-slate-900 border border-slate-700 text-xs text-white focus:outline-none focus:border-amber-500">
            </div>

            <div>
                <label class="block text-xs font-semibold uppercase text-slate-300 mb-1">Descripción del Producto</label>
                <textarea name="description" rows="3" class="w-full px-3.5 py-2.5 rounded-xl bg-slate-900 border border-slate-700 text-xs text-white focus:outline-none focus:border-amber-500">{{ old('description') }}</textarea>
            </div>

            <div class="flex justify-end space-x-3 pt-2">
                <a href="{{ route('admin.products') }}" class="px-5 py-2.5 rounded-xl text-xs font-semibold text-slate-400 bg-slate-800">
                    Cancelar
                </a>
                <button type="submit" class="px-6 py-2.5 rounded-xl font-gaming text-xs font-bold text-black bg-amber-400 hover:bg-amber-300 shadow-md">
                    GUARDAR PRODUCTO
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

