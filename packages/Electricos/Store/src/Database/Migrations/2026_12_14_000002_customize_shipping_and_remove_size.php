<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/** Ajustes específicos de la tienda de Equipos Eléctricos. */
return new class extends Migration
{
    public function up(): void
    {
        // El catálogo eléctrico no usa tallas; quitarla solo de esta familia.
        $familyId = DB::table('attribute_families')
            ->where('code', 'equipos_electricos')
            ->value('id');

        if ($familyId) {
            $sizeId = DB::table('attributes')
                ->whereIn('code', ['size', 'tamaño'])
                ->value('id');

            if ($sizeId) {
                DB::table('attribute_group_mappings')
                    ->where('attribute_id', $sizeId)
                    ->whereIn('attribute_group_id', function ($query) use ($familyId) {
                        $query->select('id')
                            ->from('attribute_groups')
                            ->where('attribute_family_id', $familyId);
                    })
                    ->delete();
            }
        }

        // El precio de entrega se administra desde Configuración > Ventas.
        $this->setConfig('sales.carriers.flatrate.title', 'Envío a domicilio');
        $this->setConfig('sales.carriers.flatrate.description', 'Costo según zona (L ?.00)');
        $this->setConfig('sales.carriers.free.title', 'Retiro en tienda');
        $this->setConfig('sales.carriers.free.description', 'L 0.00');
    }

    private function setConfig(string $code, string $value): void
    {
        DB::table('core_config')->updateOrInsert(
            ['code' => $code, 'channel_code' => 'default', 'locale_code' => 'es'],
            ['value' => $value, 'updated_at' => now(), 'created_at' => now()]
        );
    }

    public function down(): void {}
};
