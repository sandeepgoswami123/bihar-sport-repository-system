<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        if (!Schema::hasTable('contact_change_requests')) {
            Schema::create('contact_change_requests', function (Blueprint $table) {
            $table->id();
            $table->string('user_type'); // athlete, state_admin
            $table->unsignedBigInteger('user_id');
            $table->enum('field_type', ['email', 'phone']);
            $table->string('old_value')->nullable();
            $table->string('new_value');
            $table->string('otp', 6);
            $table->timestamp('otp_expires_at');
            $table->boolean('otp_verified')->default(false);
            $table->enum('status', ['pending', 'verified', 'expired', 'cancelled'])->default('pending');
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->timestamp('verified_at')->nullable();
            $table->timestamps();
            
            $table->index(['user_type', 'user_id', 'field_type']);
            $table->index(['status', 'otp_expires_at']);
            });
        }
    }

    public function down()
    {
        Schema::dropIfExists('contact_change_requests');
    }
};