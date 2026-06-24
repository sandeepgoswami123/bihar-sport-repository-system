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
        // Convert existing string data to JSON array format
        \DB::table('tournaments')->get()->each(function ($tournament) {
            $ageCategory = $tournament->age_category;
            if ($ageCategory && !is_array(json_decode($ageCategory, true))) {
                \DB::table('tournaments')
                    ->where('id', $tournament->id)
                    ->update(['age_category' => json_encode([$ageCategory])]);
            }
        });
        
        Schema::table('tournaments', function (Blueprint $table) {
            $table->json('age_category')->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('tournaments', function (Blueprint $table) {
            $table->string('age_category')->change();
        });
    }
};
