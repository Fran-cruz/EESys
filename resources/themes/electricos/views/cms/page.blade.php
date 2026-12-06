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
            {!! $page->html_content !!}
        </div>
    </article>
</x-shop::layouts>
