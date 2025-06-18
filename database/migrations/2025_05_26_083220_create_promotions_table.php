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
        Schema::create('promotions', function (Blueprint $table) {
            $table->id();
            $table->string('type');
            $table->foreignId('vendor_id')->constrained()->onDelete('cascade');
            $table->string('template')->nullable();
            $table->string('image_appearance')->nullable();
            $table->string('heading')->nullable();
            $table->string('discount')->nullable();
            $table->string('brand_name')->nullable();
            $table->string('brand_logo')->nullable();
            $table->string('title');
            $table->text('description');
            $table->text('terms');
            $table->date('start_date');
            $table->date('end_date')->nullable();
            $table->enum('approval', ['Pending', 'Accepted', 'Rejected'])->default('Pending');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('promotions');
    }
};
