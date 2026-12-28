<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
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
        // Keep generated catalog mappings valid when rolling back this migration.
        // The remote ID is unknown until the partner creates an explicit mapping.
    }
};
