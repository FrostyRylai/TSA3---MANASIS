<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // The single demo account shown in the TSA1 database screenshot.
        User::updateOrCreate(
            ['username' => 'ramcel_admin'],
            [
                'full_name' => 'Rylai Crestfall',
                'email' => 'rylai@gmail.com',
            ],
        );
    }
}
