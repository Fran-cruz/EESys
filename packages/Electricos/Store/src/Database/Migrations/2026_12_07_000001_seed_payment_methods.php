<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * Siembra los métodos de pago de la tienda (solo si no existen: no pisa lo que
 * ya se haya configurado desde el admin).
 */
return new class extends Migration
{
    public function up(): void
    {
        $methods = [
            'cashondelivery' => [
                'title' => 'Efectivo contra entrega',
                'description' => 'Pagas en efectivo cuando recibes tu pedido.',
                'sort' => 1,
            ],
            'moneytransfer' => [
                'title' => 'Transferencia bancaria',
                'description' => 'Transfieres y adjuntas la imagen de tu comprobante.',
                'sort' => 2,
            ],
            'cardoffline' => [
                'title' => 'Tarjeta (cobro aparte)',
                'description' => 'No se cobra en línea: te contactamos para cobrar con tarjeta.',
                'sort' => 3,
            ],
        ];

        // PayPal no se usa en esta tienda.
        foreach (['paypal_standard', 'paypal_smart_button'] as $code) {
            $key = "sales.payment_methods.$code.active";

            if (! DB::table('core_config')->where('code', $key)->exists()) {
                DB::table('core_config')->insert([
                    'code' => $key,
                    'value' => '0',
                    'channel_code' => 'default',
                    'locale_code' => 'es',
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        }

        foreach ($methods as $code => $fields) {
            foreach ($fields + ['active' => 1] as $field => $value) {
                $key = "sales.payment_methods.$code.$field";

                $exists = DB::table('core_config')->where('code', $key)->exists();

                if (! $exists) {
                    DB::table('core_config')->insert([
                        'code' => $key,
                        'value' => (string) $value,
                        'channel_code' => 'default',
                        'locale_code' => 'es',
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                }
            }
        }
    }

    public function down(): void {}
};
