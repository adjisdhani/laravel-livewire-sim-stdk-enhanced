<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\User;
use App\Models\Activities;
use App\Models\Attendances;

class AbsensiService
{
    public function index(?string $search = '', ?int $perPage = 0) : array
    {
        $activities = Activities::query()
            ->when($search, function ($query) use ($search) {
                $query->where('judul', 'like', '%' . $search . '%')
                    ->orWhere('status', 'like', '%' . $search . '%');
            })
            ->withCount([
                'absensi as jumlah_hadir' => fn($q) => $q->where('status', 'hadir'),
                'absensi as jumlah_tidak_hadir' => fn($q) => $q->where('status', 'tidak hadir'),
            ])
            ->orderBy('tanggal', 'desc')
            ->paginate($perPage);

        return [
            'activities' => $activities,
            'total' => $activities->total(),
            'start' => $activities->firstItem(),
            'end' => $activities->lastItem(),
        ];
    }

    public function show_list($activity, ?string $search = '', ?int $perPage = 0)
    {
        $absensi = $activity
            ->absensi()
            ->with('user')
            ->when($search, function ($query)  use ($search) {
                $query->whereHas('user', function ($q) use ($search) {
                    $q->where('nama', 'like', '%' . $search . '%')
                        ->orWhere('jabatan', 'like', '%' . $search . '%');
                });
            })
            ->paginate($perPage);
        
            return $absensi;
    }

    public function create(array $data)
    {
        return Activities::create($data);
    }

    public function get_data_activity(int $id)
    {
        return Activities::findOrFail($id);
    }

    public function update(array $data, int $id)
    {
        $update = Activities::findOrFail($id);

        return $update->update($data);
    }
}
