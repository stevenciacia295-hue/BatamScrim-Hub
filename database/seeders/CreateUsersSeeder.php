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

        $yoga = User::create([
            'name' => 'Yoga',
            'email' => 'yoga@batamscrim.com',
            'password' => bcrypt('password'),
            'role' => 'user',
            'email_verified_at' => now(),
        ]);

        $idan = User::create([
            'name' => 'Idan',
            'email' => 'idan@batamscrim.com',
            'password' => bcrypt('password'),
            'role' => 'user',
            'email_verified_at' => now(),
        ]);

        $rifqi = User::create([
            'name' => 'Ali Rifqi',
            'email' => 'rifqi@batamscrim.com',
            'password' => bcrypt('password'),
            'role' => 'user',
            'email_verified_at' => now(),
        ]);

        $nowpy = User::create([
            'name' => 'Nowpy',
            'email' => 'nowpy@batamscrim.com',
            'password' => bcrypt('password'),
            'role' => 'user',
            'email_verified_at' => now(),
        ]);

        $nopal = User::create([
            'name' => 'Nopal',
            'email' => 'nopal@batamscrim.com',
            'password' => bcrypt('password'),
            'role' => 'user',
            'email_verified_at' => now(),
        ]);

        Team::create(['user_id' => $yoga->id, 'team_name' => 'Yoga Team']);
        Team::create(['user_id' => $idan->id, 'team_name' => 'Idan Team']);
        Team::create(['user_id' => $rifqi->id, 'team_name' => 'Rifqi Team']);
        Team::create(['user_id' => $nowpy->id, 'team_name' => 'Nowpy Team']);
        Team::create(['user_id' => $nopal->id, 'team_name' => 'Nopal Team']);

        $this->command->info('New accounts created successfully!');
    }
}
