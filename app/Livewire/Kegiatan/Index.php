<?php

namespace App\Livewire\Kegiatan;
use Livewire\Component;

use App\Services\KegiatanService;

class Index extends Component
{
    public $judul;
    public $tanggal;
    public $keterangan;
    public $status;
    public $perPage = 50;
    public $search = '';
    public $kegiatan_id;

    protected $service;

    public function boot(KegiatanService $service)
    {
        $this->service = $service;
    }

    public function delete()
    {
        if ($this->kegiatan_id != '') {
            $id = $this->kegiatan_id;
            $this->service->get_data($id)->delete();
            flash()->success('Data kegiatan berhasil dihapus');
        }
    }

    public function delete_confirmation($id)
    {
        if ($id != '') {
            $this->kegiatan_id = $id;
        }
    }

    public function render()
    {
        $getData = $this->service->index($this->search, $this->perPage);

        return view('livewire.kegiatan.index', [
            'activities' => $getData['activities'],
            'start' => $getData['start'],
            'end' => $getData['end'],
            'total' => $getData['total'],
        ]);
    }
}
