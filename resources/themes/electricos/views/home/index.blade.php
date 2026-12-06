@php
    $channel = core()->getCurrentChannel();
@endphp

@push ('meta')
    <meta name="title" content="{{ $channel->home_seo['meta_title'] ?? 'Inversiones Equipos Electricos' }}" />
    <meta name="description" content="{{ $channel->home_seo['meta_description'] ?? 'Equipos eléctricos para La Ceiba y Honduras.' }}" />
    <meta name="keywords" content="{{ $channel->home_seo['meta_keywords'] ?? 'equipos eléctricos, La Ceiba, Honduras' }}" />
@endPush

@push('scripts')
    @if(! empty($categories))
        <script>
            localStorage.setItem('categories', JSON.stringify(@json($categories)));
        </script>
    @endif
@endpush

<x-shop::layouts>
    <x-slot:title>
        {{ $channel->home_seo['meta_title'] ?? 'Inversiones Equipos Electricos' }}
    </x-slot>

    @php
        $heroLogo = core()->getConfigData('general.design.admin_logo.logo_image');
        $whatsapp = preg_replace('/\D/', '', (string) config('electricos.whatsapp'));
    @endphp

    <section class="electricos-hero" aria-labelledby="electricos-hero-title">
        <div class="electricos-hero__content">
            <p class="electricos-hero__eyebrow">Inversiones Equipos Eléctricos · La Ceiba</p>
            <h1 id="electricos-hero-title">Todo en electricidad para tu hogar, comercio y obra</h1>
            <p>Cables, iluminación, protección, tomacorrientes y herramientas, con atención cercana y entrega en La Ceiba y zonas cercanas.</p>

            <div class="electricos-hero__actions">
                <a class="electricos-hero__button" href="{{ route('shop.search.index') }}">Ver productos</a>
                @if ($whatsapp)
                    <a class="electricos-hero__button electricos-hero__button--ghost" href="https://wa.me/{{ $whatsapp }}?text={{ rawurlencode(config('electricos.whatsapp_message')) }}" target="_blank" rel="noopener">Cotizar por WhatsApp</a>
                @endif
            </div>

            <ul class="electricos-hero__perks">
                <li>Entrega local</li>
                <li>Pago contra entrega</li>
                <li>Asesoría personalizada</li>
            </ul>
        </div>

        @if ($heroLogo)
            <div class="electricos-hero__logo">
                <img src="{{ '/storage/'.$heroLogo }}" alt="Inversiones Equipos Eléctricos" />
            </div>
        @endif
    </section>

    @foreach ($customizations as $customization)
        @php ($data = $customization->options) @endphp

        @switch ($customization->type)
            @case ($customization::IMAGE_CAROUSEL)
                <x-shop::carousel
                    :options="$data"
                    aria-label="{{ trans('shop::app.home.index.image-carousel') }}"
                />
                @break
            @case ($customization::STATIC_CONTENT)
                @if (! empty($data['css']))
                    @push ('styles')
                        <style>{{ $data['css'] }}</style>
                    @endpush
                @endif
                @if (! empty($data['html']))
                    {!! $data['html'] !!}
                @endif
                @break
            @case ($customization::CATEGORY_CAROUSEL)
                <x-shop::categories.carousel
                    :title="$data['title'] ?? ''"
                    :src="route('shop.api.categories.index', $data['filters'] ?? [])"
                    :navigation-link="route('shop.home.index')"
                    aria-label="{{ trans('shop::app.home.index.categories-carousel') }}"
                />
                @break
            @case ($customization::PRODUCT_CAROUSEL)
                <x-shop::products.carousel
                    :title="$data['title'] ?? ''"
                    :src="route('shop.api.products.index', $data['filters'] ?? [])"
                    :navigation-link="route('shop.search.index', $data['filters'] ?? [])"
                    aria-label="{{ trans('shop::app.home.index.product-carousel') }}"
                />
                @break
        @endswitch
    @endforeach
</x-shop::layouts>
