<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Karyawan;

class KaryawanSeeder extends Seeder
{
    public function run()
    {
        Karyawan::create(['nama' => 'Budi', 'jabatan' => 'Pelatih']);
        Karyawan::create(['nama' => 'Susi', 'jabatan' => 'Fisioterapis']);
    }
}
