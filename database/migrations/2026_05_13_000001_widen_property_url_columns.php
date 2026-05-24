<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('properties', function (Blueprint $table) {
            $table->text('virtual_tour_url')->nullable()->change();
            $table->text('floor_plan_url')->nullable()->change();
        });
    }

    public function down(): void
    {
        Schema::table('properties', function (Blueprint $table) {
            $table->string('virtual_tour_url', 255)->nullable()->change();
            $table->string('floor_plan_url', 255)->nullable()->change();
        });
    }
};
