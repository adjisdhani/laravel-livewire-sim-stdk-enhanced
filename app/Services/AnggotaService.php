<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\User;

class AnggotaService
{
    public function index(?string $search = '', ?int $perPage = 0) : array
    {
        $query = User::where(function ($query) use ($search) {
            $query->where('nama', 'like', '%' . $search . '%')
                ->orWhere('email', 'like', '%' . $search . '%')
                ->orWhere('status', 'like', '%' . $search . '%')
                ->orWhere('jabatan', 'like', '%' . $search . '%');
        })
            ->whereIn('jabatan', ['ketua', 'wakil ketua', 'sekretaris', 'bendahara', 'anggota']) // filter hanya jabatan tertentu
            ->orderByRaw("FIELD(jabatan, 'ketua', 'wakil ketua', 'sekretaris', 'bendahara', 'anggota')")
            ->orderByRaw("FIELD(status, 'aktif', 'tidak aktif', 'menikah', 'meninggal')"); // urutkan berdasarkan status

        $total = $query->count();

        $users = $query->simplePaginate($perPage);

        $currentPage = $users->currentPage();
        $count = $users->count();
        $start = ($currentPage - 1) * $perPage + 1;
        $end = $start + $count - 1;

        return [
            'users' => $users,
            'start' => $start,
            'end'   => $end,
            'total' => $total,
        ];
    }

    public function create(array $data)
    {
        return User::create($data);
    }

    public function get_data(int $id)
    {
        return User::findOrFail($id);
    }

    public function update(array $data, int $id)
    {
        $update = User::findOrFail($id);

        return $update->update($data);
    }

    public function index_verification(?string $search = '', ?int $perPage = 0) : array
    {
        $query = User::where(function ($query) use ($search) {
            $query->where('nama', 'like', '%' . $search . '%')
                ->orWhere('email', 'like', '%' . $search . '%')
                ->orWhere('status', 'like', '%' . $search . '%')
                ->orWhere('jabatan', 'like', '%' . $search . '%');
        })
            ->whereIn('jabatan', ['tamu']) // filter hanya jabatan tertentu
            ->orderByRaw("FIELD(jabatan,'tamu')");
        $total = $query->count(); // jumlah total hasil pencarian

        $users = $query->simplePaginate($perPage);

        // hitung current page, start dan end
        $currentPage = $users->currentPage();
        $count = $users->count(); // jumlah item di halaman ini
        $start = ($currentPage - 1) * $perPage + 1;
        $end = $start + $count - 1;

        return [
            'users' => $users,
            'start' => $start,
            'end'   => $end,
            'total' => $total,
        ];
    }
}
