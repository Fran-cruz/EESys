<?php

return [
    // Número en formato internacional sin "+" ni espacios, ej. 50499999999. Vacío = botón oculto.
    'whatsapp' => env('STORE_WHATSAPP', ''),
    'whatsapp_message' => env('STORE_WHATSAPP_MESSAGE', 'Hola, quisiera información sobre sus productos.'),
];
