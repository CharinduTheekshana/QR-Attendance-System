<?php

namespace Database\Seeders;

use App\Models\Lecturer;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class LecturerSeeder extends Seeder
{
    public function run(): void
    {
        $user = User::updateOrCreate(
            ['email' => 'lecturer@gmail.com'],
            [
                'name' => 'Default Lecturer',
                'password' => Hash::make('12345678'),
                'role' => User::ROLE_LECTURER,
            ]
        );

        Lecturer::updateOrCreate(
            ['user_id' => $user->id],
            [
                'name' => $user->name,
                'email' => $user->email,
            ]
        );
    }
}
