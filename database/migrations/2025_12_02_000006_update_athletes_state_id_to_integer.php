<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Check if state_id is already integer type
        $columnType = DB::select("SELECT DATA_TYPE FROM information_schema.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'athletes' AND COLUMN_NAME = 'state_id'");
        if (!empty($columnType) && $columnType[0]->DATA_TYPE === 'bigint') {
            // Already migrated, skip
            return;
        }

        // First, update existing state_id values to match new state IDs
        $stateMapping = [
            'andhra-pradesh' => 1,
            'arunachal-pradesh' => 2,
            'assam' => 3,
            'bihar' => 4,
            'chhattisgarh' => 5,
            'goa' => 6,
            'gujarat' => 7,
            'haryana' => 8,
            'himachal-pradesh' => 9,
            'jharkhand' => 10,
            'karnataka' => 11,
            'kerala' => 12,
            'madhya-pradesh' => 13,
            'maharashtra' => 14,
            'manipur' => 15,
            'meghalaya' => 16,
            'mizoram' => 17,
            'nagaland' => 18,
            'odisha' => 19,
            'punjab' => 20,
            'rajasthan' => 21,
            'sikkim' => 22,
            'tamil-nadu' => 23,
            'telangana' => 24,
            'tripura' => 25,
            'uttar-pradesh' => 26,
            'uttarakhand' => 27,
            'west-bengal' => 28,
            'delhi' => 29,
            'jammu-kashmir' => 30,
            'ladakh' => 31,
            'chandigarh' => 32,
            'dadra-nagar-haveli' => 33,
            'daman-diu' => 34,
            'lakshadweep' => 35,
            'puducherry' => 36,
            'andaman-nicobar' => 37
        ];

        // State name to ID mapping for full names
        $stateNameMapping = [
            'Andhra Pradesh' => 1,
            'Arunachal Pradesh' => 2,
            'Assam' => 3,
            'Bihar' => 4,
            'Chhattisgarh' => 5,
            'Goa' => 6,
            'Gujarat' => 7,
            'Haryana' => 8,
            'Himachal Pradesh' => 9,
            'Jharkhand' => 10,
            'Karnataka' => 11,
            'Kerala' => 12,
            'Madhya Pradesh' => 13,
            'Maharashtra' => 14,
            'Manipur' => 15,
            'Meghalaya' => 16,
            'Mizoram' => 17,
            'Nagaland' => 18,
            'Odisha' => 19,
            'Punjab' => 20,
            'Rajasthan' => 21,
            'Sikkim' => 22,
            'Tamil Nadu' => 23,
            'Telangana' => 24,
            'Tripura' => 25,
            'Uttar Pradesh' => 26,
            'Uttarakhand' => 27,
            'West Bengal' => 28,
            'Delhi' => 29,
            'Jammu & Kashmir' => 30,
            'Ladakh' => 31,
            'Chandigarh' => 32,
            'Dadra & Nagar Haveli' => 33,
            'Daman & Diu' => 34,
            'Lakshadweep' => 35,
            'Puducherry' => 36,
            'Andaman & Nicobar Islands' => 37
        ];

        // Update athletes table - only if state_id is not already numeric
        foreach ($stateMapping as $code => $id) {
            DB::statement("UPDATE athletes SET state_id = ? WHERE state_id = ?", [$id, $code]);
        }
        foreach ($stateNameMapping as $name => $id) {
            DB::statement("UPDATE athletes SET state_id = ? WHERE state_id = ?", [$id, $name]);
        }

        // Update rejected_athletes table if it exists
        if (Schema::hasTable('rejected_athletes')) {
            foreach ($stateMapping as $code => $id) {
                DB::statement("UPDATE rejected_athletes SET state_id = ? WHERE state_id = ?", [$id, $code]);
            }
            foreach ($stateNameMapping as $name => $id) {
                DB::statement("UPDATE rejected_athletes SET state_id = ? WHERE state_id = ?", [$id, $name]);
            }
        }

        // Change column type to integer and add foreign key
        Schema::table('athletes', function (Blueprint $table) {
            $table->unsignedBigInteger('state_id')->nullable()->change();
        });
        
        // Add foreign key constraint if it doesn't exist
        $foreignKeys = DB::select("SELECT CONSTRAINT_NAME FROM information_schema.KEY_COLUMN_USAGE WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'athletes' AND CONSTRAINT_NAME = 'athletes_state_id_foreign'");
        if (empty($foreignKeys)) {
            Schema::table('athletes', function (Blueprint $table) {
                $table->foreign('state_id')->references('id')->on('states')->onDelete('set null');
            });
        }

        if (Schema::hasTable('rejected_athletes')) {
            Schema::table('rejected_athletes', function (Blueprint $table) {
                $table->unsignedBigInteger('state_id')->nullable()->change();
            });
            
            // Add foreign key constraint if it doesn't exist
            $foreignKeys = DB::select("SELECT CONSTRAINT_NAME FROM information_schema.KEY_COLUMN_USAGE WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'rejected_athletes' AND CONSTRAINT_NAME = 'rejected_athletes_state_id_foreign'");
            if (empty($foreignKeys)) {
                Schema::table('rejected_athletes', function (Blueprint $table) {
                    $table->foreign('state_id')->references('id')->on('states')->onDelete('set null');
                });
            }
        }
    }

    public function down(): void
    {
        Schema::table('athletes', function (Blueprint $table) {
            $table->dropForeign(['state_id']);
            $table->string('state_id')->nullable()->change();
        });

        if (Schema::hasTable('rejected_athletes')) {
            Schema::table('rejected_athletes', function (Blueprint $table) {
                $table->dropForeign(['state_id']);
                $table->string('state_id')->nullable()->change();
            });
        }
    }
};