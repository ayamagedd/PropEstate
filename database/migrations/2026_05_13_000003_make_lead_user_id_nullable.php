<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        // Drop the FK first (different installs name it differently), then
        // make the column nullable, then re-create the FK so leads can sit
        // unassigned (user_id = NULL) until an admin assigns them.
        Schema::table('leads', function (Blueprint $table) {
            try { $table->dropForeign(['user_id']); } catch (\Throwable $e) {}
        });

        DB::statement('ALTER TABLE leads MODIFY user_id BIGINT UNSIGNED NULL');

        Schema::table('leads', function (Blueprint $table) {
            $table->foreign('user_id')->references('id')->on('users')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('leads', function (Blueprint $table) {
            try { $table->dropForeign(['user_id']); } catch (\Throwable $e) {}
        });

        DB::statement('ALTER TABLE leads MODIFY user_id BIGINT UNSIGNED NOT NULL');

        Schema::table('leads', function (Blueprint $table) {
            $table->foreign('user_id')->references('id')->on('users')->cascadeOnDelete();
        });
    }
};
