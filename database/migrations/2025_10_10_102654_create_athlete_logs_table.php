<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('athlete_logs')) {
            Schema::create('athlete_logs', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('athlete_id');
            $table->string('action'); // 'enabled' or 'disabled'
            $table->text('reason');
            $table->string('admin_type'); // 'super_admin' or 'state_admin'
            $table->unsignedBigInteger('admin_id');
            $table->string('admin_name');
            $table->timestamps();

            $table->foreign('athlete_id')->references('id')->on('athletes')->onDelete('cascade');
            $table->index(['athlete_id', 'created_at']);
        });

        }
    }

    public function down(): void
    {
        Schema::dropIfExists('athlete_logs');
    }
};