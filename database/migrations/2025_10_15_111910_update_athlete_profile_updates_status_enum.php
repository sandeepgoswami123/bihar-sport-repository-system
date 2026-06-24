<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('athlete_profile_updates', function (Blueprint $table) {
            $table->dropColumn('status');
        });
        
        Schema::table('athlete_profile_updates', function (Blueprint $table) {
            $table->enum('status', ['pending', 'approved', 'rejected', 'partial'])->default('pending')->after('pending_changes');
        });
    }

    public function down(): void
    {
        Schema::table('athlete_profile_updates', function (Blueprint $table) {
            $table->dropColumn('status');
        });
        
        Schema::table('athlete_profile_updates', function (Blueprint $table) {
            $table->enum('status', ['pending', 'approved', 'rejected'])->default('pending')->after('pending_changes');
        });
    }
};