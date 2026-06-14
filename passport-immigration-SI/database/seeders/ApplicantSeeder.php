<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Applicant;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class ApplicantSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::transaction(function () {

            $citizens = [
                [
                    'name'                 => 'Jione Tuivaga',
                    'email'                => 'jione.tuivaga@citizen.fj',
                    'password'             => 'password',
                    'national_id'          => 'FJ-100001',
                    'first_name'           => 'Jione',
                    'last_name'            => 'Tuivaga',
                    'dob'                  => '1990-05-12',
                    'gender'               => 'male',
                    'place_of_birth'       => 'Suva',
                    'nationality'          => 'Fijian',
                    'phone'                => '9231456',
                    'residential_address'  => '12 Gordon St, Samabula, Suva, Fiji',
                    'postal_address'       => 'P.O. Box 1234, Suva, Fiji',
                ],
                [
                    'name'                 => 'Mere Naisoro',
                    'email'                => 'mere.naisoro@citizen.fj',
                    'password'             => 'password',
                    'national_id'          => 'FJ-100002',
                    'first_name'           => 'Mere',
                    'last_name'            => 'Naisoro',
                    'dob'                  => '1995-08-22',
                    'gender'               => 'female',
                    'place_of_birth'       => 'Lautoka',
                    'nationality'          => 'Fijian',
                    'phone'                => '9876543',
                    'residential_address'  => '45 Vitogo Parade, Lautoka, Fiji',
                    'postal_address'       => 'P.O. Box 5678, Lautoka, Fiji',
                ],
                [
                    'name'                 => 'Anish Patel',
                    'email'                => 'anish.patel@citizen.fj',
                    'password'             => 'password',
                    'national_id'          => 'FJ-100003',
                    'first_name'           => 'Anish',
                    'last_name'            => 'Patel',
                    'dob'                  => '1988-11-30',
                    'gender'               => 'male',
                    'place_of_birth'       => 'Nadi',
                    'nationality'          => 'Fijian',
                    'phone'                => '7654321',
                    'residential_address'  => '8 Main St, Namaka, Nadi, Fiji',
                    'postal_address'       => 'P.O. Box 9101, Nadi, Fiji',
                ],
            ];

            foreach ($citizens as $data) {
                // Create the user account
                $user = User::create([
                    'name'              => $data['name'],
                    'email'             => $data['email'],
                    'email_verified_at' => now(),
                    'password'          => Hash::make($data['password']),
                ]);

                // Assign citizen role — mirrors $user->assignRole('student') in enrollment project
                $user->assignRole('citizen');

                // Create the linked applicant profile — mirrors Student::create() in enrollment project
                Applicant::create([
                    'user_id'              => $user->id,
                    'national_id'          => $data['national_id'],
                    'first_name'           => $data['first_name'],
                    'last_name'            => $data['last_name'],
                    'dob'                  => $data['dob'],
                    'gender'               => $data['gender'],
                    'place_of_birth'       => $data['place_of_birth'],
                    'nationality'          => $data['nationality'],
                    'phone'                => $data['phone'],
                    'email'                => $data['email'],
                    'residential_address'  => $data['residential_address'],
                    'postal_address'       => $data['postal_address'],
                ]);
            }
        });
    }
}