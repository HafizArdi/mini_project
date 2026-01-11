<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class RoleUsersSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'doctor@rs.test'],
            [
                'name' => 'Dokter Demo',
                'role' => UserRole::Doctor,
                'password' => Hash::make('password'),
            ]
        );

        User::updateOrCreate(
            ['email' => 'pharmacist@rs.test'],
            [
                'name' => 'Apoteker Demo',
                'role' => UserRole::Pharmacist,
                'password' => Hash::make('password'),
            ]
        );
    }
}
