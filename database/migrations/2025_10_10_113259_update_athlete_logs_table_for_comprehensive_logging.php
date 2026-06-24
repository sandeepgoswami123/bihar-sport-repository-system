<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('athlete_logs', function (Blueprint $table) {
            if (!Schema::hasColumn('athlete_logs', 'entity_type')) {
                $table->string('entity_type')->default('athlete')->after('action');
            }
            if (!Schema::hasColumn('athlete_logs', 'entity_id')) {
                $table->unsignedBigInteger('entity_id')->nullable()->after('entity_type');
            }
            if (!Schema::hasColumn('athlete_logs', 'entity_name')) {
                $table->string('entity_name')->nullable()->after('entity_id');
            }
            if (!Schema::hasColumn('athlete_logs', 'status')) {
                $table->string('status')->default('completed')->after('description');
            }
            if (!Schema::hasColumn('athlete_logs', 'details')) {
                $table->json('details')->nullable()->after('status');
            }
        });
    }

    public function down(): void
    {
        Schema::table('athlete_logs', function (Blueprint $table) {
            $table->dropColumn(['entity_type', 'entity_id', 'entity_name', 'status', 'details']);
            $table->dropIndex(['action', 'entity_type']);
        });
    }
};