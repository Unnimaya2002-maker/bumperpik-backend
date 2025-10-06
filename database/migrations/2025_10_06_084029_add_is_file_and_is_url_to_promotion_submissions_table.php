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
        Schema::table('promotion_submissions', function (Blueprint $table) {
            $table->string('file_url')->nullable()->after('file_path');
            $table->boolean('is_file')->default(0)->after('file_url');
            $table->boolean('is_url')->default(0)->after('is_file');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('promotion_submissions', function (Blueprint $table) {
            $table->dropColumn(['file_url', 'is_file', 'is_url']);
        });
    }
};
