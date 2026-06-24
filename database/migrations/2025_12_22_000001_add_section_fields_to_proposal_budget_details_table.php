<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('proposal_budget_details', function (Blueprint $table) {
            $table->string('section')->default('athlete')->after('proposal_id'); // athlete or coach_manager
            $table->string('stakeholder_type')->nullable()->after('section'); // athlete, coach, manager
            $table->string('unique_id')->nullable()->after('stakeholder_type'); // unique identifier for each row
        });
    }

    public function down(): void
    {
        Schema::table('proposal_budget_details', function (Blueprint $table) {
            $table->dropColumn(['section', 'stakeholder_type', 'unique_id']);
        });
    }
};