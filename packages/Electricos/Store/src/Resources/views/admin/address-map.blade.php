@php
    $point = $order->shipping_address?->additional ?? [];
    $lat = $point['latitude'] ?? null;
    $lng = $point['longitude'] ?? null;
    $mapId = 'delivery-map-'.$order->id;
@endphp

@if (is_numeric($lat) && is_numeric($lng))
    <div style="margin-top: 12px;">
        <div id="{{ $mapId }}" style="height: 220px; width: 100%; border-radius: 8px; z-index: 0;"></div>

        <a
            href="https://www.openstreetmap.org/?mlat={{ $lat }}&mlon={{ $lng }}#map=17/{{ $lat }}/{{ $lng }}"
            target="_blank"
            rel="noopener"
            style="display: inline-block; margin-top: 6px; font-size: 12px; color: #0f4c81;"
        >
            Ver ubicación de entrega en OpenStreetMap
        </a>
    </div>

    @pushOnce('styles', 'leaflet-css')
        <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    @endPushOnce

    @pushOnce('scripts', 'leaflet-js')
        <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    @endPushOnce

    @push('scripts')
        <script>
            window.addEventListener('load', function () {
                var el = document.getElementById(@json($mapId));
                if (! el || typeof L === 'undefined') return;

                var map = L.map(el).setView([{{ (float) $lat }}, {{ (float) $lng }}], 16);

                L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                    maxZoom: 19,
                    attribution: '&copy; OpenStreetMap'
                }).addTo(map);

                L.marker([{{ (float) $lat }}, {{ (float) $lng }}]).addTo(map);
            });
        </script>
    @endpush
@endif
