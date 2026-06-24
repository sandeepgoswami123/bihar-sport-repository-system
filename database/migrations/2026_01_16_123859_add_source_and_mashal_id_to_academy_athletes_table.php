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
        Schema::table('academy_athletes', function (Blueprint $table) {
            $table->string('source')->nullable()->after('status')->comment('mashal or open_trial');
            $table->string('mashal_id')->nullable()->after('source');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('academy_athletes', function (Blueprint $table) {
            $table->dropColumn(['source', 'mashal_id']);
        });
    }
};
