@push('meta')
    <meta name="title" content="{{ $page->meta_title }}" />
    <meta name="description" content="{{ $page->meta_description }}" />
    <meta name="keywords" content="{{ $page->meta_keywords }}" />
@endPush

<x-shop::layouts>
    <x-slot:title>
        {{ $page->meta_title }}
    </x-slot>

    <header class="electricos-page-hero">
        <div class="electricos-page-hero__inner">
            <nav class="electricos-breadcrumb" aria-label="Ruta">
                <a href="{{ route('shop.home.index') }}">Inicio</a>
                <span aria-hidden="true">/</span>
                <span>{{ $page->page_title }}</span>
            </nav>
            <h1>{{ $page->page_title }}</h1>
        </div>
    </header>

    <article class="electricos-page">
        <div class="electricos-page__body">
            @php
                // Todos los enlaces de WhatsApp del contenido usan el número de STORE_WHATSAPP.
                $waNumber = preg_replace('/\D/', '', (string) config('electricos.whatsapp'));
                $pageHtml = $waNumber
                    ? preg_replace('#https://wa\.me/\d+#', 'https://wa.me/'.$waNumber, $page->html_content)
                    : $page->html_content;
            @endphp
            {!! $pageHtml !!}

            @if (str_contains($page->url_key, 'ubicacion'))
                <h2>Mapa</h2>
                <div
                    id="electricos-store-map"
                    style="height: 360px; width: 100%; border-radius: .75rem; border: 1px solid #e2e8f0; z-index: 0;"
                    data-lat="{{ config('electricos.store_lat') }}"
                    data-lng="{{ config('electricos.store_lng') }}"
                    data-label="{{ config('electricos.store_label') }}"
                ></div>
            @endif
        </div>
    </article>

    @if (str_contains($page->url_key, 'ubicacion'))
        @push('styles')
            <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
        @endpush

        @push('scripts')
            <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
            <script>
                function initStoreMap() {
                    var el = document.getElementById('electricos-store-map');
                    if (! el || typeof L === 'undefined') return;

                    // Vue recompila el DOM al montar y deja el contenedor sin el estado de Leaflet
                    // (mapa en blanco): si ya está vivo no se toca, si no, se vuelve a crear limpio.
                    if (el._leaflet_id) return;

                    el.innerHTML = '';
                    el.className = '';
                    el.removeAttribute('tabindex');

                    var lat = parseFloat(el.dataset.lat), lng = parseFloat(el.dataset.lng);
                    var map = L.map(el).setView([lat, lng], 16);

                    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                        maxZoom: 19, attribution: '&copy; OpenStreetMap'
                    }).addTo(map);

                    L.marker([lat, lng]).addTo(map).bindPopup(el.dataset.label).openPopup();
                }

                window.addEventListener('load', function () {
                    initStoreMap();
                    setTimeout(initStoreMap, 500);
                    setTimeout(initStoreMap, 1500);
                });
            </script>
        @endpush
    @endif
</x-shop::layouts>
