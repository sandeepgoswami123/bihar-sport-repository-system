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
        // Modify proposals table to add tournament_id
        Schema::table('proposals', function (Blueprint $table) {
            $table->foreignId('tournament_id')->nullable()->after('state_admin_id')->constrained('tournaments')->onDelete('set null');
        });

        // Create proposal_stakeholders table
        Schema::create('proposal_stakeholders', function (Blueprint $table) {
            $table->id();
            $table->foreignId('proposal_id')->constrained('proposals')->onDelete('cascade');
            $table->foreignId('athlete_id')->constrained('athletes')->onDelete('cascade');
            $table->enum('stakeholder_type', ['athlete', 'coach', 'manager']);
            $table->string('scheme')->default('cost_to_government');
            $table->timestamps();
        });

        // Create proposal_budget_details table
        Schema::create('proposal_budget_details', function (Blueprint $table) {
            $table->id();
            $table->foreignId('proposal_id')->constrained('proposals')->onDelete('cascade');
            $table->string('budget_head');
            $table->integer('total_players');
            $table->integer('total_days');
            $table->string('currency', 10)->default('INR');
            $table->decimal('rate_per_day', 15, 2);
            $table->decimal('conversion_rate', 10, 2)->default(1.00);
            $table->decimal('total_amount', 15, 2);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('proposal_budget_details');
        Schema::dropIfExists('proposal_stakeholders');
        
        Schema::table('proposals', function (Blueprint $table) {
            $table->dropForeign(['tournament_id']);
            $table->dropColumn('tournament_id');
        });
    }
};
