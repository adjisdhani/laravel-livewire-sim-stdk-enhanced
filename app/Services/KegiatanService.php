<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\Activities;

class KegiatanService
{
    public function index(?string $search = '', ?int $perPage = 0) : array
    {
        $query = Activities::where(function ($query) use ($search) {
            $query->where('judul', 'like', '%' . $search . '%')
                ->orWhere('tanggal', 'like', '%' . $search . '%')
                ->orWhere('status', 'like', '%' . $search . '%');
        })->orderBy('status', 'desc');

        $total = $query->count(); // jumlah total hasil pencarian

        $activities = $query->simplePaginate($perPage);

        // hitung current page, start dan end
        $currentPage = $activities->currentPage();
        $count = $activities->count(); // jumlah item di halaman ini
        // $count = count($activities);
        $start = ($currentPage - 1) * $perPage + 1;
        $end = $start + $count - 1;

        return [
            'activities' => $activities,
            'start' => $start,
            'end'   => $end,
            'total' => $total,
        ];
    }

    public function create(array $data)
    {
        return Activities::create($data);
    }

    public function get_data(int $id)
    {
        return Activities::findOrFail($id);
    }

    public function update(array $data, int $id)
    {
        $update = Activities::findOrFail($id);

        return $update->update($data);
    }
}
