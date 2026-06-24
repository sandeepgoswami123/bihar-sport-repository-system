<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Create federations table
        if (!Schema::hasTable('federations')) {
            Schema::create('federations', function (Blueprint $table) {
                $table->id();
                $table->string('name');
                $table->string('code', 20);
                $table->timestamps();
            });
        }

        // Insert federation data
        $federations = [
            ['id' => 1, 'name' => 'All India Chess Federation', 'code' => 'AICF'],
            ['id' => 2, 'name' => 'All India Football Federation', 'code' => 'AIFF'],
            ['id' => 3, 'name' => 'All India Sports Council of the Deaf', 'code' => 'AISCD'],
            ['id' => 4, 'name' => 'All India Tennis Association', 'code' => 'AITA'],
            ['id' => 5, 'name' => 'Amateur Baseball Federation of India', 'code' => 'ABFI'],
            ['id' => 6, 'name' => 'Amateur Kabaddi Federation of India', 'code' => 'AKFI'],
            ['id' => 7, 'name' => 'Amateur Soft Tennis Federation of India', 'code' => 'ASTFI'],
            ['id' => 8, 'name' => 'Athletic Federation of India', 'code' => 'AFI'],
            ['id' => 9, 'name' => 'AtyaPatya Federation of India', 'code' => 'APFI'],
            ['id' => 10, 'name' => 'Badminton Association of India', 'code' => 'BAI'],
            ['id' => 11, 'name' => 'Ball Badminton Federation of India', 'code' => 'BBFI'],
            ['id' => 12, 'name' => 'Basketball Federation of India', 'code' => 'BFI'],
            ['id' => 13, 'name' => 'Boxing Federation of India', 'code' => 'BXI'],
            ['id' => 14, 'name' => 'Bridge Federation of India', 'code' => 'BRFI'],
            ['id' => 15, 'name' => 'Cycle Polo Association of India', 'code' => 'CPAI'],
            ['id' => 16, 'name' => 'Cycling Federation of India', 'code' => 'CFI'],
            ['id' => 17, 'name' => 'Equestrian Federation of India', 'code' => 'EFI'],
            ['id' => 18, 'name' => 'Fencing Association of India', 'code' => 'FAI'],
            ['id' => 19, 'name' => 'Federation of Motor Sports Clubs of India', 'code' => 'FMSCI'],
            ['id' => 20, 'name' => 'Handball Federation of India', 'code' => 'HFI'],
            ['id' => 21, 'name' => 'Hockey India', 'code' => 'HI'],
            ['id' => 22, 'name' => 'Indian Body Builders Federation', 'code' => 'IBBF'],
            ['id' => 23, 'name' => 'Indian Kayaking & Canoeing Association', 'code' => 'IKCA'],
            ['id' => 24, 'name' => 'Indian PencakSilat Federation', 'code' => 'IPSF'],
            ['id' => 25, 'name' => 'Indian Rugby Football Union', 'code' => 'IRFU'],
            ['id' => 26, 'name' => 'Judo Federation of India', 'code' => 'JFI'],
            ['id' => 27, 'name' => 'Karate Association of India', 'code' => 'KAI'],
            ['id' => 28, 'name' => 'Kho-Kho Federation of India', 'code' => 'KKFI'],
            ['id' => 29, 'name' => 'Kudo International Federation India', 'code' => 'KIFI'],
            ['id' => 30, 'name' => 'Mallakhamb Federation of India', 'code' => 'MFI'],
            ['id' => 31, 'name' => 'Netball Federation of India', 'code' => 'NFI'],
            ['id' => 32, 'name' => 'Paralympic Committee of India', 'code' => 'PCI'],
            ['id' => 33, 'name' => 'Indian Polo Association', 'code' => 'IPA'],
            ['id' => 34, 'name' => 'Roll Ball Federation of India', 'code' => 'RBFI'],
            ['id' => 35, 'name' => 'Roller Skating Federation of India', 'code' => 'RSFI'],
            ['id' => 36, 'name' => 'Rowing Federation of India', 'code' => 'RFI'],
            ['id' => 37, 'name' => 'School Games Federation of India', 'code' => 'SGFI'],
            ['id' => 38, 'name' => 'Sepaktakraw Federation of India', 'code' => 'SFI'],
            ['id' => 39, 'name' => 'Shootingball Federation of India', 'code' => 'SBFI'],
            ['id' => 40, 'name' => 'Softball Association of India', 'code' => 'SAI'],
            ['id' => 41, 'name' => 'Special Olympic Bharat', 'code' => 'SOB'],
            ['id' => 42, 'name' => 'Squash Racket Federation of India', 'code' => 'SRFI'],
            ['id' => 43, 'name' => 'Swimming Federation of India', 'code' => 'SWFI'],
            ['id' => 44, 'name' => 'Table Tennis Federation of India', 'code' => 'TTFI'],
            ['id' => 45, 'name' => 'Tennikoit Federation of India', 'code' => 'TFI'],
            ['id' => 46, 'name' => 'Tennis Ball Cricket Federation of India', 'code' => 'TBCFI'],
            ['id' => 47, 'name' => 'Ten-Pin Bowling Federation of India', 'code' => 'TPBFI'],
            ['id' => 48, 'name' => 'Billiards and Snooker Federation of India', 'code' => 'BSFI'],
            ['id' => 49, 'name' => 'National Rifle Association of India', 'code' => 'NRAI'],
            ['id' => 50, 'name' => 'Indian Triathlon Federation', 'code' => 'ITF'],
            ['id' => 51, 'name' => 'Tug-of-War Federation of India', 'code' => 'TWFI'],
            ['id' => 52, 'name' => 'Volleyball Federation of India', 'code' => 'VFI'],
            ['id' => 53, 'name' => 'Indian Weightlifting Federation', 'code' => 'IWLF'],
            ['id' => 54, 'name' => 'Wrestling Federation of India', 'code' => 'WFI'],
            ['id' => 55, 'name' => 'Wushu Association of India', 'code' => 'WAI'],
            ['id' => 56, 'name' => 'Yachting Association of India', 'code' => 'YAI'],
        ];

        foreach ($federations as $federation) {
            DB::table('federations')->insert([
                'id' => $federation['id'],
                'name' => $federation['name'],
                'code' => $federation['code'],
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        // Add federation_id to state_admins table
        if (!Schema::hasColumn('state_admins', 'federation_id')) {
            Schema::table('state_admins', function (Blueprint $table) {
                $table->foreignId('federation_id')->nullable()->after('state_id')->constrained('federations')->onDelete('set null');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('state_admins', 'federation_id')) {
            Schema::table('state_admins', function (Blueprint $table) {
                $table->dropForeign(['federation_id']);
                $table->dropColumn('federation_id');
            });
        }

        Schema::dropIfExists('federations');
    }
};
