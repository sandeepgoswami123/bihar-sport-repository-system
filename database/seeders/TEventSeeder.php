<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\TEvent;

class TEventSeeder extends Seeder
{
    public function run(): void
    {
        // Get existing tournament IDs
        $tournamentIds = \App\Models\Tournament::pluck('id')->toArray();
        
        if (empty($tournamentIds)) {
            $this->command->warn('No tournaments found. Skipping event seeding.');
            return;
        }
        
        $tEvents = [
            [
                'tournament_id' => $tournamentIds[0] ?? null,
                'tournament_name' => 'All India Chess',
                'sport' => 'Chess',
                'events' => ['Rapid Chess', 'Blitz Chess', 'Classical Chess'],
            ],
            [
                'tournament_id' => $tournamentIds[1] ?? $tournamentIds[0] ?? null,
                'tournament_name' => 'Chess Championship',
                'sport' => 'Chess',
                'events' => ['Individual', 'Team Event', 'Women Category'],
            ],
            [
                'tournament_id' => $tournamentIds[2] ?? $tournamentIds[0] ?? null,
                'tournament_name' => 'Chess Federation of india',
                'sport' => 'Chess',
                'events' => ['Open Category', 'Junior Category', 'Senior Category'],
            ],
            [
                'tournament_id' => $tournamentIds[3] ?? $tournamentIds[0] ?? null,
                'tournament_name' => 'hello chess',
                'sport' => 'Chess',
                'events' => ['Beginner Level', 'Intermediate Level', 'Advanced Level'],
            ],
        ];

        foreach ($tEvents as $event) {
            if ($event['tournament_id']) {
                TEvent::updateOrCreate(
                    ['tournament_id' => $event['tournament_id']],
                    $event
                );
            }
        }
    }
}
