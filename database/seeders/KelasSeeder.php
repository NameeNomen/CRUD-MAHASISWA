<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Kelas; 

class KelasSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
         Kelas::create(['NamaKelas' => 'ASE-1A']);
 Kelas::create(['NamaKelas' => 'ASE-1B']);
 Kelas::create(['NamaKelas' => 'ASE-1C']);
    }
}
