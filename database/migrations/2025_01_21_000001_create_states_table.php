<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('states', function (Blueprint $table) {
            $table->id();
            $table->string('code')->unique();
            $table->string('name');
            $table->timestamps();
        });

        // Insert all states
        DB::table('states')->insert([
            ['code' => 'andhra-pradesh', 'name' => 'Andhra Pradesh'],
            ['code' => 'arunachal-pradesh', 'name' => 'Arunachal Pradesh'],
            ['code' => 'assam', 'name' => 'Assam'],
            ['code' => 'bihar', 'name' => 'Bihar'],
            ['code' => 'chhattisgarh', 'name' => 'Chhattisgarh'],
            ['code' => 'goa', 'name' => 'Goa'],
            ['code' => 'gujarat', 'name' => 'Gujarat'],
            ['code' => 'haryana', 'name' => 'Haryana'],
            ['code' => 'himachal-pradesh', 'name' => 'Himachal Pradesh'],
            ['code' => 'jharkhand', 'name' => 'Jharkhand'],
            ['code' => 'karnataka', 'name' => 'Karnataka'],
            ['code' => 'kerala', 'name' => 'Kerala'],
            ['code' => 'madhya-pradesh', 'name' => 'Madhya Pradesh'],
            ['code' => 'maharashtra', 'name' => 'Maharashtra'],
            ['code' => 'manipur', 'name' => 'Manipur'],
            ['code' => 'meghalaya', 'name' => 'Meghalaya'],
            ['code' => 'mizoram', 'name' => 'Mizoram'],
            ['code' => 'nagaland', 'name' => 'Nagaland'],
            ['code' => 'odisha', 'name' => 'Odisha'],
            ['code' => 'punjab', 'name' => 'Punjab'],
            ['code' => 'rajasthan', 'name' => 'Rajasthan'],
            ['code' => 'sikkim', 'name' => 'Sikkim'],
            ['code' => 'tamil-nadu', 'name' => 'Tamil Nadu'],
            ['code' => 'telangana', 'name' => 'Telangana'],
            ['code' => 'tripura', 'name' => 'Tripura'],
            ['code' => 'uttar-pradesh', 'name' => 'Uttar Pradesh'],
            ['code' => 'uttarakhand', 'name' => 'Uttarakhand'],
            ['code' => 'west-bengal', 'name' => 'West Bengal'],
            ['code' => 'delhi', 'name' => 'Delhi'],
            ['code' => 'jammu-kashmir', 'name' => 'Jammu & Kashmir'],
            ['code' => 'ladakh', 'name' => 'Ladakh'],
            ['code' => 'chandigarh', 'name' => 'Chandigarh'],
            ['code' => 'dadra-nagar-haveli', 'name' => 'Dadra & Nagar Haveli'],
            ['code' => 'daman-diu', 'name' => 'Daman & Diu'],
            ['code' => 'lakshadweep', 'name' => 'Lakshadweep'],
            ['code' => 'puducherry', 'name' => 'Puducherry'],
            ['code' => 'andaman-nicobar', 'name' => 'Andaman & Nicobar Islands']
        ]);
    }

    public function down(): void
    {
        Schema::dropIfExists('states');
    }
};