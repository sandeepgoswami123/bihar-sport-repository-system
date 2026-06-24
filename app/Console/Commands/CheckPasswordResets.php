<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use App\Models\SuperAdmin;
use App\Models\StateAdmin;
use App\Models\Athlete;

class CheckPasswordResets extends Command
{
    protected $signature = 'password:check-resets {email?}';
    protected $description = 'Check password reset entries and user type detection';

    public function handle()
    {
        $email = $this->argument('email');
        
        if ($email) {
            $this->checkSpecificEmail($email);
        } else {
            $this->checkAllResets();
        }
    }
    
    private function checkSpecificEmail($email)
    {
        $this->info("Checking email: $email");
        $this->line(str_repeat('-', 50));
        
        // Check in all tables
        $superAdmin = SuperAdmin::where('email', $email)->first();
        $stateAdmin = StateAdmin::where('email', $email)->first();
        $athlete = Athlete::where('email', $email)->first();
        
        $this->table(['Table', 'Found', 'Name'], [
            ['Super Admins', $superAdmin ? 'YES' : 'NO', $superAdmin->name ?? 'N/A'],
            ['State Admins', $stateAdmin ? 'YES' : 'NO', $stateAdmin->name ?? 'N/A'],
            ['Athletes', $athlete ? 'YES' : 'NO', $athlete->name ?? 'N/A'],
        ]);
        
        // Check password reset entries
        $resetEntry = DB::table('password_resets')->where('email', $email)->first();
        if ($resetEntry) {
            $this->info("Password reset entry found:");
            $this->line("User Type: {$resetEntry->user_type}");
            $this->line("Created: {$resetEntry->created_at}");
        } else {
            $this->warn("No password reset entry found for this email.");
        }
        
        // Determine correct user type
        if ($superAdmin) {
            $correctType = 'super_admin';
        } elseif ($stateAdmin) {
            $correctType = 'state_admin';
        } elseif ($athlete) {
            $correctType = 'athlete';
        } else {
            $correctType = null;
        }
        
        if ($correctType) {
            $this->info("Correct user type should be: $correctType");
            if ($resetEntry && $resetEntry->user_type === $correctType) {
                $this->info("✓ Password reset entry is CORRECT");
            } elseif ($resetEntry) {
                $this->error("✗ Password reset entry is WRONG (should be $correctType, but is {$resetEntry->user_type})");
            }
        } else {
            $this->error("Email not found in any user table");
        }
    }
    
    private function checkAllResets()
    {
        $this->info("All Password Reset Entries:");
        $this->line(str_repeat('=', 60));
        
        $resets = DB::table('password_resets')->get();
        
        if ($resets->isEmpty()) {
            $this->warn("No password reset entries found.");
            return;
        }
        
        $data = [];
        foreach ($resets as $reset) {
            // Verify user still exists
            $userExists = false;
            $userName = 'N/A';
            
            switch ($reset->user_type) {
                case 'super_admin':
                    $user = SuperAdmin::where('email', $reset->email)->first();
                    break;
                case 'state_admin':
                    $user = StateAdmin::where('email', $reset->email)->first();
                    break;
                case 'athlete':
                    $user = Athlete::where('email', $reset->email)->first();
                    break;
                default:
                    $user = null;
            }
            
            if ($user) {
                $userExists = true;
                $userName = $user->name;
            }
            
            $data[] = [
                $reset->email,
                $reset->user_type,
                $userName,
                $userExists ? 'YES' : 'NO',
                $reset->created_at
            ];
        }
        
        $this->table(['Email', 'User Type', 'Name', 'User Exists', 'Created'], $data);
        
        // Clean up expired entries
        $expired = DB::table('password_resets')
            ->where('created_at', '<', now()->subHours(24))
            ->count();
            
        if ($expired > 0) {
            if ($this->confirm("Found $expired expired entries. Delete them?")) {
                DB::table('password_resets')
                    ->where('created_at', '<', now()->subHours(24))
                    ->delete();
                $this->info("Deleted $expired expired entries.");
            }
        }
    }
}