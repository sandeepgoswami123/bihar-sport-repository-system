<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('academy_scientists')) {
            Schema::create('academy_scientists', function (Blueprint $table) {
                $table->id();
                $table->foreignId('academy_id')->constrained('academies')->onDelete('cascade');
                $table->foreignId('transferred_from_academy_id')->nullable()->constrained('academies')->onDelete('set null');
                $table->string('unique_id');
                $table->string('name');
                $table->json('discipline');
                $table->string('category')->nullable();
                $table->enum('gender', ['male', 'female', 'other']);
                $table->string('mobile');
                $table->foreignId('state_id')->constrained('states');
                $table->date('doj');
                $table->date('period_upto');
                $table->enum('academy_type', ['residential', 'non-residential']);
                $table->enum('location_category', ['urban', 'rural', 'others']);
                $table->enum('status', ['active', 'inactive', 'suspended'])->default('active');
                $table->timestamp('transferred_at')->nullable();
                $table->timestamps();
                
                $table->index(['academy_id', 'status']);
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('academy_scientists');
    }
};
