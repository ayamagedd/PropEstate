<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('leads', function (Blueprint $table) {
            // Admin-driven assignment metadata.  `user_id` keeps its
            // existing meaning (the agent who owns the lead today), but
            // becomes nullable so a freshly-arrived lead can sit
            // unassigned until an admin picks an agent.
            $table->boolean('is_assigned')->default(false)->after('user_id');
            $table->timestamp('assigned_at')->nullable()->after('is_assigned');
            $table->foreignId('assigned_by')->nullable()->after('assigned_at')
                  ->constrained('users')->nullOnDelete();
        });

        // Pivot of all agents who *could* claim a given lead (listing
        // owner + every agent whose coverage_areas includes the
        // property's area).  Used to scope read access pre-assignment.
        Schema::create('lead_candidates', function (Blueprint $table) {
            $table->id();
            $table->foreignId('lead_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->timestamps();
            $table->unique(['lead_id', 'user_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('lead_candidates');

        Schema::table('leads', function (Blueprint $table) {
            $table->dropConstrainedForeignId('assigned_by');
            $table->dropColumn(['is_assigned', 'assigned_at']);
        });
    }
};
