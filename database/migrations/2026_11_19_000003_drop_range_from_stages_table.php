<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * The "0 to 100" scale is no longer part of the product: stages are ordered by position only.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('stages', function (Blueprint $table) {
            $table->dropColumn(['range_start', 'range_end']);
        });
    }

    public function down(): void
    {
        Schema::table('stages', function (Blueprint $table) {
            $table->unsignedTinyInteger('range_start')->default(0)->after('catechism_part');
            $table->unsignedTinyInteger('range_end')->default(100)->after('range_start');
        });
    }
};
