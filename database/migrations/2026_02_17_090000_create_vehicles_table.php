<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('vehicles', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('slug')->unique();
            $table->integer('year');
            $table->string('make');
            $table->string('model');
            $table->string('trim')->nullable();
            $table->integer('price');
            $table->integer('mileage');
            $table->string('exterior_color');
            $table->string('interior_color')->nullable();
            $table->string('transmission');
            $table->string('fuel_type');
            $table->string('drivetrain')->nullable();
            $table->string('engine')->nullable();
            $table->string('body_style');
            $table->string('vin')->nullable();
            $table->string('stock_number')->nullable();
            $table->text('description')->nullable();
            $table->json('features')->nullable();
            $table->string('image')->nullable();
            $table->json('gallery')->nullable();
            $table->string('status')->default('available');
            $table->boolean('is_featured')->default(false);
            $table->integer('sort_order')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('vehicles');
    }
};
