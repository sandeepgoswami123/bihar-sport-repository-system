<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('rejected_athletes', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email');
            $table->string('phone')->nullable();
            $table->string('aadhaar_number')->nullable();
            $table->json('aadhaar_data')->nullable();
            $table->string('state_id')->nullable();
            $table->enum('source', ['manual', 'google', 'excel'])->default('manual');
            $table->json('documents')->nullable();
            $table->timestamp('rejected_at');
            $table->unsignedBigInteger('rejected_by')->nullable();
            $table->text('rejection_reason')->nullable();
            $table->timestamp('original_created_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('rejected_athletes');
    }
};