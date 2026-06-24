<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up()
    {
        // Update athlete photo paths
        DB::table('athletes')
            ->where('photo', 'like', 'athlete-photos/%')
            ->update([
                'photo' => DB::raw("REPLACE(photo, 'athlete-photos/', 'uploads/athletes/photos/')")
            ]);

        // Update athlete document paths
        $athletes = DB::table('athletes')->whereNotNull('documents')->get();
        foreach ($athletes as $athlete) {
            $documents = json_decode($athlete->documents, true);
            if (is_array($documents)) {
                $updatedDocuments = [];
                foreach ($documents as $key => $path) {
                    if (strpos($path, 'athlete_documents/') === 0) {
                        $updatedDocuments[$key] = str_replace('athlete_documents/', 'uploads/athletes/documents/', $path);
                    } else {
                        $updatedDocuments[$key] = $path;
                    }
                }
                DB::table('athletes')
                    ->where('id', $athlete->id)
                    ->update(['documents' => json_encode($updatedDocuments)]);
            }
        }

        // Update state admin logo paths
        DB::table('state_admins')
            ->where('state_logo', 'like', 'state-logos/%')
            ->update([
                'state_logo' => DB::raw("REPLACE(state_logo, 'state-logos/', 'uploads/state-admins/logos/')")
            ]);

        // Update state admin document paths
        DB::table('state_admin_documents')
            ->where('file_path', 'like', 'state_admin_docs/%')
            ->update([
                'file_path' => DB::raw("REPLACE(file_path, 'state_admin_docs/', 'uploads/state-admins/documents/')")
            ]);
    }

    public function down()
    {
        // Reverse the changes
        DB::table('athletes')
            ->where('photo', 'like', 'uploads/athletes/photos/%')
            ->update([
                'photo' => DB::raw("REPLACE(photo, 'uploads/athletes/photos/', 'athlete-photos/')")
            ]);

        $athletes = DB::table('athletes')->whereNotNull('documents')->get();
        foreach ($athletes as $athlete) {
            $documents = json_decode($athlete->documents, true);
            if (is_array($documents)) {
                $updatedDocuments = [];
                foreach ($documents as $key => $path) {
                    if (strpos($path, 'uploads/athletes/documents/') === 0) {
                        $updatedDocuments[$key] = str_replace('uploads/athletes/documents/', 'athlete_documents/', $path);
                    } else {
                        $updatedDocuments[$key] = $path;
                    }
                }
                DB::table('athletes')
                    ->where('id', $athlete->id)
                    ->update(['documents' => json_encode($updatedDocuments)]);
            }
        }

        DB::table('state_admins')
            ->where('state_logo', 'like', 'uploads/state-admins/logos/%')
            ->update([
                'state_logo' => DB::raw("REPLACE(state_logo, 'uploads/state-admins/logos/', 'state-logos/')")
            ]);

        DB::table('state_admin_documents')
            ->where('file_path', 'like', 'uploads/state-admins/documents/%')
            ->update([
                'file_path' => DB::raw("REPLACE(file_path, 'uploads/state-admins/documents/', 'state_admin_docs/')")
            ]);
    }
};