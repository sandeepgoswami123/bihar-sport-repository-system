<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('aadhaar_otps')) {
            Schema::create('aadhaar_otps', function (Blueprint $table) {
                $table->id();
                $table->string('ref_id')->unique();
                $table->string('aadhaar_number');
                $table->string('mobile_number')->nullable();
                $table->string('otp');
                $table->timestamp('expires_at');
                $table->timestamps();
                
                $table->index(['ref_id', 'expires_at']);
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('aadhaar_otps');
    }
};