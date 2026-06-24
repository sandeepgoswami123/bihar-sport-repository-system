<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Update the enum to include 'manager'
        DB::statement("ALTER TABLE athletes MODIFY COLUMN user_role ENUM('athlete', 'coach', 'scientist', 'manager') DEFAULT 'athlete'");
    }

    public function down(): void
    {
        // Revert back to original enum (remove 'manager')
        DB::statement("ALTER TABLE athletes MODIFY COLUMN user_role ENUM('athlete', 'coach', 'scientist') DEFAULT 'athlete'");
    }
};