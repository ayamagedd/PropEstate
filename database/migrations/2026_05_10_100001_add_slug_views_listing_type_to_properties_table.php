<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('properties', function (Blueprint $table) {
            if (!Schema::hasColumn('properties', 'slug')) {
                $table->string('slug')->unique()->nullable()->after('title');
            }
            if (!Schema::hasColumn('properties', 'views_count')) {
                $table->unsignedInteger('views_count')->default(0)->after('is_featured');
            }
            if (!Schema::hasColumn('properties', 'listing_type')) {
                $table->enum('listing_type', ['sale', 'rent'])->default('sale')->after('property_type');
            }
            if (!Schema::hasColumn('properties', 'deleted_at')) {
                $table->softDeletes();
            }
        });
    }

    public function down(): void
    {
        Schema::table('properties', function (Blueprint $table) {
            $table->dropColumn(['slug', 'views_count', 'listing_type']);
            $table->dropSoftDeletes();
        });
    }
};
