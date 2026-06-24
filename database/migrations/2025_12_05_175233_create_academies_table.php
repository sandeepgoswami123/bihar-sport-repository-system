<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('academies')) {
            Schema::create('academies', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('phone', 20);
            $table->string('logo')->nullable();
            $table->unsignedBigInteger('state_id');
            $table->string('district');
            $table->json('sports_list');
            $table->string('email')->unique();
            $table->timestamp('email_verified_at')->nullable();
            $table->string('password');
            $table->string('unique_id')->unique();
            $table->enum('status', ['active', 'inactive'])->default('active');
            $table->timestamps();
            
            $table->foreign('state_id')->references('id')->on('states')->onDelete('cascade');
            $table->index(['state_id', 'district']);
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('academies');
    }
};