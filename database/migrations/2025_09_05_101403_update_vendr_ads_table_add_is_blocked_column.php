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
        Schema::table('vendr_ads', function (Blueprint $table) {
            $table->tinyInteger('is_blocked')->default(0)->after('end_date');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('vendr_ads', function (Blueprint $table) {
            $table->dropColumn('is_blocked');
        });
    }
};
