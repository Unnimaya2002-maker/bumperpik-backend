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
            $table->string('discount_type')->nullable()->after('subheading');
            $table->integer('winner_limit')->nullable()->after('brand_logo');
            $table->decimal('minimum_purchase_limit', 10, 2)->nullable()->after('winner_limit');
            $table->integer('claim_count')->default(0)->after('minimum_purchase_limit');
            $table->string('how_it_works_video')->nullable()->after('claim_count');
            $table->integer('no_of_participants')->nullable()->after('how_it_works_video');
            $table->decimal('winner_price_1st', 10, 2)->nullable()->after('no_of_participants');
            $table->decimal('winner_price_2nd', 10, 2)->nullable()->after('winner_price_1st');
            $table->decimal('winner_price_3rd', 10, 2)->nullable()->after('winner_price_2nd');
            $table->boolean('select_winner')->default(false)->after('winner_price_3rd');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('promotions', function (Blueprint $table) {
            $table->dropColumn([
                'discount_type',
                'winner_limit',
                'minimum_purchase_limit',
                'claim_count',
                'how_it_works_video',
                'no_of_participants',
                'winner_price_1st',
                'winner_price_2nd',
                'winner_price_3rd',
                'select_winner'
            ]);
        });
    }
};
