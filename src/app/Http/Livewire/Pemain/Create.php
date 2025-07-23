<?php
use Illuminate\Support\Facades\Crypt;

public function save()
{
    Pemain::create([
        'nama' => Crypt::encryptString($this->nama),
        'posisi' => Crypt::encryptString($this->posisi),
        'club_id' => $this->club_id,
    ]);

    session()->flash('success', 'Pemain berhasil ditambahkan.');
    return redirect()->route('pemain.index');
}
?>