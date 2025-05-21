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
        Schema::create('vendors', function (Blueprint $table) {
            $table->id();
            $table->string('establishment_name');
            $table->string('brand_name');
            $table->string('phone_number');
            $table->string('category');
            $table->text('establishment_address');
            $table->text('outlet_address');
            $table->string('gst_number')->nullable();
            $table->string('gst_certificate')->nullable();
            $table->boolean('status')->default(true);
            $table->enum('approval', ['Pending', 'Accepted', 'Rejected'])->default('Pending');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('vendors');
    }
};
