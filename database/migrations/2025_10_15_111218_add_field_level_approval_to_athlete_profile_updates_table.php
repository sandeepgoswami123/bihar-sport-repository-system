<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('athlete_profile_updates', function (Blueprint $table) {
            if (!Schema::hasColumn('athlete_profile_updates', 'approved_fields')) {
                $table->json('approved_fields')->nullable()->after('pending_changes');
            }
            if (!Schema::hasColumn('athlete_profile_updates', 'rejected_fields')) {
                $table->json('rejected_fields')->nullable()->after('approved_fields');
            }
        });
    }

    public function down(): void
    {
        Schema::table('athlete_profile_updates', function (Blueprint $table) {
            $table->dropColumn(['approved_fields', 'rejected_fields']);
        });
    }
};