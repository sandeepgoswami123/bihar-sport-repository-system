<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('officer_proposals', function (Blueprint $table) {
            $table->longText('admin_session_content')->nullable()->after('officer_remarks');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('officer_proposals', function (Blueprint $table) {
            $table->dropColumn('admin_session_content');
        });
    }
};