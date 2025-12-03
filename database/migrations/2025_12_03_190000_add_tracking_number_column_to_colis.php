<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (Schema::hasTable('colis') && !Schema::hasColumn('colis', 'tracking_number')) {
            Schema::table('colis', function (Blueprint $table) {
                $table->string('tracking_number')->default('123')->after('weight');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasTable('colis') && Schema::hasColumn('colis', 'tracking_number')) {
            Schema::table('colis', function (Blueprint $table) {
                $table->dropColumn('tracking_number');
            });
        }
    }
};
