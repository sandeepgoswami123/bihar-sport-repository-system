<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('athletes')) {
            Schema::create('athletes', function (Blueprint $table) {
                $table->id();
                $table->foreignId('state_admin_id')->nullable()->constrained('state_admins')->onDelete('set null');
                $table->string('name');
                $table->string('email')->unique();
                $table->timestamp('email_verified_at')->nullable();
                $table->string('password');
                $table->string('google_id')->nullable();
                $table->string('phone')->nullable();
                $table->string('unique_id')->unique();
                $table->enum('role', ['athlete', 'state-admin', 'super-admin'])->default('athlete');
                $table->string('state_id')->nullable();
                $table->date('dob')->nullable();
                $table->string('father_name')->nullable();
                $table->enum('gender', ['male', 'female', 'other'])->nullable();
                $table->string('blood_group')->nullable();
                $table->text('bio')->nullable();
                $table->string('photo')->nullable();
                $table->json('address')->nullable();
                $table->json('documents')->nullable();
                $table->json('sports')->nullable();
                $table->string('aadhaar_number', 12)->nullable();
                $table->string('aadhaar_ref')->nullable();
                $table->enum('aadhaar_status', ['pending', 'otp_generated', 'verified', 'failed'])->default('pending');
                $table->boolean('is_approved')->default(false);
                $table->unsignedBigInteger('approved_by')->nullable();
                $table->timestamp('approved_at')->nullable();
                $table->enum('status', ['active', 'inactive', 'suspended'])->default('active');
                $table->enum('source', ['manual', 'google', 'excel'])->default('manual');
                $table->timestamp('imported_at')->nullable();
                $table->rememberToken();
                $table->timestamps();

                $table->index(['state_id', 'aadhaar_status']);
                $table->index(['role', 'status']);
                $table->foreign('approved_by')->references('id')->on('athletes')->onDelete('set null');
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('athletes');
    }
};