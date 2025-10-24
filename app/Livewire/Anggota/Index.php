<?php

namespace App\Livewire\Anggota;

use App\Models\User;
use Livewire\Component;
use Livewire\WithPagination;
use Illuminate\Container\Attributes\Auth;
use App\Services\AnggotaService;

class Index extends Component
{

    public $perPage = 50;

    public $search = ''; // untuk pencarian

    public $anggota_id;

    use WithPagination;

    protected $service;

    public function boot(AnggotaService $service)
    {
        $this->service = $service;
    }

    public function updatingSearch()
    {
        $this->resetPage(); // reset ke halaman 1 saat search berubah
    }

    public function delete()
    {
        if ($this->anggota_id != '') {
            $id = $this->anggota_id;
            $this->service->get_data($id)->delete();
            flash()->success('Data Anggota berhasil dihapus');
        }
    }

    public function delete_confirmation($id)
    {
        if ($id != '') {
            $this->anggota_id = $id;
        }
    }

    public function render()
    {
        $getData = $this->service->index($this->search, $this->perPage);

        return view('livewire.anggota.index', [
            'users' => $getData['users'],
            'start' => $getData['start'],
            'end' => $getData['end'],
            'total' => $getData['total'],
        ]);
    }
}
