<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('athletes', function (Blueprint $table) {
            if (!Schema::hasColumn('athletes', 'user_role')) {
                $table->enum('user_role', ['athlete', 'coach', 'scientist', 'manager'])->default('athlete')->after('role');
            }
        });
    }

    public function down(): void
    {
        Schema::table('athletes', function (Blueprint $table) {
            $table->dropColumn('user_role');
        });
    }
};