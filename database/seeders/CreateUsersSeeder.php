<?php

namespace Database\Seeders;

use App\Models\Team;
use App\Models\User;
use Illuminate\Database\Seeder;

class CreateUsersSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::create([
            'name' => 'Admin Utama',
            'email' => 'admin2@batamscrim.com',
            'password' => bcrypt('password'),
            'role' => 'admin',
            'email_verified_at' => now(),
        ]);

        $p1 = User::create([
            'name' => 'Raka Pratama',
            'email' => 'raka@batamscrim.com',
            'password' => bcrypt('password'),
            'role' => 'user',
            'email_verified_at' => now(),
        ]);

        $p2 = User::create([
            'name' => 'Sari Dewi',
            'email' => 'sari@batamscrim.com',
            'password' => bcrypt('password'),
            'role' => 'user',
            'email_verified_at' => now(),
        ]);

        $p3 = User::create([
            'name' => 'Budi Santoso',
            'email' => 'budi@batamscrim.com',
            'password' => bcrypt('password'),
            'role' => 'user',
            'email_verified_at' => now(),
        ]);

        Team::create(['user_id' => $p1->id, 'team_name' => 'Rex Regum']);
        Team::create(['user_id' => $p2->id, 'team_name' => 'Valkyrie']);
        Team::create(['user_id' => $p3->id, 'team_name' => 'Shadow Legion']);

        $this->command->info('New accounts created successfully!');
    }
}
