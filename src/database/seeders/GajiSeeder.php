<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Gaji;

class GajiSeeder extends Seeder
{
    public function run()
    {
        Gaji::create(['karyawan_id' => 1, 'jumlah' => 5000000]);
        Gaji::create(['karyawan_id' => 2, 'jumlah' => 4500000]);
    }
}
