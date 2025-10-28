<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Doctor;
use App\Models\Specialty;
use App\Models\Availability;
use App\Models\Appointment;
use Illuminate\Support\Carbon;

class ReplaceSenegalDoctorsSeeder extends Seeder
{
    public function run(): void
    {
        DB::transaction(function () {
            // 1) Supprimer RDV et dispos liés aux médecins existants
            $doctorIds = Doctor::pluck('id');
            if ($doctorIds->isNotEmpty()) {
                Appointment::whereIn('doctor_id', $doctorIds)->delete();
                Availability::whereIn('doctor_id', $doctorIds)->delete();
            }

            // 2) Supprimer les profils médecins et leurs comptes user (role=doctor)
            Doctor::whereIn('id', $doctorIds)->delete();
            User::where('role', 'doctor')->delete();

            // 3) Préparer données Sénégal
            $firstNames = ['Mamadou','Aïcha','Fatou','Cheikh','Astou','Ibrahima','Mariama','Pape','Khady','Abdoulaye','Aminata','Ousmane'];
            $lastNames  = ['Ndiaye','Diop','Faye','Ba','Sarr','Fall','Gueye','Sy','Cissé','Seck','Mbaye','Sow'];
            $bios = [
                "Médecin expérimenté, à l’écoute, spécialisé en suivi personnalisé.",
                "Prise en charge globale, prévention et conseils adaptés.",
                "Plus de 10 ans d’expérience clinique et hospitalière.",
                "Expertise confirmée et accompagnement humain de qualité.",
                "Consultations basées sur les recommandations en vigueur.",
            ];
            $prefixes = ['70','75','76','77','78'];
            $genPhone = function() use ($prefixes) {
                $p = $prefixes[array_rand($prefixes)];
                $rest = str_pad((string)random_int(0, 9999999), 7, '0', STR_PAD_LEFT);
                return '+221 '.$p.' '.substr($rest,0,3).' '.substr($rest,3,2).' '.substr($rest,5,2);
            };

            // 4) Spécialités existantes (utilisées aléatoirement)
            $specIds = Specialty::pluck('id')->all();
            if (empty($specIds)) {
                // Au cas où (sécurité)
                $spec = Specialty::firstOrCreate(['name' => 'Médecin généraliste']);
                $specIds = [$spec->id];
            }

            // 5) Créer 10 médecins SN
            $createdDoctors = [];
            for ($i=1; $i<=10; $i++) {
                $fn = $firstNames[array_rand($firstNames)];
                $ln = $lastNames[array_rand($lastNames)];
                $email = "doc{$i}@example.com";

            $user = User::create([
            'name' => "Dr $fn $ln",
            'email' => $email,
            'password' => Hash::make('Password123!'),
            'role' => 'doctor',
        ]);

            $doctor = Doctor::create([
            'user_id'          => $user->id,
            'specialty_id'     => $specIds[array_rand($specIds)],
            'first_name'       => $fn,
            'last_name'        => $ln,
            'bio'              => $bios[array_rand($bios)],
            'experience_years' => random_int(2, 25),
            'consultation_fee' => [15000, 20000][array_rand([15000,20000])],
            'phone'            => $genPhone(),
        ]);
                $createdDoctors[] = $doctor->id;
            }

            // 6) Créer des disponibilités (5 prochains jours, matin et après-midi)
            foreach ($createdDoctors as $doctorId) {
                for ($d=1; $d<=5; $d++) {
                    $date = Carbon::today()->addDays($d)->format('Y-m-d');

                    Availability::firstOrCreate([
                        'doctor_id' => $doctorId,
                        'date' => $date,
                        'start_time' => '09:00:00',
                        'end_time' => '12:00:00',
                        'slot_duration_minutes' => 30,
                    ]);

                    Availability::firstOrCreate([
                        'doctor_id' => $doctorId,
                        'date' => $date,
                        'start_time' => '14:00:00',
                        'end_time' => '17:00:00',
                        'slot_duration_minutes' => 30,
                    ]);
                }
            }
        });
    }
}