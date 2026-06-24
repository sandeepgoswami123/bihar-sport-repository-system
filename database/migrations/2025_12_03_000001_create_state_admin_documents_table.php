<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('state_admin_documents')) {
            Schema::create('state_admin_documents', function (Blueprint $table) {
                $table->id();
                $table->foreignId('state_admin_id')->constrained('state_admins')->onDelete('cascade');
                $table->string('document_type'); // aadhaar, pan, certificate, license, other
                $table->string('file_name');
                $table->string('file_path');
                $table->string('file_size')->nullable();
                $table->string('mime_type')->nullable();
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('state_admin_documents');
    }
};