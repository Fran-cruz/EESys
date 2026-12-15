<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('theme_customizations', function (Blueprint $table) {
            $table->boolean('visible_web')->default(true)->after('status');
            $table->boolean('visible_mobile')->default(true)->after('visible_web');
        });
    }

    public function down(): void
    {
        Schema::table('theme_customizations', function (Blueprint $table) {
            $table->dropColumn(['visible_web', 'visible_mobile']);
        });
    }
};
