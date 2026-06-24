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
        Schema::create('proposals', function (Blueprint $table) {
            $table->id();
            $table->string('proposal_id')->unique();
            $table->foreignId('state_admin_id')->constrained('state_admins')->onDelete('cascade');
            $table->string('proposal_head_name');
            $table->string('category');
            $table->date('start_date');
            $table->date('end_date');
            $table->decimal('proposed_budget', 15, 2);
            $table->string('tournament_name');
            $table->string('sport');
            $table->string('tournament_brochure')->nullable();
            $table->enum('status', ['pending', 'in_progress', 'approved', 'rejected'])->default('pending');
            $table->string('current_role')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('proposals');
    }
};
