<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        if (!Schema::hasTable('password_resets')) {
            Schema::create('password_resets', function (Blueprint $table) {
                $table->id();
                $table->string('email');
                $table->string('token');
                $table->enum('user_type', ['super_admin', 'state_admin', 'athlete']);
                $table->timestamp('created_at')->nullable();
                
                $table->index(['email', 'user_type']);
            });
        }
    }

    public function down()
    {
        Schema::dropIfExists('password_resets');
    }
};