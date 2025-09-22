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
        Schema::table('promotions', function (Blueprint $table) {
            Schema::table('promotions', function (Blueprint $table) {
                $table->dropColumn([
                    'winner_price_1st',
                    'winner_price_2nd',
                    'winner_price_3rd',
                    'select_winner',
                ]);
            });
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('promotions', function (Blueprint $table) {
            $table->decimal('winner_price_1st', 10, 2)->nullable()->after('no_of_participants');
            $table->decimal('winner_price_2nd', 10, 2)->nullable()->after('winner_price_1st');
            $table->decimal('winner_price_3rd', 10, 2)->nullable()->after('winner_price_2nd');
            $table->string('select_winner')->nullable()->after('winner_price_3rd'); 
        });
    }
};
