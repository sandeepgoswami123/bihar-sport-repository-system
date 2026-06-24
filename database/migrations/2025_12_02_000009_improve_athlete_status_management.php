<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Add index for better performance on status queries
        $indexExists = DB::select("SELECT COUNT(*) as count FROM information_schema.STATISTICS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'athletes' AND INDEX_NAME = 'idx_athlete_status_suspension'");
        if ($indexExists[0]->count == 0) {
            Schema::table('athletes', function (Blueprint $table) {
                $table->index(['status', 'is_suspended'], 'idx_athlete_status_suspension');
            });
        }
        
        // Update any existing data where status logic might be inconsistent
        // This ensures that suspended athletes have proper status
        DB::statement("
            UPDATE athletes 
            SET status = 'active' 
            WHERE is_suspended = true 
            AND status IS NULL
        ");
        
        // Ensure all athletes have a proper status
        DB::statement("
            UPDATE athletes 
            SET status = 'active' 
            WHERE status IS NULL
        ");
    }

    public function down(): void
    {
        Schema::table('athletes', function (Blueprint $table) {
            $table->dropIndex('idx_athlete_status_suspension');
        });
    }
};