<?php
namespace App\Livewire;
use Livewire\Component;

class Dashboard extends Component
{
    public function render()
{
    $jumlahPemain = \App\Models\Pemain::count();
    return view('livewire.dashboard', compact('jumlahPemain'))->layout('components.layouts.app');
}

}
