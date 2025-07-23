<?php

namespace App\Http\Livewire\Karyawan;

use App\Models\Karyawan;
use App\Models\Gaji;
use Livewire\Component;
use Illuminate\Support\Facades\Crypt;

class Index extends Component
{
    public $nama, $jumlah, $karyawan_id;
    public $viewPassword;
    public $dataVisible = false;

    public function render()
    {
        $karyawans = Karyawan::with('gaji')->get();

        return view('livewire.karyawan.index', [
            'karyawans' => $karyawans,
        ])->layout('components.layouts.app');
    }

    public function showData()
    {
        if ($this->viewPassword === env('VIEW_PASSWORD')) {
            $this->dataVisible = true;
        } else {
            session()->flash('error', 'Password salah');
        }
    }

    public function simpan()
    {
        $karyawan = Karyawan::create([
            'nama' => Crypt::encryptString($this->nama),
        ]);

        Gaji::create([
            'jumlah' => Crypt::encryptString($this->jumlah),
            'karyawan_id' => $karyawan->id,
        ]);

        $this->reset(['nama', 'jumlah']);
        session()->flash('success', 'Data berhasil disimpan');
    }
}
