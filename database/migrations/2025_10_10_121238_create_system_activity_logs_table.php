<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        if (!Schema::hasTable('system_activity_logs')) {
            Schema::create('system_activity_logs', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id');
            $table->string('user_type'); // super_admin, state_admin, athlete
            $table->string('user_name');
            $table->string('action_type');
            $table->string('entity_type')->nullable();
            $table->unsignedBigInteger('entity_id')->nullable();
            $table->string('entity_name')->nullable();
            $table->text('reason')->nullable();
            $table->string('ip_address')->nullable();
            $table->text('user_agent')->nullable();
            $table->string('status')->default('completed');
            $table->longText('details')->nullable();
            $table->timestamps();
            
            $table->index(['user_type', 'user_id']);
            $table->index(['action_type']);
            $table->index(['created_at']);
        });

        }
    }

    public function down()
    {
        Schema::dropIfExists('system_activity_logs');
    }
};