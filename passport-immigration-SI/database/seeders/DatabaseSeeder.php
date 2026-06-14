<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Create the default admin user (user_id = 1, referenced in RoleSeeder)
        DB::table('users')->insert([
            'name'               => 'Admin',
            'email'              => 'admin@passport.gov.fj',
            'email_verified_at'  => now(),
            'password'           => Hash::make('admin1234'),
            'remember_token'     => Str::random(10),
            'created_at'         => now(),
            'updated_at'         => now(),
        ]);

        // Run seeders in dependency order — same pattern as enrollment project
        $this->call(RoleSeeder::class);
        $this->call(SettingsSeeder::class);
        $this->call(ApplicantSeeder::class);
    }
}