<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('state_admins', function (Blueprint $table) {
            if (!Schema::hasColumn('state_admins', 'is_suspended')) {
                $table->boolean('is_suspended')->default(false)->after('status');
            }
        });
    }

    public function down(): void
    {
        Schema::table('state_admins', function (Blueprint $table) {
            $table->dropColumn('is_suspended');
        });
    }
};