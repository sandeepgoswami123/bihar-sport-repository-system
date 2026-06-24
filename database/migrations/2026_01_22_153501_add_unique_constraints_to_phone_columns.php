<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Add unique constraints to phone columns
        $tables = ['athletes', 'state_admins', 'super_admins', 'academies', 'officers'];
        
        foreach ($tables as $table) {
            if (Schema::hasTable($table) && Schema::hasColumn($table, 'phone')) {
                Schema::table($table, function (Blueprint $table) {
                    $table->unique('phone');
                });
            }
        }
        
        // Add unique constraints to mobile columns in academy tables
        $academyTables = ['academy_athletes', 'academy_coaches', 'academy_scientists'];
        
        foreach ($academyTables as $table) {
            if (Schema::hasTable($table) && Schema::hasColumn($table, 'mobile')) {
                Schema::table($table, function (Blueprint $table) {
                    $table->unique('mobile');
                });
            }
        }
    }

    public function down(): void
    {
        // Remove unique constraints from phone columns
        $tables = ['athletes', 'state_admins', 'super_admins', 'academies', 'officers'];
        
        foreach ($tables as $table) {
            if (Schema::hasTable($table) && Schema::hasColumn($table, 'phone')) {
                Schema::table($table, function (Blueprint $table) {
                    $table->dropUnique([$table . '_phone_unique']);
                });
            }
        }
        
        // Remove unique constraints from mobile columns in academy tables
        $academyTables = ['academy_athletes', 'academy_coaches', 'academy_scientists'];
        
        foreach ($academyTables as $table) {
            if (Schema::hasTable($table) && Schema::hasColumn($table, 'mobile')) {
                Schema::table($table, function (Blueprint $table) {
                    $table->dropUnique([$table . '_mobile_unique']);
                });
            }
        }
    }
};