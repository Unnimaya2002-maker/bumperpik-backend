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
        Schema::table('events', function (Blueprint $table) {
            $table->string('city')->after('address');
            $table->enum('approval', ['pending', 'approved', 'rejected'])->default('approved')->change();
            $table->tinyInteger('is_blocked')->default(0)->after('approval');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('events', function (Blueprint $table) {
            $table->dropColumn('city');
            $table->enum('approval', ['pending', 'approved', 'rejected'])->default('pending')->change();
            $table->dropColumn('is_blocked');
        });
    }
};
