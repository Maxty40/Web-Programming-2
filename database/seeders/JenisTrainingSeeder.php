<?php

namespace Database\Seeders;

use App\Models\JenisTraining;
use Illuminate\Database\Seeder;

class JenisTrainingSeeder extends Seeder
{
    public function run(): void
    {
        JenisTraining::insert([
            ['nama_jenis' => 'Teknis'],
            ['nama_jenis' => 'Soft Skill'],
            ['nama_jenis' => 'Manajerial'],
        ]);
    }
}
