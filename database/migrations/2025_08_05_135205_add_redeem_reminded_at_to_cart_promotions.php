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
        Schema::table('cart_promotions', function (Blueprint $table) {
            $table->timestamp('redeem_reminded_at')->nullable()->after('status');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('cart_promotions', function (Blueprint $table) {
            $table->dropColumn('redeem_reminded_at');
        });
    }
};
