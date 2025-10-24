<?php

namespace App\Livewire\Kegiatan;
use Livewire\Component;

use App\Services\KegiatanService;

class Show extends Component
{
    public $id;
    protected $service;

    public function boot(KegiatanService $service)
    {
        $this->service = $service;
    }

    public function render()
    {
        $activity = $this->service->get_data($this->id);
        return view('livewire.kegiatan.show', [
            'activity' => $activity,
        ]);
    }
}
