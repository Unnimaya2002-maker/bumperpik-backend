<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $exists = DB::table('information_schema.TABLE_CONSTRAINTS')
            ->where('CONSTRAINT_SCHEMA', DB::raw('DATABASE()'))
            ->where('TABLE_NAME', 'events')
            ->where('CONSTRAINT_NAME', 'fk_events_vendor_id')
            ->where('CONSTRAINT_TYPE', 'FOREIGN KEY')
            ->exists();

        if ($exists) {
            DB::statement('ALTER TABLE `events` DROP FOREIGN KEY `fk_events_vendor_id`');
        }

        Schema::table('events', function (Blueprint $table) {
            $table->unsignedBigInteger('vendor_id')->nullable()->change();
        });
    }

    public function down(): void
    {
        $exists = DB::table('information_schema.TABLE_CONSTRAINTS')
            ->where('CONSTRAINT_SCHEMA', DB::raw('DATABASE()'))
            ->where('TABLE_NAME', 'events')
            ->where('CONSTRAINT_NAME', 'fk_events_vendor_id')
            ->where('CONSTRAINT_TYPE', 'FOREIGN KEY')
            ->exists();

        if ($exists) {
            DB::statement('ALTER TABLE `events` DROP FOREIGN KEY `fk_events_vendor_id`');
        }

        Schema::table('events', function (Blueprint $table) {
            $table->unsignedBigInteger('vendor_id')->nullable(false)->change();

            $table->foreign('vendor_id', 'fk_events_vendor_id')
                  ->references('id')
                  ->on('vendors')
                  ->onDelete('cascade')
                  ->name('fk_events_vendor_id');
        });
    }
};