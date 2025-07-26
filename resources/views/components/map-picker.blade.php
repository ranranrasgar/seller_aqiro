<div style="margin-top: 1rem;">
    <div id="map" style="width: 100%; height: 400px;"></div>
</div>

<!-- Leaflet CSS -->
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"
    integrity="sha256-sA+e2CkPCzI1JOpDyg+EJ0zP8MCO5fMJh4xJz8bN470=" crossorigin="" />

<!-- Leaflet JS -->
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"
    integrity="sha256-o9N1j8MkH6jF4BvPY8M5y++Z6nF4QRzUbg3DTpLvN3k=" crossorigin=""></script>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        let map;
        let marker;

        function initMap(lat, lng) {
            map = L.map('map').setView([lat, lng], 15);

            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                attribution: '&copy; OpenStreetMap contributors'
            }).addTo(map);

            // Tambahkan marker default (lokasi awal)
            marker = L.marker([lat, lng]).addTo(map);

            // Isi input form
            document.querySelector('input[name="latitude"]').value = lat.toFixed(6);
            document.querySelector('input[name="longitude"]').value = lng.toFixed(6);

            // Klik di peta
            map.on('click', function(e) {
                const lat = e.latlng.lat;
                const lng = e.latlng.lng;

                marker.setLatLng([lat, lng]);

                document.querySelector('input[name="latitude"]').value = lat.toFixed(6);
                document.querySelector('input[name="longitude"]').value = lng.toFixed(6);
            });
        }

        // Coba dapatkan lokasi dari browser
        if (navigator.geolocation) {
            navigator.geolocation.getCurrentPosition(
                function(position) {
                    const userLat = position.coords.latitude;
                    const userLng = position.coords.longitude;
                    initMap(userLat, userLng);
                },
                function(error) {
                    // Kalau gagal, pakai lokasi default
                    console.warn("Geolocation failed, using default location.");
                    initMap(-6.2, 106.816666); // Jakarta
                }
            );
        } else {
            // Browser tidak mendukung geolocation
            console.warn("Geolocation not supported, using default location.");
            initMap(-6.2, 106.816666); // Jakarta
        }
    });
</script>
