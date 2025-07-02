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
        Schema::table('event_registers', function (Blueprint $table) {
            $table->dropForeign(['event_id']);
        });

        Schema::rename('event_registers', 'campaign_registers');

        Schema::table('campaign_registers', function (Blueprint $table) {
            $table->renameColumn('event_id', 'campaign_id');
        });

        Schema::table('campaign_registers', function (Blueprint $table) {
            $table->foreign('campaign_id')->references('id')->on('campaigns')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('campaign_registers', function (Blueprint $table) {
            $table->dropForeign(['campaign_id']);
        });

        Schema::table('campaign_registers', function (Blueprint $table) {
            $table->renameColumn('campaign_id', 'event_id');
        });

        Schema::rename('campaign_registers', 'event_registers');

        Schema::table('event_registers', function (Blueprint $table) {
            $table->foreign('event_id')->references('id')->on('events')->onDelete('cascade');
        });
    }
};
