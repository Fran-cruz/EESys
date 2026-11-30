@inject('categoryRepository', 'Webkul\Category\Repositories\CategoryRepository')

@php
    $channel = core()->getCurrentChannel();
    $categories = $categoryRepository->getVisibleCategoryTree($channel->root_category_id ?: null);
    $logoPath = core()->getConfigData('general.design.admin_logo.logo_image');
@endphp

<header class="electricos-header">
    <div class="electricos-header__bar">
        <button class="electricos-header__menu" type="button" aria-controls="electricos-mobile-menu" aria-expanded="false">
            <span aria-hidden="true">☰</span>
            <span class="sr-only">Abrir menú</span>
        </button>

        <a class="electricos-header__brand" href="{{ route('shop.home.index') }}" aria-label="Inversiones Equipos Electricos">
            @if ($logoPath)
                <img class="electricos-header__logo" src="{{ '/storage/'.$logoPath }}" alt="Inversiones Equipos Electricos" />
            @else
                Inversiones Equipos Electricos
            @endif
        </a>

        <form class="electricos-header__search" action="{{ route('shop.search.index') }}" method="GET">
            <label class="sr-only" for="electricos-search">Buscar productos</label>
            <input id="electricos-search" type="search" name="query" placeholder="Buscar productos" />
            <button type="submit">Buscar</button>
        </form>

        <nav class="electricos-header__links" aria-label="Enlaces de cuenta y compra">
            <a href="{{ route('shop.customer.session.index') }}">Cuenta</a>
            <a href="{{ route('shop.checkout.cart.index') }}">Carrito</a>
        </nav>
    </div>

    <nav class="electricos-header__categories" aria-label="Categorías">
        @foreach ($categories as $category)
            <a href="{{ $category->url }}">{{ $category->name }}</a>
        @endforeach
    </nav>

    <nav id="electricos-mobile-menu" class="electricos-mobile-menu" hidden aria-label="Menú móvil">
        @foreach ($categories as $category)
            <a href="{{ $category->url }}">{{ $category->name }}</a>
        @endforeach
        <a href="{{ route('shop.customer.session.index') }}">Cuenta</a>
        <a href="{{ route('shop.checkout.cart.index') }}">Carrito</a>
    </nav>
</header>

@pushOnce('scripts')
    <script>
        document.querySelector('.electricos-header__menu')?.addEventListener('click', function () {
            const menu = document.getElementById('electricos-mobile-menu');
            const expanded = this.getAttribute('aria-expanded') === 'true';
            this.setAttribute('aria-expanded', String(! expanded));
            menu.hidden = expanded;
        });
    </script>
@endPushOnce
