@extends('layouts.admin')

@section('title', 'Edit Jalur Rawan')

@push('styles')
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/leaflet.draw/1.0.4/leaflet.draw.css" />
@endpush

@section('content')
<div class="mb-6 flex justify-between items-center">
    <div>
        <h2 class="text-2xl font-extrabold text-gray-900 tracking-tight">Edit Pemetaan Jalur</h2>
        <p class="text-gray-500 text-sm mt-1">Ubah informasi atau gambar ulang rute rawan kriminalitas.</p>
    </div>
    <a href="{{ route('jalur.index') }}" class="inline-flex items-center gap-1.5 text-sm font-semibold text-slate-600 hover:text-slate-900 bg-gray-100 hover:bg-gray-200 px-4 py-2 rounded-xl transition-colors">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
        </svg>
        Kembali
    </a>
</div>

<div class="bg-white rounded-2xl shadow-sm border border-gray-200 overflow-hidden">
    <div class="flex flex-col lg:flex-row">

        {{-- Form Panel --}}
        <div class="w-full lg:w-1/3 p-6 sm:p-8 bg-gray-50/70 border-b lg:border-b-0 lg:border-r border-gray-200">
            <h3 class="text-base font-bold text-gray-800 mb-6 flex items-center gap-2">
                <svg class="w-4 h-4 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                </svg>
                Detail Informasi Jalur
            </h3>

            <form method="POST" action="{{ route('jalur.update', $jalur->id) }}" class="space-y-5">
                @csrf
                @method('PUT')

                <div>
                    <label class="block text-xs font-bold text-gray-600 uppercase tracking-wider mb-2">Nama Jalan / Lokasi</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <svg class="h-4 w-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                            </svg>
                        </div>
                        <input type="text" name="nama_jalan" value="{{ $jalur->nama_jalan }}"
                            class="pl-9 border border-gray-200 rounded-xl w-full py-2.5 px-3 text-sm text-gray-800 focus:outline-none focus:ring-2 focus:ring-slate-400 focus:border-transparent bg-white transition-all" required>
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-bold text-gray-600 uppercase tracking-wider mb-2">Tingkat Kerawanan</label>
                    <div class="relative">
                        <select name="tingkat_kerawanan"
                            class="border border-gray-200 rounded-xl w-full py-2.5 px-3 text-sm text-gray-800 bg-white focus:outline-none focus:ring-2 focus:ring-slate-400 focus:border-transparent appearance-none transition-all">
                            <option value="Tinggi"  {{ $jalur->tingkat_kerawanan == 'Tinggi'  ? 'selected' : '' }}>🔴 Tinggi (Zona Merah)</option>
                            <option value="Sedang"  {{ $jalur->tingkat_kerawanan == 'Sedang'  ? 'selected' : '' }}>🟡 Sedang (Zona Kuning)</option>
                            <option value="Rendah"  {{ $jalur->tingkat_kerawanan == 'Rendah'  ? 'selected' : '' }}>🟢 Rendah (Zona Hijau)</option>
                        </select>
                        <div class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none">
                            <svg class="h-4 w-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                            </svg>
                        </div>
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-bold text-gray-600 uppercase tracking-wider mb-2">Keterangan</label>
                    <textarea name="keterangan" rows="4"
                        class="border border-gray-200 rounded-xl w-full py-3 px-4 text-sm text-gray-800 focus:outline-none focus:ring-2 focus:ring-slate-400 focus:border-transparent bg-white transition-all resize-none">{{ $jalur->keterangan }}</textarea>
                </div>

                <input type="hidden" name="geojson" id="geojson_input" value="{{ $jalur->geojson }}" required>

                <div class="p-4 bg-amber-50 rounded-xl border border-amber-100 flex gap-3 items-start">
                    <svg class="w-5 h-5 text-amber-500 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/>
                    </svg>
                    <p class="text-xs text-amber-700 leading-relaxed">Klik <strong>Edit layers</strong> (✏️) untuk menggeser garis, atau <strong>Delete layers</strong> (🗑️) untuk menggambar ulang dari awal.</p>
                </div>

                <button type="submit"
                    class="w-full bg-slate-800 hover:bg-slate-700 text-white font-bold py-3 px-4 rounded-xl transition-all shadow-sm hover:shadow-md flex justify-center items-center gap-2 text-sm">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4"/>
                    </svg>
                    Simpan Perubahan
                </button>
            </form>
        </div>

        {{-- Map Panel --}}
        <div class="w-full lg:w-2/3 p-3 bg-white">
            <div class="relative h-full min-h-[500px]">
                <div class="absolute inset-0 rounded-xl overflow-hidden border border-gray-200 shadow-inner">
                    <div id="map" class="h-full w-full z-10"></div>
                </div>
            </div>
        </div>

    </div>
</div>
@endsection

@push('scripts')
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/leaflet.draw/1.0.4/leaflet.draw.js"></script>
    <script>
        var map = L.map('map').setView([3.5952, 98.6722], 13);

        // CARTO Positron — peta putih bersih
        L.tileLayer('https://{s}.basemaps.cartocdn.com/light_all/{z}/{x}/{y}{r}.png', {
            maxZoom: 19,
            attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> &copy; <a href="https://carto.com/">CARTO</a>'
        }).addTo(map);

        var drawnItems = new L.FeatureGroup();
        map.addLayer(drawnItems);

        var existingGeoJSON = {!! $jalur->geojson !!};
        L.geoJSON(existingGeoJSON, {
            style: { color: '#ef4444', weight: 5, opacity: 0.85 }
        }).eachLayer(function (layer) {
            drawnItems.addLayer(layer);
        });

        if (drawnItems.getLayers().length > 0) {
            map.fitBounds(drawnItems.getBounds(), { padding: [50, 50] });
        }

        var drawControl = new L.Control.Draw({
            draw: {
                polygon: false, marker: false, circle: false,
                rectangle: false, circlemarker: false,
                polyline: { shapeOptions: { color: '#ef4444', weight: 5, opacity: 0.85 } }
            },
            edit: { featureGroup: drawnItems, remove: true }
        });
        map.addControl(drawControl);

        function updateGeoJSONInput() {
            var layers = drawnItems.getLayers();
            document.getElementById('geojson_input').value = layers.length > 0
                ? JSON.stringify(layers[0].toGeoJSON().geometry) : '';
        }

        map.on(L.Draw.Event.CREATED, function (e) {
            drawnItems.clearLayers();
            drawnItems.addLayer(e.layer);
            updateGeoJSONInput();
        });
        map.on(L.Draw.Event.EDITED, updateGeoJSONInput);
        map.on(L.Draw.Event.DELETED, updateGeoJSONInput);
    </script>
@endpush