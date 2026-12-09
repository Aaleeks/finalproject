@extends('layouts.admin')

@section('page_title', 'Monetización & Google AdSense')

@section('content')
<div class="space-y-8">
    <div>
        <h2 class="font-gaming text-lg font-bold text-white">GESTIÓN DE PUBLICIDAD & PATROCINADORES</h2>
        <p class="text-xs text-slate-400 mt-1">Configura banners de marcas colaboradoras y espacios publicitarios de Google AdSense</p>
    </div>

    <!-- Active Banners List -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @foreach($banners as $b)
            <div class="bg-[#111827] border border-slate-800 rounded-2xl p-6 shadow-xl space-y-4 flex flex-col justify-between">
                <div class="space-y-3">
                    <div class="flex items-center justify-between">
                        <span class="px-2.5 py-1 rounded-lg text-xs font-bold uppercase tracking-wider bg-slate-900 border border-slate-700 text-cyan-400">
                            Posición: {{ ucfirst($b->position) }}
                        </span>
                        <span class="px-2 py-0.5 rounded text-[10px] font-bold uppercase {{ $b->is_active ? 'bg-emerald-950 text-emerald-400 border border-emerald-800' : 'bg-slate-800 text-slate-400' }}">
                            {{ $b->is_active ? 'Activo' : 'Pausado' }}
                        </span>
                    </div>

                    <h3 class="font-bold text-sm text-white">{{ $b->title }}</h3>

                    <div class="text-xs text-slate-400 space-y-1">
                        <div>Tipo: <strong class="text-slate-200 uppercase">{{ $b->ad_type === 'google_adsense' ? 'Google AdSense' : 'Banner de Patrocinador' }}</strong></div>
                        @if($b->sponsor_name)
                            <div>Partner: <strong class="text-slate-200">{{ $b->sponsor_name }}</strong></div>
                        @endif
                        @if($b->adsense_code)
                            <div>Slot AdSense: <span class="font-mono text-amber-300">{{ $b->adsense_code }}</span></div>
                        @endif
                    </div>

                    @if($b->image_url)
                        <img src="{{ $b->image_url }}" alt="{{ $b->title }}" class="w-full h-28 object-cover rounded-xl border border-slate-800">
                    @endif
                </div>

                <!-- Update Form -->
                <form action="{{ route('admin.banners.update', $b->id) }}" method="POST" class="pt-3 border-t border-slate-800 space-y-3">
                    @csrf
                    @method('PUT')
                    <input type="hidden" name="title" value="{{ $b->title }}">
                    <input type="hidden" name="position" value="{{ $b->position }}">
                    <input type="hidden" name="ad_type" value="{{ $b->ad_type }}">
                    <input type="hidden" name="sponsor_name" value="{{ $b->sponsor_name }}">
                    <input type="hidden" name="image_url" value="{{ $b->image_url }}">
                    <input type="hidden" name="target_url" value="{{ $b->target_url }}">
                    <input type="hidden" name="adsense_code" value="{{ $b->adsense_code }}">

                    <div class="flex items-center justify-between">
                        <label class="text-xs text-slate-300 font-semibold">Mostrar Banner:</label>
                        <input type="checkbox" name="is_active" value="1" onchange="this.form.submit()" {{ $b->is_active ? 'checked' : '' }}
                               class="h-4 w-4 rounded bg-slate-900 border-slate-700 text-amber-500">
                    </div>
                </form>
            </div>
        @endforeach
    </div>

    <!-- Create new Banner / AdSlot -->
    <div class="bg-[#111827] border border-slate-800 rounded-2xl p-6 sm:p-8 shadow-xl space-y-4 max-w-2xl">
        <h3 class="font-gaming text-sm font-bold text-white tracking-wide">AÑADIR NUEVO ESPACIO PUBLICITARIO</h3>

        <form action="{{ route('admin.banners.store') }}" method="POST" class="space-y-4 text-xs">
            @csrf

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block font-semibold uppercase text-slate-300 mb-1">Nombre / Título del Anuncio *</label>
                    <input type="text" name="title" required placeholder="Ej: Logitech G Pro Wireless"
                           class="w-full px-3 py-2 rounded-xl bg-slate-900 border border-slate-700 text-white">
                </div>

                <div>
                    <label class="block font-semibold uppercase text-slate-300 mb-1">Posición en la Web *</label>
                    <select name="position" required class="w-full px-3 py-2 rounded-xl bg-slate-900 border border-slate-700 text-white">
                        <option value="header">Cabecera Superior (Header Bar)</option>
                        <option value="sidebar">Barra Lateral (Sidebar)</option>
                        <option value="footer">Pie de Página (Footer)</option>
                        <option value="between_content">Entre Contenidos</option>
                    </select>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block font-semibold uppercase text-slate-300 mb-1">Tipo de Anuncio *</label>
                    <select name="ad_type" required class="w-full px-3 py-2 rounded-xl bg-slate-900 border border-slate-700 text-white">
                        <option value="custom_banner">Banner de Patrocinador con Imagen y Enlace</option>
                        <option value="google_adsense">Código de Google AdSense</option>
                    </select>
                </div>

                <div>
                    <label class="block font-semibold uppercase text-slate-300 mb-1">Nombre del Sponsor</label>
                    <input type="text" name="sponsor_name" placeholder="Ej: Red Bull Gaming"
                           class="w-full px-3 py-2 rounded-xl bg-slate-900 border border-slate-700 text-white">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block font-semibold uppercase text-slate-300 mb-1">URL de la Imagen Banner</label>
                    <input type="url" name="image_url" placeholder="https://..."
                           class="w-full px-3 py-2 rounded-xl bg-slate-900 border border-slate-700 text-white">
                </div>

                <div>
                    <label class="block font-semibold uppercase text-slate-300 mb-1">Enlace de Destino (Target URL)</label>
                    <input type="url" name="target_url" placeholder="https://..."
                           class="w-full px-3 py-2 rounded-xl bg-slate-900 border border-slate-700 text-white">
                </div>
            </div>

            <div>
                <label class="block font-semibold uppercase text-slate-300 mb-1">Código o Slot ID de Google AdSense</label>
                <input type="text" name="adsense_code" placeholder="ca-pub-XXXXXXXXXXXXXXXX"
                       class="w-full px-3 py-2 rounded-xl bg-slate-900 border border-slate-700 text-white font-mono">
            </div>

            <div class="flex justify-end pt-2">
                <button type="submit" class="px-5 py-2.5 rounded-xl font-gaming text-xs font-bold text-black bg-amber-400 hover:bg-amber-300 shadow-md">
                    CREAR ESPACIO PUBLICITARIO
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

