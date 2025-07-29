<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class HospitalSeeder extends Seeder
{
    public function run()
    {
        DB::table('hospitals')->insert([
            [
                'name' => 'Naguru Referral Hospital',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Nakasero International Hospital',
                'created_at' => now(),
                'updated_at' => now(),
            ]
        ]);
    }
}
