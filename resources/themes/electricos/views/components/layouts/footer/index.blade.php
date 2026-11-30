@php
    $cmsLinks = DB::table('cms_page_translations')
        ->whereIn('url_key', ['quienes-somos', 'ubicacion-contacto', 'zonas-de-entrega', 'preguntas-frecuentes', 'politicas-de-compra-y-devolucion'])
        ->where('locale', app()->getLocale())
        ->orderBy('id')
        ->get();
@endphp

<footer class="electricos-footer">
    <div class="electricos-footer__grid">
        <section>
            <h2>Sobre nosotros</h2>
            <p>Equipos y materiales eléctricos para hogares, comercios y proyectos en La Ceiba.</p>
        </section>

        <section>
            <h2>Enlaces</h2>
            @foreach ($cmsLinks as $link)
                <a href="{{ url('/page/'.$link->url_key) }}">{{ $link->page_title }}</a>
            @endforeach
        </section>

        <section>
            <h2>Contacto</h2>
            <p>La Ceiba, Atlántida</p>
            <p>Horario y teléfono: próximamente</p>
            <p>Envíos locales y atención por WhatsApp.</p>
        </section>
    </div>

    <div class="electricos-footer__notes">
        <span>Pagos: efectivo contra entrega, tarjeta o transferencia.</span>
        <span>Entregas en La Ceiba y zonas cercanas.</span>
    </div>
</footer>
