<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('super_admin_logs')) {
            Schema::create('super_admin_logs', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('super_admin_id');
            $table->string('action'); // create, edit, delete, approve, register, enable, disable
            $table->string('entity_type'); // state_admin, athlete, role, permission, etc.
            $table->unsignedBigInteger('entity_id')->nullable();
            $table->string('entity_name')->nullable();
            $table->text('reason')->nullable();
            $table->string('status')->default('completed'); // completed, failed
            $table->json('details')->nullable(); // additional action details
            $table->timestamps();

            $table->foreign('super_admin_id')->references('id')->on('super_admins')->onDelete('cascade');
            $table->index(['super_admin_id', 'created_at']);
            $table->index(['action', 'entity_type']);
        });

        }
    }

    public function down(): void
    {
        Schema::dropIfExists('super_admin_logs');
    }
};