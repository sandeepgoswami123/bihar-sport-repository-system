<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        if (!Schema::hasTable('state_admin_logs')) {
            Schema::create('state_admin_logs', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('state_admin_id');
            $table->unsignedBigInteger('super_admin_id');
            $table->string('action'); // 'enabled' or 'disabled'
            $table->text('reason');
            $table->string('previous_status');
            $table->string('new_status');
            $table->timestamps();
            
            $table->foreign('state_admin_id')->references('id')->on('state_admins')->onDelete('cascade');
            $table->foreign('super_admin_id')->references('id')->on('super_admins')->onDelete('cascade');
            $table->index(['state_admin_id', 'created_at']);
        });

        }
    }

    public function down()
    {
        Schema::dropIfExists('state_admin_logs');
    }
};