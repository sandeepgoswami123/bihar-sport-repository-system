<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        // Super Admin Logs - only create if doesn't exist
        if (!Schema::hasTable('super_admin_logs')) {
            Schema::create('super_admin_logs', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('user_id');
                $table->string('action'); // create, update, delete, login, logout, enable, disable
                $table->string('target_entity')->nullable(); // state_admin, athlete, role, etc.
                $table->unsignedBigInteger('target_id')->nullable();
                $table->text('description')->nullable();
                $table->json('old_values')->nullable();
                $table->json('new_values')->nullable();
                $table->string('ip_address')->nullable();
                $table->string('user_agent')->nullable();
                $table->timestamps();
                
                $table->index(['user_id', 'action', 'created_at']);
            });
        }

        // State Admin Logs - only create if doesn't exist
        if (!Schema::hasTable('state_admin_logs')) {
            Schema::create('state_admin_logs', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('user_id');
                $table->string('action');
                $table->string('target_entity')->nullable();
                $table->unsignedBigInteger('target_id')->nullable();
                $table->text('description')->nullable();
                $table->json('old_values')->nullable();
                $table->json('new_values')->nullable();
                $table->string('ip_address')->nullable();
                $table->string('user_agent')->nullable();
                $table->timestamps();
                
                $table->index(['user_id', 'action', 'created_at']);
            });
        }

        // Athlete Logs - only create if doesn't exist
        if (!Schema::hasTable('athlete_logs')) {
            Schema::create('athlete_logs', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('user_id');
                $table->string('action');
                $table->string('target_entity')->nullable();
                $table->unsignedBigInteger('target_id')->nullable();
                $table->text('description')->nullable();
                $table->json('old_values')->nullable();
                $table->json('new_values')->nullable();
                $table->string('ip_address')->nullable();
                $table->string('user_agent')->nullable();
                $table->timestamps();
                
                $table->index(['user_id', 'action', 'created_at']);
            });
        }

        // System Activity Logs (Centralized) - only create if doesn't exist
        if (!Schema::hasTable('system_activity_logs')) {
            Schema::create('system_activity_logs', function (Blueprint $table) {
                $table->id();
                $table->string('user_type'); // super_admin, state_admin, athlete
                $table->unsignedBigInteger('user_id');
                $table->string('user_name');
                $table->string('action');
                $table->string('target_entity')->nullable();
                $table->unsignedBigInteger('target_id')->nullable();
                $table->text('description')->nullable();
                $table->string('ip_address')->nullable();
                $table->timestamps();
                
                $table->index(['user_type', 'action', 'created_at']);
                $table->index(['user_id', 'user_type']);
            });
        }
    }

    public function down()
    {
        Schema::dropIfExists('system_activity_logs');
        Schema::dropIfExists('athlete_logs');
        Schema::dropIfExists('state_admin_logs');
        Schema::dropIfExists('super_admin_logs');
    }
};