<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class SqlSeeder extends Seeder
{
    public function run(): void
    {
        $files = glob(database_path('seeders/sql/*.sql')) ?: [];
        sort($files, SORT_NATURAL);

        DB::statement('SET FOREIGN_KEY_CHECKS=0');

        try {
            foreach ($files as $file) {
                if (! is_readable($file)) {
                    throw new RuntimeException("Unable to read SQL seed: {$file}");
                }

                $this->command?->info('Loading '.basename($file));
                DB::unprepared((string) file_get_contents($file));
            }
        } finally {
            DB::statement('SET FOREIGN_KEY_CHECKS=1');
        }
    }
}
