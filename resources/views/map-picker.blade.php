<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Test Leaflet Map</title>

    <!-- Leaflet CSS HARUS di head -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.7.1/dist/leaflet.css"
        integrity="sha512-xodZBNTC5n17Xt2atTPuE1HxjVMSvLVW9ocqUKLsCC5CXdbqCmblAshOMAS6/keqq/sMZMZ19scR4PsZChSR7A=="
        crossorigin="" />
</head>

<body>
    <p>asjkdhjskahdas djksahdsa</p>

    <!-- Div Peta -->
    <div id="map" style="height: 300px;"></div>

    <!-- Leaflet JS -->
    <script src="https://unpkg.com/leaflet@1.7.1/dist/leaflet.js"
        integrity="sha512-XQoYMqMTK8LvdlxUMQMT+2YhcStB0N3D+jMoTzB3l+Lrs84aJsi+jPIVGQW9pL+lm9t92Qkg8SD5J0gWy1zD2Q=="
        crossorigin=""></script>

    <!-- Inisialisasi Map -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const map = L.map('map').setView([-6.200000, 106.816666], 13); // Lokasi awal: Jakarta

            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                maxZoom: 19,
            }).addTo(map);

            let marker;

            map.on('click', function(e) {
                const lat = e.latlng.lat.toFixed(8);
                const lng = e.latlng.lng.toFixed(8);

                // Tampilkan marker baru
                if (marker) {
                    map.removeLayer(marker);
                }
                marker = L.marker([lat, lng]).addTo(map);

                console.log('Klik:', lat, lng);

                // Livewire emit (bisa dihapus kalau hanya test HTML biasa)
                if (typeof Livewire !== 'undefined') {
                    Livewire.emit('setLocation', lat, lng);
                }
            });
        });
    </script>
</body>

</html>
