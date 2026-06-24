<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('super_admin_logs', function (Blueprint $table) {
            if (!Schema::hasColumn('super_admin_logs', 'reason')) {
                $table->text('reason')->nullable()->after('description');
            }
        });

        Schema::table('state_admin_logs', function (Blueprint $table) {
            if (!Schema::hasColumn('state_admin_logs', 'reason')) {
                $table->text('reason')->nullable()->after('description');
            }
        });

        Schema::table('athlete_logs', function (Blueprint $table) {
            if (!Schema::hasColumn('athlete_logs', 'reason')) {
                $table->text('reason')->nullable()->after('description');
            }
        });
    }

    public function down()
    {
        Schema::table('super_admin_logs', function (Blueprint $table) {
            $table->dropColumn('reason');
        });

        Schema::table('state_admin_logs', function (Blueprint $table) {
            $table->dropColumn('reason');
        });

        Schema::table('athlete_logs', function (Blueprint $table) {
            $table->dropColumn('reason');
        });
    }
};