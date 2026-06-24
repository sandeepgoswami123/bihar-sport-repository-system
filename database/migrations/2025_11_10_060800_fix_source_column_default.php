<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Update any existing null source values to 'manual'
        DB::table('athletes')->whereNull('source')->update(['source' => 'manual']);
        
        // Ensure the column has proper default
        Schema::table('athletes', function (Blueprint $table) {
            $table->enum('source', ['manual', 'google', 'excel'])->default('manual')->change();
        });
    }

    public function down(): void
    {
        Schema::table('athletes', function (Blueprint $table) {
            $table->enum('source', ['manual', 'google', 'excel'])->nullable()->change();
        });
    }
};