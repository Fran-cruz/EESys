<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script>
    (function () {
        var CENTER = [15.7597, -86.7822]; // La Ceiba (solo vista inicial, sin pin)

        function init(box) {
            if (box.dataset.ready || typeof L === 'undefined') return;
            box.dataset.ready = '1';

            var latInput = box.querySelector('[data-map-lat]');
            var lngInput = box.querySelector('[data-map-lng]');
            var hint = box.querySelector('[data-map-hint]');
            var hasPin = latInput.value !== '' && lngInput.value !== '';
            var start = hasPin ? [parseFloat(latInput.value), parseFloat(lngInput.value)] : CENTER;

            var map = L.map(box.querySelector('[data-map-canvas]')).setView(start, hasPin ? 16 : 13);
            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                maxZoom: 19, attribution: '&copy; OpenStreetMap'
            }).addTo(map);

            var marker = null;

            function setPin(lat, lng, zoom) {
                latInput.value = lat.toFixed(7);
                lngInput.value = lng.toFixed(7);
                if (marker) {
                    marker.setLatLng([lat, lng]);
                } else {
                    marker = L.marker([lat, lng], { draggable: true }).addTo(map);
                    marker.on('dragend', function () {
                        var p = marker.getLatLng();
                        setPin(p.lat, p.lng);
                    });
                }
                if (zoom) map.setView([lat, lng], zoom);
            }

            function clearPin() {
                latInput.value = '';
                lngInput.value = '';
                if (marker) { map.removeLayer(marker); marker = null; }
            }

            if (hasPin) setPin(start[0], start[1]);

            map.on('click', function (e) { setPin(e.latlng.lat, e.latlng.lng); });

            box.querySelector('[data-map-clear]').addEventListener('click', clearPin);

            box.querySelector('[data-map-locate]').addEventListener('click', function () {
                if (! navigator.geolocation) { hint.textContent = 'Tu navegador no permite obtener la ubicación.'; return; }
                hint.textContent = 'Buscando tu ubicación...';
                navigator.geolocation.getCurrentPosition(function (pos) {
                    setPin(pos.coords.latitude, pos.coords.longitude, 17);
                    hint.textContent = 'Ubicación establecida. Puedes arrastrar el punto para ajustarla.';
                }, function () {
                    hint.textContent = 'No se pudo obtener tu ubicación. Revisa el permiso o toca el mapa.';
                }, { enableHighAccuracy: true, timeout: 15000 });
            });

            setTimeout(function () { map.invalidateSize(); }, 200);
        }

        function scan() {
            document.querySelectorAll('[data-address-map]').forEach(init);
        }

        new MutationObserver(scan).observe(document.documentElement, { childList: true, subtree: true });
        document.addEventListener('DOMContentLoaded', scan);
        scan();
    })();
</script>
