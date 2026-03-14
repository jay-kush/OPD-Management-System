<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\carbon;
use App\Models\User;
class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run()
    {

        $numberOfUsers = \DB::table('users')->count();
        $prescriptionData = \DB::table('prescription_data')->count();


        // user
        if ($numberOfUsers == 0) {

            DB::table('users')->insert([
                [
                    'role_id' => 1,
                    'name' => 'Admin',
                    'email' => 'admin@gmail.com',
                    'mobile' => 8888888888,
                    'email_verified_at' => carbon::now(),
                    'password' => bcrypt('admin@1234'),
                    'created_at' => carbon::now(),
                    'updated_at' => carbon::now()
                ],
                [
                    'role_id' => 2,
                    'name' => 'Doctor',
                    'email' => 'doctor@gmail.com',
                    'mobile' => 5555555555,
                    'email_verified_at' => carbon::now(),
                    'password' => bcrypt('admin@1234'),
                    'created_at' => carbon::now(),
                    'updated_at' => carbon::now()
                ],
                [
                    'role_id' => 3,
                    'name' => 'Manager',
                    'email' => 'manager@gmail.com',
                    'mobile' => 2222222222,
                    'email_verified_at' => carbon::now(),
                    'password' => bcrypt('admin@1234'),
                    'created_at' => carbon::now(),
                    'updated_at' => carbon::now()
                ],
            ], );

        }

        // prscription data
        // if ($prescriptionData == 0) {
        //     DB::table('prescription_data')->insert([
        //         'appointment_id' => 1,
        //         'drugs' => null,
        //         'reaction' => null,
        //         'intensity' => null,
        //         'duration' => null,
        //         'informed' => null,
        //         'complaints' => null,
        //         'past_history' => null,
        //         'personal_history' => null,
        //         'family_history' => null,
        //         'disease' => null,
        //         'relationship' => null,
        //         'physical' => null,
        //         'systemic' => null,
        //         'clinical_notes' => null,
        //         'diagnosis' => null,
        //         'stage' => null,
        //         'type' => null,
        //         'diagnosis_notes' => null,
        //         'procedure' => null,
        //         'other_procedure' => null,
        //         'examination' => null,
        //         'next_visit' => null,
        //         'advised' => null,
        //         'created_at' => carbon::now(),
        //         'updated_at' => carbon::now()
        //     ]);
        // }

    }
}

