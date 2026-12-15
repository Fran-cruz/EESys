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
            var mapKey = 'checkout-map-' + (box.dataset.addressId || Array.prototype.indexOf.call(document.querySelectorAll('[data-checkout-map]'), box));

            function storedPoint() {
                try { return JSON.parse(sessionStorage.getItem(mapKey) || 'null'); } catch (e) { return null; }
            }

            function setPin(lat, lng, zoom) {
                if (! inHonduras(lat, lng)) {
                    hint.textContent = 'Esa ubicación está fuera de Honduras. Elige un punto dentro del país.';
                    return;
                }
                box.dataset.lat = lat.toFixed(7);
                box.dataset.lng = lng.toFixed(7);
                try { sessionStorage.setItem(mapKey, JSON.stringify({ latitude: lat, longitude: lng })); } catch (e) {}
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

            // Recreate the marker when Vue/Livewire replaces the map node. This
            // also makes a saved cart address visible after returning to checkout.
            var initialLat = parseFloat(box.dataset.lat);
            var initialLng = parseFloat(box.dataset.lng);
            var savedPoint = storedPoint();
            if (!Number.isFinite(initialLat) && savedPoint) initialLat = parseFloat(savedPoint.latitude);
            if (!Number.isFinite(initialLng) && savedPoint) initialLng = parseFloat(savedPoint.longitude);
            if (Number.isFinite(initialLat) && Number.isFinite(initialLng)) {
                setPin(initialLat, initialLng, 15);
            }

            // Vue puede actualizar la dirección después de que Leaflet ya fue
            // inicializado al volver desde métodos de entrega. Rehidratar el
            // marcador cuando cambien las coordenadas enlazadas.
            var lastLat = box.dataset.lat;
            var lastLng = box.dataset.lng;
            new MutationObserver(function () {
                var lat = box.dataset.lat;
                var lng = box.dataset.lng;
                if (lat === lastLat && lng === lastLng) return;
                lastLat = lat;
                lastLng = lng;

                if (! lat || ! lng) {
                    if (marker) { map.removeLayer(marker); marker = null; }
                    return;
                }

                var parsedLat = parseFloat(lat);
                var parsedLng = parseFloat(lng);
                if (Number.isFinite(parsedLat) && Number.isFinite(parsedLng)) {
                    setPin(parsedLat, parsedLng);
                }
            }).observe(box, { attributes: true, attributeFilter: ['data-lat', 'data-lng'] });

            map.on('click', function (e) { setPin(e.latlng.lat, e.latlng.lng); });

            box.querySelector('[data-map-clear]').addEventListener('click', function () {
                delete box.dataset.lat;
                delete box.dataset.lng;
                try { sessionStorage.removeItem(mapKey); } catch (e) {}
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
        function addMapCoordinates(url, body) {
            if (typeof body !== 'string' || ! body || String(url).indexOf('/checkout/onepage/addresses') === -1) {
                return body;
            }

            var boxes = document.querySelectorAll('[data-checkout-map]');
            if (! boxes.length) return body;

            try {
                var data = JSON.parse(body);
                if (! data.billing) return body;

                var p0 = pin(boxes[0]);
                var p1 = pin(boxes[1] || boxes[0]);

                if (p0 && ! data.billing.address_id) data.billing.additional = p0;
                if (data.shipping && p1 && ! data.shipping.address_id) data.shipping.additional = p1;

                return JSON.stringify(data);
            } catch (e) {
                return body;
            }
        }

        var open = XMLHttpRequest.prototype.open;
        var send = XMLHttpRequest.prototype.send;

        XMLHttpRequest.prototype.open = function (method, url) {
            this.__m = String(method).toUpperCase();
            this.__u = String(url);
            return open.apply(this, arguments);
        };

        XMLHttpRequest.prototype.send = function (body) {
            if (this.__m !== 'GET') {
                body = addMapCoordinates(this.__u, body);
                try {
                    if (typeof body === 'string' && this.__u.indexOf('/account/addresses') !== -1) {
                        var data = JSON.parse(body);
                        var boxes = document.querySelectorAll('[data-checkout-map]');
                        var p = pin(boxes[0]);
                        if (p) {
                            data.latitude = p.latitude;
                            data.longitude = p.longitude;
                            body = JSON.stringify(data);
                        }
                    }
                } catch (e) { /* no bloquear el envío */ }
            }

            return send.call(this, body);
        };

        // Axios can use fetch in some builds; cover that path as well.
        if (window.fetch) {
            var nativeFetch = window.fetch;
            window.fetch = function (input, init) {
                if (init && init.body) {
                    var url = typeof input === 'string' ? input : input.url;
                    init.body = addMapCoordinates(url, init.body);
                }
                return nativeFetch.call(this, input, init);
            };
        }
    })();
</script>
