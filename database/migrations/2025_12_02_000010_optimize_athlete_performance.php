<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Helper function to check if index exists
        $indexExists = function($table, $indexName) {
            $result = DB::select("SELECT COUNT(*) as count FROM information_schema.STATISTICS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = ? AND INDEX_NAME = ?", [$table, $indexName]);
            return $result[0]->count > 0;
        };

        // Athletes table indexes
        if (!$indexExists('athletes', 'idx_athlete_rejected_state')) {
            Schema::table('athletes', function (Blueprint $table) {
                $table->index(['is_rejected', 'state_id'], 'idx_athlete_rejected_state');
            });
        }
        if (!$indexExists('athletes', 'idx_athlete_approval_kyc')) {
            Schema::table('athletes', function (Blueprint $table) {
                $table->index(['is_approved', 'aadhaar_status'], 'idx_athlete_approval_kyc');
            });
        }
        if (!$indexExists('athletes', 'idx_athlete_created_state')) {
            Schema::table('athletes', function (Blueprint $table) {
                $table->index(['created_at', 'state_id'], 'idx_athlete_created_state');
            });
        }
        if (!$indexExists('athletes', 'idx_athlete_email')) {
            Schema::table('athletes', function (Blueprint $table) {
                $table->index(['email'], 'idx_athlete_email');
            });
        }
        if (!$indexExists('athletes', 'idx_athlete_name')) {
            Schema::table('athletes', function (Blueprint $table) {
                $table->index(['name'], 'idx_athlete_name');
            });
        }
        if (!$indexExists('athletes', 'idx_athlete_kyc_approval')) {
            Schema::table('athletes', function (Blueprint $table) {
                $table->index(['aadhaar_status', 'is_approved'], 'idx_athlete_kyc_approval');
            });
        }
        if (!$indexExists('athletes', 'idx_athlete_source')) {
            Schema::table('athletes', function (Blueprint $table) {
                $table->index(['source'], 'idx_athlete_source');
            });
        }

        // Other tables
        if (Schema::hasTable('rejected_athletes') && !$indexExists('rejected_athletes', 'idx_rejected_date_state')) {
            Schema::table('rejected_athletes', function (Blueprint $table) {
                $table->index(['rejected_at', 'state_id'], 'idx_rejected_date_state');
            });
        }

        if (!$indexExists('super_admin_logs', 'idx_super_logs_date_action')) {
            Schema::table('super_admin_logs', function (Blueprint $table) {
                $table->index(['created_at', 'action'], 'idx_super_logs_date_action');
            });
        }

        if (!$indexExists('state_admin_logs', 'idx_state_logs_date_action')) {
            Schema::table('state_admin_logs', function (Blueprint $table) {
                $table->index(['created_at', 'action'], 'idx_state_logs_date_action');
            });
        }

        if (!$indexExists('athlete_logs', 'idx_athlete_logs_date_user')) {
            Schema::table('athlete_logs', function (Blueprint $table) {
                $table->index(['created_at', 'user_id'], 'idx_athlete_logs_date_user');
            });
        }
    }

    public function down(): void
    {
        Schema::table('athletes', function (Blueprint $table) {
            $table->dropIndex('idx_athlete_rejected_state');
            $table->dropIndex('idx_athlete_approval_kyc');
            $table->dropIndex('idx_athlete_created_state');
            $table->dropIndex('idx_athlete_email');
            $table->dropIndex('idx_athlete_name');
            $table->dropIndex('idx_athlete_kyc_approval');
            $table->dropIndex('idx_athlete_source');
        });

        Schema::table('rejected_athletes', function (Blueprint $table) {
            $table->dropIndex('idx_rejected_date_state');
        });

        Schema::table('super_admin_logs', function (Blueprint $table) {
            $table->dropIndex('idx_super_logs_date_action');
        });

        Schema::table('state_admin_logs', function (Blueprint $table) {
            $table->dropIndex('idx_state_logs_date_action');
        });

        Schema::table('athlete_logs', function (Blueprint $table) {
            $table->dropIndex('idx_athlete_logs_date_user');
        });
    }
};