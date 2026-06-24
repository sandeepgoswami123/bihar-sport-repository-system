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
        Schema::create('tournaments', function (Blueprint $table) {
            $table->id();
            $table->string('unique_id')->unique();
            $table->foreignId('state_admin_id')->constrained('state_admins')->onDelete('cascade');
            $table->enum('tournament_type', ['national', 'international']);
            $table->string('name');
            $table->string('edition')->nullable();
            $table->year('year');
            $table->string('sports');
            $table->string('category');
            $table->string('age_category');
            $table->date('start_date');
            $table->date('end_date');
            $table->string('country');
            $table->string('state');
            $table->string('city');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tournaments');
    }
};
