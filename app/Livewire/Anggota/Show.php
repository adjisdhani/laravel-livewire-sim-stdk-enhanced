<?php

namespace App\Livewire\Anggota;

use App\Models\User;
use Livewire\Component;
use App\Services\AnggotaService;

class Show extends Component
{
    public $id;
    protected $service;

    public function boot(AnggotaService $service)
    {
        $this->service = $service;
    }

    public function render()
    {
        $user = $this->service->get_data($this->id);
        return view('livewire.anggota.show', [
            'user' => $user,
        ]);
    }
}
