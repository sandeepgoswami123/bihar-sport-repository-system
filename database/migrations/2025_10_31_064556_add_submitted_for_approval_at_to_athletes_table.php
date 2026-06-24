<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('athletes', function (Blueprint $table) {
            $table->timestamp('submitted_for_approval_at')->nullable()->after('aadhaar_status');
        });
    }

    public function down()
    {
        Schema::table('athletes', function (Blueprint $table) {
            $table->dropColumn('submitted_for_approval_at');
        });
    }
};