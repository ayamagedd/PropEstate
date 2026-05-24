<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('reviews', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->foreignId('property_id')->constrained()->onDelete('cascade');
            $table->unsignedBigInteger('agent_id')->nullable();
            $table->unsignedTinyInteger('rating');  // 1-5
            $table->string('title', 255)->nullable();
            $table->text('comment');
            $table->boolean('is_approved')->default(false);
            $table->timestamps();

            $table->foreign('agent_id')->references('id')->on('users')->onDelete('set null');
            $table->index(['property_id', 'is_approved']);
            $table->index(['agent_id', 'is_approved']);
            $table->unique(['user_id', 'property_id']); // One review per property per user
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('reviews');
    }
};
