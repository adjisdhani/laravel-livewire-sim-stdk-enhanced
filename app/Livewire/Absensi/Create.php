<?php

namespace App\Livewire\Absensi;

use Livewire\Component;
use App\Models\User;
use App\Models\Activities;
use App\Models\Attendances;

use App\Services\AbsensiService;

class Create extends Component
{
    public $selected_users = [];
    public $activity_id;

    protected $service;

    public function boot(AbsensiService $service)
    {
        $this->service = $service;
    }

    public function save()
    {
        // ambil semua user aktif dengan jabatan pengurus/anggota
        $users = User::whereIn('jabatan', [
            'anggota',
            'ketua',
            'wakil ketua',
            'sekretaris',
            'bendahara',
        ])
            ->where('status', 'aktif')
            ->get();

        foreach ($users as $user) {
            // cek apakah absensi untuk user & activity ini sudah ada
            $exists = Attendances::where('user_id', $user->id)
                ->where('activity_id', $this->activity_id)
                ->exists();

            // kalau belum ada, baru buat
            if (!$exists) {
                Attendances::create([
                    'user_id' => $user->id,
                    'activity_id' => $this->activity_id,
                    'status' => !empty($this->selected_users[$user->id]) ? 'hadir' : 'tidak hadir',
                ]);
            }
        }

        session()->flash('message', 'Absensi berhasil dibuat.');
    }

    public function render()
    {
        $users = User::whereIn('jabatan', [
            'anggota',
            'ketua',
            'wakil ketua',
            'sekretaris',
            'bendahara',
        ])
            ->where('status', 'aktif')
            ->get();

        $activities = Activities::all();

        return view('livewire.absensi.create', [
            'users' => $users,
            'activities' => $activities,
        ]);
    }
}
