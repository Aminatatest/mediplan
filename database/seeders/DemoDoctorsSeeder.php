<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Doctor;
use App\Models\Specialty;
use Illuminate\Support\Facades\Hash;
use Faker\Factory as Faker;

class DemoDoctorsSeeder extends Seeder
{
    public function run(): void
    {
        $faker = Faker::create('fr_FR');

        $specIds = Specialty::pluck('id')->all();
        if (empty($specIds)) {
            return;
        }

        for ($i = 1; $i <= 10; $i++) {
            $email = "doc{$i}@example.com";

            $user = User::firstOrCreate(
                ['email' => $email],
                [
                    'name' => 'Dr '.$faker->lastName(),
                    'password' => Hash::make('Password123!'),
                    'role' => 'doctor',
                ]
            );

            $first = $faker->firstName();
            $last  = $faker->lastName();

            Doctor::updateOrCreate(
                ['user_id' => $user->id],
                [
                    'specialty_id'     => $faker->randomElement($specIds),
                    'bio'              => $faker->sentence(12),
                    'first_name'       => $first,
                    'last_name'        => $last,
                    'experience_years' => $faker->numberBetween(1, 30),
                    'consultation_fee' => $faker->numberBetween(1500, 6000),
                    'phone'            => $faker->phoneNumber(),
                ]
            );
        }
    }
}