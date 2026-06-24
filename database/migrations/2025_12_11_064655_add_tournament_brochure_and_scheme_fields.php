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
        // Add tournament_brochure to proposals table if not exists
        if (!Schema::hasColumn('proposals', 'tournament_brochure')) {
            Schema::table('proposals', function (Blueprint $table) {
                $table->string('tournament_brochure')->nullable()->after('sport');
            });
        }

        // Add scheme to proposal_stakeholders table if not exists
        if (!Schema::hasColumn('proposal_stakeholders', 'scheme')) {
            Schema::table('proposal_stakeholders', function (Blueprint $table) {
                $table->string('scheme')->default('cost_to_government')->after('stakeholder_type');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('proposals', function (Blueprint $table) {
            if (Schema::hasColumn('proposals', 'tournament_brochure')) {
                $table->dropColumn('tournament_brochure');
            }
        });

        Schema::table('proposal_stakeholders', function (Blueprint $table) {
            if (Schema::hasColumn('proposal_stakeholders', 'scheme')) {
                $table->dropColumn('scheme');
            }
        });
    }
};