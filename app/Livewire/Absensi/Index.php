<?php

namespace App\Livewire\Absensi;

use App\Models\User;
use Livewire\Component;
use App\Models\Activity;
use App\Models\Activities;
use App\Models\Attendance;
use App\Models\Attendances;
use Livewire\WithPagination;
use Illuminate\Support\Facades\Log;

use App\Services\AbsensiService;

class Index extends Component
{
    use WithPagination;

    public $search = '';
    public $perPage = 10;

    public $activity_id;

    public $showDeleteModal = false;
    public $showEmptyModal = false;

    protected $service;

    public function boot(AbsensiService $service)
    {
        $this->service = $service;
    }

    public function delete_confirmation($id)
    {
        // $this->activity_id = $id;

        // $activity = Activities::with('absensi')->find($id);
        if ($id != '') {
            $this->activity_id = $id;
        }
    }

    public function delete()
    {
        if ($this->activity_id) {
            $activity = $this->service->get_data_activity($this->activity_id);

            if ($activity) {
                $activity->absensi()->delete();
                flash()->success('Data absensi berhasil dihapus');
            }
        }
    }

    public function render()
    {
        $getData = $this->service->index($this->search, $this->perPage);

        return view('livewire.absensi.index', [
            'activities' => $getData['activities'],
            'total' => $getData['total'],
            'start' => $getData['start'],
            'end' => $getData['end'],
        ]);
    }
}
