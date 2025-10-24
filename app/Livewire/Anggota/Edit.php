<?php

namespace App\Livewire\Anggota;

use App\Models\User;
use Livewire\Component;
use App\Enums\StatusEnum;
use App\Enums\JabatanEnum;
use App\Enums\JenisKelamin;
use Livewire\WithFileUploads;
use App\Enums\StatusAnggotaEnum;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use Illuminate\Validation\Rules\Enum;

use App\Services\AnggotaService;

class Edit extends Component
{
    public $nama;
    public $email;
    public $umur;
    public $pekerjaan;
    public $alamat;
    public $no_telepon;
    public $jabatan;
    public $status;
    public $jenis_kelamin;
    public $foto;

    public $currentFoto; // preview gambar lama

    public $id;
    protected $service;

    use WithFileUploads;

    public function boot(AnggotaService $service)
    {
        $this->service = $service;
    }

    public function mount($id)
    {
        $user = $this->service->get_data($id);

        $this->id = $id;
        $this->nama = $user->nama;
        $this->email = $user->email;
        $this->umur = $user->umur;
        $this->pekerjaan = $user->pekerjaan;
        $this->alamat = $user->alamat;
        $this->no_telepon = $user->no_telepon;
        $this->jabatan = $user->jabatan;
        $this->status = $user->status;
        $this->jenis_kelamin = $user->jenis_kelamin;
        // $this->foto = $user->foto;
    }

    public function updateanggota()
    {
        $rules = [
            'nama' => 'nullable|min:5|max:200|string',
            'email' => 'nullable|email|unique:users,email,' . $this->id,
            'umur' => 'nullable|integer|min:1|max:100',
            'pekerjaan' => 'nullable|string|max:100',
            'alamat' => 'nullable|string|max:255',
            'no_telepon' => 'nullable|string|max:14|min:8',
            'jabatan' => ['required', new Enum(JabatanEnum::class)],
            'status' => ['required', new Enum(StatusAnggotaEnum::class)],
            'jenis_kelamin' => ['nullable', new Enum(JenisKelamin::class)],
            'foto' => [
                'nullable',
                'image',
                'max:4048',
                function ($attribute, $value, $fail) {
                    $image = getimagesize($value->getRealPath());
                    $width  = $image[0];
                    $height = $image[1];

                    if ($height >= $width) {
                        $fail('Foto tidak boleh portrait. Harus berbentuk landscape.');
                    }
                },
            ],
        ];
        $messages = [
            'nama.required' => 'Nama lengkap harus diisi',
            'nama.min' => 'Nama lengkap minimal 5 karakter',
            'email.required' => 'Email harus diisi',
            'email.email' => 'Email tidak valid',
            'email.unique' => 'Email sudah terdaftar',
            'umur.integer' => 'Umur harus berupa angka',
            'umur.min' => 'Umur minimal 1 tahun',
            'umur.max' => 'Umur maksimal 100 tahun',
            'pekerjaan.string' => 'Pekerjaan harus berupa string',
            'pekerjaan.max' => 'Pekerjaan maksimal 100 karakter',
            'alamat.string' => 'Alamat harus berupa string',
            'alamat.max' => 'Alamat maksimal 255 karakter',
            'no_telepon.string' => 'No telepon harus berupa string',
            'no_telepon.max' => 'No telepon maksimal 14 karakter',
            'no_telepon.min' => 'No telepon minimal 8 karakter',
            'jabatan.required' => 'Jabatan harus diisi',
            'jabatan.enum' => 'Jabatan tidak valid',
            'status.required' => 'Status harus diisi',
            'status.enum' => 'Status tidak valid',
            'jenis_kelamin.enum' => 'Jenis kelamin tidak valid',
            'foto.image' => 'Foto profil harus berupa gambar',
            'foto.max' => 'Foto profil maksimal 4MB',
            'foto.dimensions' => 'Foto profil harus memiliki rasio 3:2',
        ];
        $validated = $this->validate($rules, $messages);

        $user = $this->service->get_data($this->id);

        if ($this->foto instanceof UploadedFile) {
            // Hapus foto lama jika ada
            if ($user->foto) {
                File::delete(public_path($user->foto));
            }

            // Simpan foto baru
            $filename = $this->foto->store('', 'public');
            $validated['foto'] = '/uploads/' . $filename;
        } else {
            unset($validated['foto']);
        }

        try {
            $this->service->update($validated, $this->id);
            flash()->success('Data anggota berhasil diupdate!');
        } catch (\Throwable $th) {
            flash()->error('Data anggota gagal diupdate!'. $th);
            return;
        }

        return redirect()->route('anggota.index');
    }
    public function render()
    {
        return view('livewire.anggota.edit');
    }
}
