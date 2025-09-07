<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Role;
use App\Models\Hospital;

class UserSeeder extends Seeder
{
    public function run()
    {
        $users = [
            [
                'name' => 'Mosh Gyagenda',
                'email' => 'moshingyagenda7@gmail.com',
                'role_name' => 'admin',
            ],
            [
                'name' => 'Barbara Kayondo',
                'email' => 'bkayondo@gmail.com',
                'role_name' => 'doctor',
            ],
            [
                'name' => 'Rogers Makubuya',
                'email' => 'makubuyarogers@gmail.com',
                'role_name' => 'nurse',
            ],
        ];

        // Get all hospitals
        $hospitals = Hospital::pluck('id', 'name');

        foreach ($users as $index => $user) {
            $role = Role::where('name', $user['role_name'])->first();

            if ($role) {
                User::updateOrCreate(
                    ['email' => $user['email']],
                    [
                        'name' => $user['name'],
                        'role_id' => $role->id,
                        'hospital_id' => $hospitals->values()->get($index % $hospitals->count()), // Alternate between hospitals
                        'email' => $user['email'],
                        'password' => Hash::make('password'), // default password
                    ]
                );
            }
        }
    }
}