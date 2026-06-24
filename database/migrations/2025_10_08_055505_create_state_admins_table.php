<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('state_admins')) {
            Schema::create('state_admins', function (Blueprint $table) {
                $table->id();
                $table->foreignId('super_admin_id')->constrained('super_admins')->onDelete('cascade');
                $table->string('name');
                $table->string('email')->unique();
                $table->timestamp('email_verified_at')->nullable();
                $table->string('password');
                $table->string('phone')->nullable();
                $table->string('state_id');
                $table->string('unique_id')->unique();
                $table->string('state_logo')->nullable();
                $table->json('documents')->nullable();
                $table->enum('status', ['active', 'inactive', 'suspended'])->default('active');
                $table->rememberToken();
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('state_admins');
    }
};