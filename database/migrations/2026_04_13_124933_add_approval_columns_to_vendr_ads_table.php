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
            $table->enum('approval', ['Pending', 'Accepted', 'Rejected'])->default('Pending')->after('is_blocked');
            $table->text('rejection_reason')->nullable()->after('approval');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('vendr_ads', function (Blueprint $table) {
            $table->dropColumn(['approval', 'rejection_reason']);
        });
    }
};
