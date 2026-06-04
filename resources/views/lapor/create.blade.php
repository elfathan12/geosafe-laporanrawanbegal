<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lapor Daerah Rawan Begal - GeoSafe</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/leaflet.draw/1.0.4/leaflet.draw.css" />
</head>
<body class="bg-slate-50 min-h-screen flex flex-col">
    
    <nav class="bg-white border-b border-gray-200 px-6 py-4 flex justify-between items-center shadow-sm">
        <div class="flex items-center gap-2">
            <span class="font-bold text-xl tracking-tight text-gray-900">Geo<span class="text-blue-600">Safe</span></span>
        </div>
        <a href="/" class="text-sm font-medium text-gray-500 hover:text-blue-600">Kembali ke Beranda</a>
    </nav>

    <main class="flex-grow max-w-6xl w-full mx-auto px-4 py-8 grid grid-cols-1 lg:grid-cols-3 gap-8">
        
        <div class="lg:col-span-1 bg-white p-6 rounded-2xl shadow-sm border border-gray-100 h-fit">
            <h2 class="text-xl font-bold text-gray-900 mb-2">Formulir Laporan</h2>
            <p class="text-sm text-gray-500 mb-6">Gambarkan jalur rawan pada peta dan isi detail di bawah ini.</p>

            <form action="{{ route('lapor.store') }}" method="POST">
                @csrf
                <input type="hidden" name="geojson" id="geojson">

                <div class="mb-4">
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Nama Jalan / Rute</label>
                    <input type="text" name="nama_jalan" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:outline-none" placeholder="Contoh: Jl. Lintas Sumatera Km 5">
                </div>

                <div class="mb-4">
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Tingkat Kerawanan</label>
                    <select name="tingkat_kerawanan" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:outline-none">
                        <option value="Tinggi">Tinggi (Sering Terjadi)</option>
                        <option value="Sedang">Sedang (Kadang Terjadi)</option>
                        <option value="Rendah">Rendah (Pernah Terjadi / Sepi)</option>
                    </select>
                </div>

                <div class="mb-6">
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Keterangan Tambahan</label>
                    <textarea name="keterangan" rows="3" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:outline-none" placeholder="Contoh: Minim penerangan, sepi saat malam hari..."></textarea>
                </div>

                <button type="submit" id="btn-submit" disabled class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 rounded-xl transition disabled:opacity-50 disabled:cursor-not-allowed">
                    Kirim Laporan
                </button>
                <p id="warning-map" class="text-xs text-red-500 mt-2 text-center">Silakan gambar jalur (garis) pada peta terlebih dahulu.</p>
            </form>
        </div>

        <div class="lg:col-span-2">
            <div id="map" class="w-full h-[600px] rounded-2xl shadow-sm border border-gray-200 z-0"></div>
        </div>
    </main>

    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/leaflet.draw/1.0.4/leaflet.draw.js"></script>
    <script>
        // Set view default (Sesuaikan koordinat dengan target pemetaan Anda)
        var map = L.map('map').setView([3.3275, 99.1625], 13); // Default Tebing Tinggi/Sumut area

        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '© OpenStreetMap contributors'
        }).addTo(map);

        var drawnItems = new L.FeatureGroup();
        map.addLayer(drawnItems);

        var drawControl = new L.Control.Draw({
            draw: {
                polygon: false,
                marker: false,
                circlemarker: false,
                circle: false,
                rectangle: false,
                polyline: {
                    shapeOptions: { color: 'red', weight: 4 }
                }
            },
            edit: {
                featureGroup: drawnItems
            }
        });
        map.addControl(drawControl);

        map.on(L.Draw.Event.CREATED, function (e) {
            drawnItems.clearLayers(); // Hanya izinkan 1 garis per laporan
            var layer = e.layer;
            drawnItems.addLayer(layer);
            
            // Simpan GeoJSON ke input hidden
            var geojsonData = layer.toGeoJSON();
            document.getElementById('geojson').value = JSON.stringify(geojsonData);
            
            // Aktifkan tombol submit
            document.getElementById('btn-submit').disabled = false;
            document.getElementById('warning-map').style.display = 'none';
        });

        map.on(L.Draw.Event.DELETED, function () {
            if (drawnItems.getLayers().length === 0) {
                document.getElementById('geojson').value = '';
                document.getElementById('btn-submit').disabled = true;
                document.getElementById('warning-map').style.display = 'block';
            }
        });
    </script>
</body>
</html>