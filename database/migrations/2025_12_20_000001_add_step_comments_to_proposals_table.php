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
        Schema::table('proposals', function (Blueprint $table) {
            $table->text('step1_comments')->nullable()->after('budget_comments');
            $table->text('step2_comments')->nullable()->after('step1_comments');
            $table->text('step3_comments')->nullable()->after('step2_comments');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('proposals', function (Blueprint $table) {
            $table->dropColumn(['step1_comments', 'step2_comments', 'step3_comments']);
        });
    }
};