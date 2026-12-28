<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('integration_accessory_mappings', function (Blueprint $table) {
            $table->unsignedBigInteger('remote_accessories_id')->nullable()->change();
        });
    }

    public function down(): void
    {
        // Restore a non-null placeholder for auto-generated rows before reverting
        // the column constraint. Explicit mappings can later replace these IDs.
        DB::table('integration_accessory_mappings')
            ->whereNull('remote_accessories_id')
            ->orderBy('id')
            ->get(['id'])
            ->each(function ($mapping) {
                DB::table('integration_accessory_mappings')
                    ->where('id', $mapping->id)
                    ->update(['remote_accessories_id' => 9000000000000000 + (int) $mapping->id]);
            });

        Schema::table('integration_accessory_mappings', function (Blueprint $table) {
            $table->unsignedBigInteger('remote_accessories_id')->nullable(false)->change();
        });
    }
};
