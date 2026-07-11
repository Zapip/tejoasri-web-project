<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class OperatorSeeder extends Seeder
{
    /**
     * Seed default operator account.
     */
    public function run(): void
    {
        User::firstOrCreate(
            ['email' => 'admin@tejoasri.desa.id'],
            [
                'name' => 'Operator Desa',
                'password' => Hash::make('tejoasri2025'),
                'email_verified_at' => now(),
            ]
        );

        // User::firstOrCreate(
        //     ['email' => 'portalekonomitejoasri@gmai.com'],
        //     [
        //         'name' => 'Administrator',
        //         'password' => Hash::make('tejoasri2026'),
        //         'email_verified_at' => now(),
        //     ]
        // );
    }
}
