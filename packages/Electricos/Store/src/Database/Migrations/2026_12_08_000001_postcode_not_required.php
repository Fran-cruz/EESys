<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/** El código postal no se pide en las direcciones de la tienda. */
return new class extends Migration
{
    public function up(): void
    {
        $code = 'customer.address.requirements.postcode';

        $updated = DB::table('core_config')->where('code', $code)->update(['value' => '0', 'updated_at' => now()]);

        if (! $updated) {
            DB::table('core_config')->insert([
                'code' => $code,
                'value' => '0',
                'channel_code' => 'default',
                'locale_code' => 'es',
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }

    public function down(): void {}
};
