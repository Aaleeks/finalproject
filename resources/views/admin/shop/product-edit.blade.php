@extends('layouts.admin')

@section('page_title', 'Editar Producto')

@section('content')
<div class="max-w-3xl mx-auto space-y-6">
    <div class="flex items-center space-x-2 text-xs text-slate-400">
        <a href="{{ route('admin.products') }}" class="text-amber-400 hover:underline">← Volver a Productos</a>
        <span>•</span>
        <span class="text-white">{{ $product->name }}</span>
    </div>

    <div class="bg-[#111827] border border-slate-800 rounded-2xl p-6 sm:p-8 shadow-xl space-y-6">
        <div>
            <h2 class="font-gaming text-lg font-bold text-white tracking-wide">EDITAR ARTÍCULO #{{ $product->id }}</h2>
        </div>

        <form action="{{ route('admin.products.update', $product->id) }}" method="POST" class="space-y-4">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-semibold uppercase text-slate-300 mb-1">Nombre del Producto *</label>
                    <input type="text" name="name" required value="{{ old('name', $product->name) }}"
                           class="w-full px-3.5 py-2.5 rounded-xl bg-slate-900 border border-slate-700 text-xs text-white">
                </div>

                <div>
                    <label class="block text-xs font-semibold uppercase text-slate-300 mb-1">Categoría *</label>
                    <select name="category" required class="w-full px-3.5 py-2.5 rounded-xl bg-slate-900 border border-slate-700 text-xs text-white">
                        <option value="merchandise" {{ $product->category === 'merchandise' ? 'selected' : '' }}>Merchandise / Ropa</option>
                        <option value="peripherals" {{ $product->category === 'peripherals' ? 'selected' : '' }}>Periféricos Gaming</option>
                        <option value="passes" {{ $product->category === 'passes' ? 'selected' : '' }}>Pases VIP / Digital</option>
                    </select>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-semibold uppercase text-slate-300 mb-1">Precio (€) *</label>
                    <input type="number" step="0.01" name="price" required value="{{ old('price', $product->price) }}"
                           class="w-full px-3.5 py-2.5 rounded-xl bg-slate-900 border border-slate-700 text-xs text-white">
                </div>

                <div>
                    <label class="block text-xs font-semibold uppercase text-slate-300 mb-1">Stock Disponible *</label>
                    <input type="number" name="stock" required value="{{ old('stock', $product->stock) }}"
                           class="w-full px-3.5 py-2.5 rounded-xl bg-slate-900 border border-slate-700 text-xs text-white">
                </div>
            </div>

            <div>
                <label class="block text-xs font-semibold uppercase text-slate-300 mb-1">URL de Imagen</label>
                <input type="url" name="image" value="{{ old('image', $product->image) }}"
                       class="w-full px-3.5 py-2.5 rounded-xl bg-slate-900 border border-slate-700 text-xs text-white">
            </div>

            <div class="flex items-center space-x-2">
                <input type="checkbox" id="is_active" name="is_active" value="1" {{ $product->is_active ? 'checked' : '' }}
                       class="h-4 w-4 rounded bg-slate-900 border-slate-700 text-amber-500">
                <label for="is_active" class="text-xs text-slate-300 font-semibold">Producto Visible en Tienda (Activo)</label>
            </div>

            <div>
                <label class="block text-xs font-semibold uppercase text-slate-300 mb-1">Descripción</label>
                <textarea name="description" rows="3" class="w-full px-3.5 py-2.5 rounded-xl bg-slate-900 border border-slate-700 text-xs text-white">{{ old('description', $product->description) }}</textarea>
            </div>

            <div class="flex justify-end space-x-3 pt-2">
                <a href="{{ route('admin.products') }}" class="px-5 py-2.5 rounded-xl text-xs font-semibold text-slate-400 bg-slate-800">
                    Cancelar
                </a>
                <button type="submit" class="px-6 py-2.5 rounded-xl font-gaming text-xs font-bold text-black bg-amber-400 hover:bg-amber-300 shadow-md">
                    ACTUALIZAR PRODUCTO
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

