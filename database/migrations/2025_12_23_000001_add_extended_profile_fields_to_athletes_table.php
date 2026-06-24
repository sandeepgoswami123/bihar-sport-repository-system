<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('athletes', function (Blueprint $table) {
            // Physical measurements
            $table->decimal('height', 5, 2)->nullable()->comment('Height in cm');
            $table->decimal('weight', 5, 2)->nullable()->comment('Weight in kg');
            
            // Education details
            $table->json('education')->nullable()->comment('Education qualifications');
            
            // Medical history
            $table->json('medical_history')->nullable()->comment('Medical conditions and history');
            
            // Kit details
            $table->json('kit_details')->nullable()->comment('Sports kit and equipment details');
            
            // Bank information
            $table->json('bank_info')->nullable()->comment('Bank account details');
            
            // Languages
            $table->json('languages')->nullable()->comment('Known languages');
            
            // Success story
            $table->text('success_story')->nullable()->comment('Athlete success story');
            
            // ID proof details
            // $table->json('id_proof')->nullable()->comment('Additional ID proof documents');
            
            // Achievements
            $table->json('achievements')->nullable()->comment('Sports achievements and awards');
            
            // Academy details (foreign key to academies table)
            $table->foreignId('academy_id')->nullable()->constrained('academies')->onDelete('set null');
            
            // Coach details (foreign key to athletes table with coach role)
            $table->foreignId('coach_id')->nullable()->constrained('athletes')->onDelete('set null');
        });
    }

    public function down(): void
    {
        Schema::table('athletes', function (Blueprint $table) {
            $table->dropForeign(['academy_id']);
            $table->dropForeign(['coach_id']);
            $table->dropColumn([
                'height', 'weight', 'education', 'medical_history', 
                'kit_details', 'bank_info', 'languages', 'success_story', 
                'achievements', 'academy_id', 'coach_id'
            ]);
        });
    }
};