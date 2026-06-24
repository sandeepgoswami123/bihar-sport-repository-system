<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('athletes', function (Blueprint $table) {
            if (!Schema::hasColumn('athletes', 'is_rejected')) {
                $table->boolean('is_rejected')->default(false)->after('is_approved');
            }
            if (!Schema::hasColumn('athletes', 'rejected_at')) {
                $table->timestamp('rejected_at')->nullable()->after('approved_at');
            }
        });
    }

    public function down(): void
    {
        Schema::table('athletes', function (Blueprint $table) {
            $table->dropColumn(['is_rejected', 'rejected_at']);
        });
    }
};