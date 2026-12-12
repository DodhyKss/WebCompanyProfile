<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // A manual seed may initialize a local admin, but never resets an existing account.
        User::firstOrCreate(
            ['email' => 'admin@admin.com'],
            ['name' => 'Administrator', 'password' => Hash::make('password'), 'is_admin' => true],
        );

        $this->call(LontaraProfileSeeder::class);
    }
}
