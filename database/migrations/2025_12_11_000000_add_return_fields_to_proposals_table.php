<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('proposals', function (Blueprint $table) {
            // Update status enum to include 'return'
            $table->enum('status', ['pending', 'in_progress', 'approved', 'rejected', 'return'])->default('pending')->change();
            
            // Add return related fields
            $table->text('return_comments')->nullable();
            $table->unsignedBigInteger('returned_by')->nullable();
            $table->timestamp('returned_at')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('proposals', function (Blueprint $table) {
            // Revert status enum
            $table->enum('status', ['pending', 'in_progress', 'approved', 'rejected'])->default('pending')->change();
            
            // Drop return related fields
            $table->dropColumn(['return_comments', 'returned_by', 'returned_at']);
        });
    }
};