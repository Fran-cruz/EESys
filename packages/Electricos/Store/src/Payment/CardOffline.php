<?php

namespace Electricos\Store\Payment;

use Webkul\Payment\Payment\Payment;

/**
 * Tarjeta con cobro aparte: el pedido se registra sin cobrar en línea y la
 * tienda cobra después (POS del banco o enlace de pago).
 */
class CardOffline extends Payment
{
    protected $code = 'cardoffline';

    public function getRedirectUrl() {}

    public function getImage()
    {
        $svg = '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 64 64"><rect x="4" y="12" width="56" height="40" rx="6" fill="#0f4c81"/><rect x="4" y="22" width="56" height="9" fill="#f4b400"/><rect x="10" y="40" width="20" height="5" rx="2" fill="#fff"/></svg>';

        return 'data:image/svg+xml;base64,'.base64_encode($svg);
    }
}
