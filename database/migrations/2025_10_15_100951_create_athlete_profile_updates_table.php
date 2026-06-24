<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('athlete_profile_updates')) {
            Schema::create('athlete_profile_updates', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('athlete_id');
            $table->json('pending_changes');
            $table->enum('status', ['pending', 'approved', 'rejected'])->default('pending');
            $table->unsignedBigInteger('approved_by')->nullable();
            $table->string('approved_by_type')->nullable();
            $table->timestamp('approved_at')->nullable();
            $table->text('rejection_reason')->nullable();
            $table->timestamps();
            
            $table->foreign('athlete_id')->references('id')->on('athletes')->onDelete('cascade');
            $table->index(['athlete_id', 'status']);
        });

        }
    }

    public function down(): void
    {
        Schema::dropIfExists('athlete_profile_updates');
    }
};