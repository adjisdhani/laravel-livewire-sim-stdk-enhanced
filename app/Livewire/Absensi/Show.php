<?php

// namespace App\Livewire\Absensi;

// use App\Models\Activities;
// use Livewire\Component;
// use App\Models\Activity;

// class Show extends Component
// {
//     public $activity;

//     public function mount($activity_id)
//     {
//         $this->activity = Activities::findOrFail($activity_id);
//     }

//     public function render()
//     {
//         return view('livewire.absensi.show');
//     }
// }

namespace App\Livewire\Absensi;

use Livewire\Component;
use Livewire\WithPagination;

use App\Services\AbsensiService;

class Show extends Component
{
    use WithPagination;

    public $activity;
    public $activity_id;
    public $search = '';
    public $perPage = 10;

    protected $updatesQueryString = ['search', 'perPage', 'page'];

    protected $service;

    public function boot(AbsensiService $service)
    {
        $this->service = $service;
    }

    public function mount($activity_id)
    {
        $this->activity_id = $activity_id;
        $this->activity = $this->service->get_data_activity($activity_id);
    }

    public function render()
    {   
        $absensi = $this->service->show_list($this->activity, $this->search, $this->perPage);

        return view('livewire.absensi.show', [
            'absensi' => $absensi,
        ]);
    }
}
