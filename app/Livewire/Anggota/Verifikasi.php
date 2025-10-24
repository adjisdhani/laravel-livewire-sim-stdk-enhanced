<?php

namespace App\Livewire\Anggota;

use App\Models\User;
use Livewire\Component;
use Livewire\WithPagination;

use App\Services\AnggotaService;

class Verifikasi extends Component
{
    public $view = 'index'; // kontrol tampilan
    public $perPage = 50;
    public $search = ''; // untuk pencarian
    public $selectedUser;   // data user yang dipilih

    public $nama, $email, $jabatan, $status;

    public  $anggota_id;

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
            flash()->success('Data tamu berhasil dihapus');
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
        $getData = $this->service->index_verification($this->search, $this->perPage);

        return view('livewire.anggota.verifikasi', [
            'users' => $getData['users'],
            'start' => $getData['start'],
            'end' => $getData['end'],
            'total' => $getData['total'],
        ]);
    }
}
