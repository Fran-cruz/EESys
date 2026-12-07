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

        DB::table('customers as c')
            ->whereNull('c.channel_id')
            ->whereNotExists(function ($query) use ($channelId) {
                $query->select(DB::raw(1))
                    ->from('customers as d')
                    ->whereColumn('d.email', 'c.email')
                    ->where('d.channel_id', $channelId);
            })
            ->update(['c.channel_id' => $channelId]);
    }

    public function down(): void
    {
    }
};
