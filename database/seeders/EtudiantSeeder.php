<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class EtudiantSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('etudiants')->insert([
            [
                'nom' => 'Zakaria',
                'age' => 20,
                'email' => 'zakaria@example.com',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'nom' => 'Ahmed',
                'age' => 22,
                'email' => 'ahmed@example.com',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'nom' => 'Sara',
                'age' => 19,
                'email' => 'sara@example.com',
                'created_at' => now(),
                'updated_at' => now()
            ]
        ]);
    }
}
