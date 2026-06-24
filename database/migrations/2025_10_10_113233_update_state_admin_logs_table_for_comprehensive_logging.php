<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('state_admin_logs', function (Blueprint $table) {
            if (!Schema::hasColumn('state_admin_logs', 'entity_type')) {
                $table->string('entity_type')->default('state_admin')->after('action');
            }
            if (!Schema::hasColumn('state_admin_logs', 'entity_id')) {
                $table->unsignedBigInteger('entity_id')->nullable()->after('entity_type');
            }
            if (!Schema::hasColumn('state_admin_logs', 'entity_name')) {
                $table->string('entity_name')->nullable()->after('entity_id');
            }
            if (!Schema::hasColumn('state_admin_logs', 'admin_type')) {
                $table->string('admin_type')->default('super_admin')->after('description');
            }
            if (!Schema::hasColumn('state_admin_logs', 'admin_id')) {
                $table->unsignedBigInteger('admin_id')->after('admin_type');
            }
            if (!Schema::hasColumn('state_admin_logs', 'admin_name')) {
                $table->string('admin_name')->after('admin_id');
            }
            if (!Schema::hasColumn('state_admin_logs', 'status')) {
                $table->string('status')->default('completed')->after('admin_name');
            }
            if (!Schema::hasColumn('state_admin_logs', 'details')) {
                $table->json('details')->nullable()->after('status');
            }
            
            if (Schema::hasColumn('state_admin_logs', 'previous_status')) {
                $table->dropColumn(['previous_status', 'new_status']);
            }
            if (Schema::hasColumn('state_admin_logs', 'super_admin_id')) {
                $table->dropForeign(['super_admin_id']);
                $table->dropColumn('super_admin_id');
            }
        });
    }

    public function down(): void
    {
        Schema::table('state_admin_logs', function (Blueprint $table) {
            $table->dropColumn(['entity_type', 'entity_id', 'entity_name', 'admin_type', 'admin_id', 'admin_name', 'status', 'details']);
            $table->string('previous_status')->after('reason');
            $table->string('new_status')->after('previous_status');
            $table->unsignedBigInteger('super_admin_id')->after('state_admin_id');
            $table->foreign('super_admin_id')->references('id')->on('super_admins')->onDelete('cascade');
            $table->dropIndex(['action', 'entity_type']);
        });
    }
};