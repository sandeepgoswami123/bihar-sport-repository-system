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
        // Modify aadhaar_number column in athletes table to accommodate encrypted data
        Schema::table('athletes', function (Blueprint $table) {
            $table->text('aadhaar_number')->nullable()->change();
        });
        
        // Modify aadhaar_number column in rejected_athletes table
        Schema::table('rejected_athletes', function (Blueprint $table) {
            $table->text('aadhaar_number')->nullable()->change();
        });
        
        // Modify aadhaar_number column in aadhaar_otps table if it exists
        if (Schema::hasTable('aadhaar_otps')) {
            Schema::table('aadhaar_otps', function (Blueprint $table) {
                $table->text('aadhaar_number')->change();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Revert aadhaar_number column back to string(12) in athletes table
        Schema::table('athletes', function (Blueprint $table) {
            $table->string('aadhaar_number', 12)->nullable()->change();
        });
        
        // Revert aadhaar_number column in rejected_athletes table
        Schema::table('rejected_athletes', function (Blueprint $table) {
            $table->string('aadhaar_number')->nullable()->change();
        });
        
        // Revert aadhaar_number column in aadhaar_otps table if it exists
        if (Schema::hasTable('aadhaar_otps')) {
            Schema::table('aadhaar_otps', function (Blueprint $table) {
                $table->string('aadhaar_number')->change();
            });
        }
    }
};
