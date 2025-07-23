<?php

namespace App\Livewire\Pemain;

use Livewire\Component;
use App\Models\Pemain;
use App\Models\Club;
use Illuminate\Support\Facades\Crypt;

class Index extends Component
{
    public $nama, $posisi, $club_id, $pemainId;
    public $formPassword, $allowed = false;

    public function submitPassword()
    {
        if ($this->formPassword === 'rahasia') {
            $this->allowed = true;
        }
    }

    public function save()
    {
        Pemain::create([
            'nama' => $this->nama,
            'posisi' => $this->posisi,
            'club_id' => $this->club_id,
        ]);

        $this->reset(['nama', 'posisi', 'club_id']);
    }

    public function delete($id)
    {
        Pemain::find($id)->delete();
    }

    public function render()
    {
        return view('livewire.pemain.index', [
            'pemain' => $this->allowed ? Pemain::with('club')->get() : [],
            'clubs' => Club::all(),
        ]);
    }
}
