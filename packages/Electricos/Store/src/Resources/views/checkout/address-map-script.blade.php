<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script>
    (function () {
        var CENTER = [15.7597, -86.7822]; // La Ceiba (solo vista inicial, sin pin)

        function init(box) {
            if (box.dataset.ready || typeof L === 'undefined') return;
            box.dataset.ready = '1';

            var hint = box.querySelector('[data-map-hint]');
            var map = L.map(box.querySelector('[data-map-canvas]')).setView(CENTER, 13);
            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                maxZoom: 19, attribution: '&copy; OpenStreetMap'
            }).addTo(map);

            map.setMaxBounds([[12.5, -89.8], [17.0, -82.7]]);
            map.options.minZoom = 6;

            function inHonduras(lat, lng) {
                return lat >= 12.98 && lat <= 16.52 && lng >= -89.36 && lng <= -83.15;
            }

            var marker = null;

            function setPin(lat, lng, zoom) {
                if (! inHonduras(lat, lng)) {
                    hint.textContent = 'Esa ubicación está fuera de Honduras. Elige un punto dentro del país.';
                    return;
                }
                box.dataset.lat = lat.toFixed(7);
                box.dataset.lng = lng.toFixed(7);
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

            map.on('click', function (e) { setPin(e.latlng.lat, e.latlng.lng); });

            box.querySelector('[data-map-clear]').addEventListener('click', function () {
                delete box.dataset.lat;
                delete box.dataset.lng;
                if (marker) { map.removeLayer(marker); marker = null; }
            });

            box.querySelector('[data-map-locate]').addEventListener('click', function () {
                if (! navigator.geolocation) { hint.textContent = 'Tu navegador no permite obtener la ubicación. Usa el buscador o toca el mapa.'; return; }
                hint.textContent = 'Buscando tu ubicación...';
                navigator.geolocation.getCurrentPosition(function (pos) {
                    setPin(pos.coords.latitude, pos.coords.longitude, 17);
                    hint.textContent = 'Ubicación establecida. Puedes arrastrar el punto para ajustarla.';
                }, function (err) {
                    var msgs = {
                        1: 'Permiso denegado. Permite la ubicación para este sitio (candado de la barra de direcciones) o usa el buscador.',
                        2: 'Este equipo no pudo determinar su posición (común en computadoras sin GPS o con la ubicación de Windows apagada). Usa el buscador o toca el mapa.',
                        3: 'Se agotó el tiempo buscando tu ubicación. Intenta de nuevo o usa el buscador.'
                    };
                    hint.textContent = msgs[err.code] || 'No se pudo obtener tu ubicación. Usa el buscador o toca el mapa.';
                }, { enableHighAccuracy: false, timeout: 20000, maximumAge: 60000 });
            });

            function search() {
                var q = box.querySelector('[data-map-query]').value.trim();
                if (! q) return;
                hint.textContent = 'Buscando...';
                fetch('https://nominatim.openstreetmap.org/search?format=json&limit=1&countrycodes=hn&accept-language=es&q=' + encodeURIComponent(q))
                    .then(function (r) { return r.json(); })
                    .then(function (list) {
                        if (! list.length) { hint.textContent = 'No se encontró ese lugar. Prueba con otro nombre o toca el mapa.'; return; }
                        setPin(parseFloat(list[0].lat), parseFloat(list[0].lon), 17);
                        hint.textContent = 'Lugar encontrado. Arrastra el punto para ajustarlo.';
                    })
                    .catch(function () { hint.textContent = 'No se pudo buscar ahora. Toca el mapa para colocar el punto.'; });
            }

            box.querySelector('[data-map-search]').addEventListener('click', search);
            box.querySelector('[data-map-query]').addEventListener('keydown', function (e) {
                if (e.key === 'Enter') { e.preventDefault(); search(); }
            });

            setTimeout(function () { map.invalidateSize(); }, 200);
        }

        function scan() {
            document.querySelectorAll('[data-checkout-map]').forEach(init);
        }

        new MutationObserver(scan).observe(document.documentElement, { childList: true, subtree: true });
        document.addEventListener('DOMContentLoaded', scan);
        scan();

        function pin(box) {
            if (! box || ! box.dataset.lat) return null;
            return { latitude: parseFloat(box.dataset.lat), longitude: parseFloat(box.dataset.lng) };
        }

        // Añade la ubicación elegida a las peticiones de dirección (el formulario es Vue y no la conoce).
        var open = XMLHttpRequest.prototype.open;
        var send = XMLHttpRequest.prototype.send;

        XMLHttpRequest.prototype.open = function (method, url) {
            this.__m = String(method).toUpperCase();
            this.__u = String(url);
            return open.apply(this, arguments);
        };

        XMLHttpRequest.prototype.send = function (body) {
            try {
                var boxes = document.querySelectorAll('[data-checkout-map]');
                if (typeof body === 'string' && boxes.length && this.__m !== 'GET') {
                    var data = JSON.parse(body);

                    if (this.__u.indexOf('/checkout/onepage/addresses') !== -1 && data.billing) {
                        var p0 = pin(boxes[0]);
                        var p1 = pin(boxes[1] || boxes[0]);
                        if (p0 && ! data.billing.address_id) data.billing.additional = p0;
                        if (data.shipping && p1 && ! data.shipping.address_id) data.shipping.additional = p1;
                        body = JSON.stringify(data);
                    } else if (this.__u.indexOf('/account/addresses') !== -1) {
                        var p = pin(boxes[0]);
                        if (p) {
                            data.latitude = p.latitude;
                            data.longitude = p.longitude;
                            body = JSON.stringify(data);
                        }
                    }
                }
            } catch (e) { /* no bloquear el envío */ }

            return send.call(this, body);
        };
    })();
</script>
