<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('athletes', function (Blueprint $table) {
            if (!Schema::hasColumn('athletes', 'aadhaar_data')) {
                $table->json('aadhaar_data')->nullable()->after('aadhaar_status');
            }
            if (!Schema::hasColumn('athletes', 'aadhaar_photo')) {
                $table->text('aadhaar_photo')->nullable()->after('aadhaar_data');
            }
        });
    }

    public function down(): void
    {
        Schema::table('athletes', function (Blueprint $table) {
            $table->dropColumn(['aadhaar_data', 'aadhaar_photo']);
        });
    }
};