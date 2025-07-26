<script>
    function setAutoLocation() {
        if (!navigator.geolocation) {
            console.warn("Geolocation tidak didukung browser ini.");
            return;
        }

        navigator.geolocation.getCurrentPosition(
            function(position) {
                const lat = position.coords.latitude.toFixed(6);
                const lng = position.coords.longitude.toFixed(6);

                const latInput = document.querySelector("input[name='data.latitude']");
                const lngInput = document.querySelector("input[name='data.longitude']");

                if (latInput && lngInput) {
                    latInput.value = lat;
                    lngInput.value = lng;

                    latInput.dispatchEvent(new Event('input', {
                        bubbles: true
                    }));
                    lngInput.dispatchEvent(new Event('input', {
                        bubbles: true
                    }));

                    console.log("Lokasi berhasil di-set:", lat, lng);
                } else {
                    console.warn("Input latitude/longitude tidak ditemukan.");
                }
            },
            function(err) {
                console.warn("Gagal mendapatkan lokasi:", err);
            }
        );
    }

    // Saat pertama kali halaman dimuat
    document.addEventListener('livewire:load', function() {
        setTimeout(setAutoLocation, 500); // tunggu render input
    });

    // Saat form dimuat ulang (navigasi di panel Filament)
    document.addEventListener('livewire:navigated', function() {
        setTimeout(setAutoLocation, 500);
    });
</script>
