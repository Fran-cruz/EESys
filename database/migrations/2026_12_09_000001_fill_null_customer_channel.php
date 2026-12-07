<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Customers without channel bypass the (email, channel_id) unique index,
     * because MySQL treats NULL values as distinct. Assign them the default channel.
     */
    public function up(): void
    {
        $channelId = DB::table('channels')->orderBy('id')->value('id');

        if (! $channelId) {
            return;
        }

        DB::table('customers')
            ->whereNull('channel_id')
            ->update(['channel_id' => $channelId]);
    }

    public function down(): void
    {
    }
};
