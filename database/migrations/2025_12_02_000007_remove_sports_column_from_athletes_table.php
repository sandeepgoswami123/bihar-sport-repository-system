<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasColumn('athletes', 'sports')) {
            Schema::table('athletes', function (Blueprint $table) {
                $table->dropColumn('sports');
            });
        }
    }

    public function down(): void
    {
        Schema::table('athletes', function (Blueprint $table) {
            $table->json('sports')->nullable();
        });
    }
};