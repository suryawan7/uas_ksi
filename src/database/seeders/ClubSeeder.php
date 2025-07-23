<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Club;

class ClubSeeder extends Seeder
{
    public function run()
    {
        Club::create(['nama' => 'Persija']);
        Club::create(['nama' => 'Arema']);
        Club::create(['nama' => 'Bali United']);
    }
}
