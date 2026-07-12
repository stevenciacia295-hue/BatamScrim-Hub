<?php

namespace Database\Seeders;

use App\Models\Game;
use App\Models\Registration;
use App\Models\Scrim;
use App\Models\Team;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class BatamScrimSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::create([
            'name'              => 'Admin BatamScrim',
            'email'             => 'admin@batamscrim.com',
            'password'          => bcrypt('password'),
            'role'              => 'admin',
            'email_verified_at' => now(),
        ]);

        $user = User::create([
            'name'              => 'John Player',
            'email'             => 'player@batamscrim.com',
            'password'          => bcrypt('password'),
            'role'              => 'user',
            'email_verified_at' => now(),
        ]);

        $user2 = User::create([
            'name'              => 'Jane Captain',
            'email'             => 'jane@batamscrim.com',
            'password'          => bcrypt('password'),
            'role'              => 'user',
            'email_verified_at' => now(),
        ]);

        Team::create([
            'user_id'   => $user->id,
            'team_name' => 'Nightmare Esports',
            'logo'      => null,
        ]);

        Team::create([
            'user_id'   => $user2->id,
            'team_name' => 'Phoenix Rising',
            'logo'      => null,
        ]);

        $mlbb = Game::create(['name' => 'Mobile Legends', 'genre' => 'MOBA']);
        $valo = Game::create(['name' => 'Valorant', 'genre' => 'FPS']);
        $pubg = Game::create(['name' => 'PUBG Mobile', 'genre' => 'Battle Royale']);
        $fifa = Game::create(['name' => 'EA Sports FC', 'genre' => 'Sports']);
        $dota = Game::create(['name' => 'Dota 2', 'genre' => 'MOBA']);

        $scrim1 = Scrim::create([
            'game_id'       => $mlbb->id,
            'title'         => 'MLBB Weekend Scrim',
            'schedule_date' => Carbon::tomorrow()->toDateString(),
            'schedule_time' => '14:00:00',
            'max_teams'     => 4,
            'status'        => 'open',
        ]);

        $scrim2 = Scrim::create([
            'game_id'       => $valo->id,
            'title'         => 'Valorant 5v5 Practice',
            'schedule_date' => Carbon::tomorrow()->addDay()->toDateString(),
            'schedule_time' => '19:00:00',
            'max_teams'     => 2,
            'status'        => 'open',
        ]);

        $scrim3 = Scrim::create([
            'game_id'       => $pubg->id,
            'title'         => 'PUBG Squad Battle',
            'schedule_date' => Carbon::tomorrow()->addDays(2)->toDateString(),
            'schedule_time' => '20:00:00',
            'max_teams'     => 6,
            'status'        => 'open',
        ]);

        $scrim4 = Scrim::create([
            'game_id'       => $mlbb->id,
            'title'         => 'MLBB Champions Cup',
            'schedule_date' => Carbon::yesterday()->toDateString(),
            'schedule_time' => '15:00:00',
            'max_teams'     => 4,
            'status'        => 'completed',
        ]);

        $scrim5 = Scrim::create([
            'game_id'       => $fifa->id,
            'title'         => 'FIFA 1v1 Showdown',
            'schedule_date' => Carbon::today()->toDateString(),
            'schedule_time' => '18:00:00',
            'max_teams'     => 8,
            'status'        => 'ongoing',
        ]);

        Registration::create([
            'scrim_id'       => $scrim4->id,
            'team_id'        => 1,
            'match_score'    => '2-1',
            'proof_screenshot' => null,
            'status'         => 'approved',
        ]);

        Registration::create([
            'scrim_id'       => $scrim4->id,
            'team_id'        => 2,
            'match_score'    => '1-2',
            'proof_screenshot' => null,
            'status'         => 'approved',
        ]);

        Registration::create([
            'scrim_id'       => $scrim1->id,
            'team_id'        => 1,
            'match_score'    => null,
            'proof_screenshot' => null,
            'status'         => 'pending',
        ]);

        $this->command->info('BatamScrim seed data created successfully!');
    }
}
