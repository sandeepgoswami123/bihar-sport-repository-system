<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('academy_athletes') && !Schema::hasColumn('academy_athletes', 'transferred_from_academy_id')) {
            Schema::table('academy_athletes', function (Blueprint $table) {
                $table->foreignId('transferred_from_academy_id')->nullable()->after('academy_id')->constrained('academies')->onDelete('set null');
                $table->timestamp('transferred_at')->nullable()->after('status');
                $table->index(['academy_id', 'status']);
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('academy_athletes')) {
            Schema::table('academy_athletes', function (Blueprint $table) {
                $table->dropForeign(['transferred_from_academy_id']);
                $table->dropColumn(['transferred_from_academy_id', 'transferred_at']);
                $table->dropIndex(['academy_id', 'status']);
            });
        }
    }
};
