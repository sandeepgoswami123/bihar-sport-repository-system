<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Check if foreign key exists
        $foreignKeyExists = DB::select(
            "SELECT CONSTRAINT_NAME FROM INFORMATION_SCHEMA.KEY_COLUMN_USAGE 
             WHERE TABLE_SCHEMA = ? AND TABLE_NAME = 'athletes' AND COLUMN_NAME = 'approved_by' 
             AND CONSTRAINT_NAME LIKE '%foreign%'",
            [config('database.connections.mysql.database')]
        );
        
        Schema::table('athletes', function (Blueprint $table) use ($foreignKeyExists) {
            // Drop the existing foreign key constraint if it exists
            if (!empty($foreignKeyExists)) {
                $table->dropForeign(['approved_by']);
            }
            
            // Make approved_by nullable and remove the constraint
            $table->unsignedBigInteger('approved_by')->nullable()->change();
        });
    }

    public function down(): void
    {
        Schema::table('athletes', function (Blueprint $table) {
            // Restore the foreign key constraint
            $table->foreign('approved_by')->references('id')->on('athletes')->onDelete('set null');
        });
    }
};