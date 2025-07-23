<?php
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Crypt;
use App\Models\Pemain;

class PemainSeeder extends Seeder
{
    public function run()
    {
        Pemain::create([
            'nama' => Crypt::encryptString('Suryo'),
            'posisi' => Crypt::encryptString('Striker'),
            'club_id' => 1
        ]);
    }
}
