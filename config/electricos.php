<?php

return [
    // Número en formato internacional sin "+" ni espacios, ej. 50499999999. Vacío = botón oculto.
    'whatsapp' => env('STORE_WHATSAPP', ''),
    'whatsapp_message' => env('STORE_WHATSAPP_MESSAGE', 'Hola, quisiera información sobre sus productos.'),

    // Ubicación de la tienda para el mapa de "Ubicación y contacto" (por ahora La Ceiba, temporal).
    'store_lat' => (float) env('STORE_LAT', 15.7597),
    'store_lng' => (float) env('STORE_LNG', -86.7822),
    'store_label' => env('STORE_MAP_LABEL', 'Inversiones Equipos Eléctricos'),
];
