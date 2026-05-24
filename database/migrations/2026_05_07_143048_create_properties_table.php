<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('properties', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('title');
            $table->text('description');
            $table->decimal('price', 12, 2);
            $table->integer('bedrooms')->nullable();
            $table->integer('bathrooms')->nullable();
            $table->integer('area_sqft');
            $table->enum('property_type', ['house', 'apartment', 'condo', 'land', 'commercial']);
            $table->enum('status', ['pending', 'approved', 'rejected', 'sold'])->default('pending');
            $table->text('rejection_notes')->nullable();
            $table->string('address');
            $table->decimal('latitude', 10, 8);
            $table->decimal('longitude', 11, 8);
            $table->integer('year_built')->nullable();
            $table->string('virtual_tour_url')->nullable();
            $table->string('floor_plan_url')->nullable();
            $table->boolean('is_featured')->default(false);
            $table->timestamp('approved_at')->nullable();
            $table->timestamps();

            $table->index(['latitude', 'longitude']);
            $table->index('status');
            $table->index('price');
            $table->fullText(['title', 'description', 'address']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('properties');
    }
};