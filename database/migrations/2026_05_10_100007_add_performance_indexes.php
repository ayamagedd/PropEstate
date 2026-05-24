<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        // Improve query performance on frequently filtered columns
        Schema::table('properties', function (Blueprint $table) {
            // property_type index for filtered searches
            $smIndex = 'properties_property_type_index';
            if (!Schema::hasIndex('properties', $smIndex)) {
                $table->index('property_type', $smIndex);
            }

            // is_featured for featured property queries
            $featIdx = 'properties_is_featured_index';
            if (!Schema::hasIndex('properties', $featIdx)) {
                $table->index('is_featured', $featIdx);
            }
        });
    }

    public function down(): void
    {
        Schema::table('properties', function (Blueprint $table) {
            $table->dropIndex('properties_property_type_index');
            $table->dropIndex('properties_is_featured_index');
        });
    }
};
