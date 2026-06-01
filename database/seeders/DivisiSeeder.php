<?php

namespace Database\Seeders;

use App\Models\Divisi;
use Illuminate\Database\Seeder;

class DivisiSeeder extends Seeder
{
    public function run(): void
    {
        Divisi::insert([
            ['nama_divisi' => 'IT'],
            ['nama_divisi' => 'HRD'],
            ['nama_divisi' => 'Keuangan'],
        ]);
    }
}
