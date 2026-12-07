@php
    $cmsLinks = DB::table('cms_page_translations')
        ->whereIn('url_key', ['quienes-somos', 'ubicacion-contacto', 'zonas-de-entrega', 'preguntas-frecuentes', 'politicas-de-compra-y-devolucion'])
        ->where('locale', app()->getLocale())
        ->orderBy('id')
        ->get();

    $waNumber = preg_replace('/\D/', '', (string) config('electricos.whatsapp'));
    $waLink = $waNumber
        ? 'https://wa.me/'.$waNumber.'?text='.rawurlencode(config('electricos.whatsapp_message'))
        : null;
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
            <p>Calle 16, entre Ave San Isidro y Ave 14 de Julio, continuo a Sonoscan, La Ceiba, Atlántida</p>
            <p>Tel. <a href="tel:+50496639121">+504 9663-9121</a></p>
            <p>Lun - vie: 8:00 a. m. - 5:20 p. m.<br>Sáb: 8:00 a. m. - 3:00 p. m.</p>
            <p>Envíos locales y atención por WhatsApp.</p>
            @if ($waNumber)
                <a class="electricos-footer__wa" href="{{ $waLink }}" target="_blank" rel="noopener">Escríbenos por WhatsApp</a>
            @endif
        </section>
    </div>

    <div class="electricos-footer__notes">
        <span>Pagos: efectivo contra entrega, tarjeta o transferencia.</span>
        <span>Entregas en La Ceiba y zonas cercanas.</span>
    </div>
</footer>

@if ($waNumber)
    <a class="electricos-wa-float" href="{{ $waLink }}" target="_blank" rel="noopener" aria-label="Contactar por WhatsApp">
        <svg viewBox="0 0 32 32" width="28" height="28" aria-hidden="true" fill="currentColor"><path d="M16.04 3C9.4 3 4 8.4 4 15.03c0 2.13.56 4.2 1.62 6.03L4 29l8.14-1.59a12 12 0 0 0 3.9.65C22.68 28.06 28 22.67 28 16.03 28 9.4 22.68 3 16.04 3zm0 22.04c-1.2 0-2.37-.3-3.4-.87l-.5-.28-4.83.94.97-4.7-.3-.5a9.9 9.9 0 0 1-1.5-5.2c0-5.5 4.5-10 10.05-10 5.52 0 10.02 4.5 10.02 10.03 0 5.53-4.5 10.58-10.5 10.58zm5.5-7.5c-.3-.15-1.78-.88-2.05-.98-.28-.1-.48-.15-.68.15-.2.3-.78.98-.95 1.18-.17.2-.35.23-.65.08-.3-.15-1.27-.47-2.42-1.5-.9-.8-1.5-1.78-1.67-2.08-.17-.3-.02-.46.13-.6.14-.13.3-.35.45-.52.15-.18.2-.3.3-.5.1-.2.05-.38-.02-.53-.08-.15-.68-1.64-.93-2.25-.24-.58-.5-.5-.68-.5h-.58c-.2 0-.53.08-.8.38-.28.3-1.05 1.03-1.05 2.5s1.07 2.9 1.22 3.1c.15.2 2.1 3.2 5.08 4.5.7.3 1.26.5 1.7.62.72.23 1.37.2 1.88.12.58-.08 1.78-.73 2.03-1.43.25-.7.25-1.3.18-1.43-.08-.12-.28-.2-.58-.35z"/></svg>
    </a>
@endif
