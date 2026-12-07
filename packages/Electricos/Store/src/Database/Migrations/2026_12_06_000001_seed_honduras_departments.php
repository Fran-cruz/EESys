<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    private array $departments = [
        'AT' => 'Atlántida', 'CH' => 'Choluteca', 'CL' => 'Colón', 'CM' => 'Comayagua',
        'CP' => 'Copán', 'CR' => 'Cortés', 'EP' => 'El Paraíso', 'FM' => 'Francisco Morazán',
        'GD' => 'Gracias a Dios', 'IN' => 'Intibucá', 'IB' => 'Islas de la Bahía', 'LP' => 'La Paz',
        'LE' => 'Lempira', 'OC' => 'Ocotepeque', 'OL' => 'Olancho', 'SB' => 'Santa Bárbara',
        'VA' => 'Valle', 'YO' => 'Yoro',
    ];

    public function up(): void
    {
        $country = DB::table('countries')->where('code', 'HN')->first();

        if (! $country) {
            return;
        }

        foreach ($this->departments as $code => $name) {
            $exists = DB::table('country_states')
                ->where('country_code', 'HN')
                ->where('code', $code)
                ->exists();

            if (! $exists) {
                DB::table('country_states')->insert([
                    'country_id' => $country->id,
                    'country_code' => 'HN',
                    'code' => $code,
                    'default_name' => $name,
                ]);
            }
        }
    }

    public function down(): void {}
};
