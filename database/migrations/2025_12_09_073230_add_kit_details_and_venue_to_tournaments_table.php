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
        Schema::table('tournaments', function (Blueprint $table) {
            if (!Schema::hasColumn('tournaments', 'kit_details')) {
                $table->json('kit_details')->nullable()->after('city')->comment('Kit and equipment details for tournament');
            }
            if (!Schema::hasColumn('tournaments', 'venue')) {
                $table->string('venue')->nullable()->after('city')->comment('Tournament venue/stadium name');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('tournaments', function (Blueprint $table) {
            $table->dropColumn(['kit_details', 'venue']);
        });
    }
};
