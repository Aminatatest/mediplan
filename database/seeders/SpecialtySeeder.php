<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class SpecialtySeeder extends Seeder
{
    public function run(): void
{
    $names = [
        'Médecin généraliste',
        'Cardiologue',
        'Dermatologue',
        'Pédiatre',
        'Gynécologue',
        'Dentiste',
        'Ophtalmologue',
        'ORL',
        'Psychiatre',
        'Radiologue',
    ];

    foreach ($names as $n) {
        \App\Models\Specialty::firstOrCreate(['name' => $n]);
    }
}
}
