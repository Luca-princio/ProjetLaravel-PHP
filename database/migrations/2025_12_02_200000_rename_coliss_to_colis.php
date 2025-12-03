<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (Schema::hasTable('coliss') && !Schema::hasTable('colis')) {
            Schema::rename('coliss', 'colis');
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasTable('colis') && !Schema::hasTable('coliss')) {
            Schema::rename('colis', 'coliss');
        }
    }
};
