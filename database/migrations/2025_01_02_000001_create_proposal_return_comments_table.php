<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('proposal_return_comments', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('proposal_id');
            $table->unsignedBigInteger('officer_id');
            $table->integer('step_number');
            $table->text('comments');
            $table->timestamp('returned_at');
            $table->timestamps();
            
            $table->index('proposal_id');
            $table->index('officer_id');
        });
    }

    public function down()
    {
        Schema::dropIfExists('proposal_return_comments');
    }
};