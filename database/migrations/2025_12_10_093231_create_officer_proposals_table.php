<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('officer_proposals', function (Blueprint $table) {
            $table->id();
            $table->string('officer_proposal_id')->unique();
            $table->unsignedBigInteger('original_proposal_id');
            $table->unsignedBigInteger('officer_id');
            $table->string('proposal_head_name');
            $table->string('category')->nullable();
            $table->date('start_date')->nullable();
            $table->date('end_date')->nullable();
            $table->decimal('proposed_budget', 15, 2);
            $table->string('tournament_name')->nullable();
            $table->string('sport')->nullable();
            $table->enum('status', ['pending', 'in_progress', 'approved', 'rejected'])->default('pending');
            $table->string('current_role')->nullable();
            $table->unsignedBigInteger('tournament_id')->nullable();
            $table->json('stakeholders_data')->nullable();
            $table->json('budget_details_data')->nullable();
            $table->text('officer_remarks')->nullable();
            $table->timestamps();

            $table->foreign('original_proposal_id')->references('id')->on('proposals')->onDelete('cascade');
            $table->foreign('officer_id')->references('id')->on('officers')->onDelete('cascade');
            $table->foreign('tournament_id')->references('id')->on('tournaments')->onDelete('set null');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('officer_proposals');
    }
};