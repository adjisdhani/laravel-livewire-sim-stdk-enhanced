<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use App\Models\Cash;
use App\Models\News;
use App\Models\Galery;
use App\Enums\JabatanEnum;
use App\Enums\JenisKelamin;
use App\Models\Attendances;
use App\Models\Inventories;
use App\Enums\StatusAnggotaEnum;
use Illuminate\Notifications\Notifiable;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Support\Facades\Hash;

use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\Activitylog\LogOptions;

class User extends Authenticatable implements MustVerifyEmail
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable, LogsActivity;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'nama',
        'umur',
        'pekerjaan',
        'foto',
        'alamat',
        'no_telepon',
        'jabatan',
        'status',
        'jenis_kelamin',
        'email',
        'password',
        'provider',
        'provider_id',
    ];

    public function getDescriptionForEvent(string $eventName): string
    {
        return "User {$this->nama} has been {$eventName}";
    }

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->useLogName('user')
            ->logOnly(['nama', 'umur', 'pekerjaan', 'alamat', 'no_telepon', 'jabatan', 'status', 'jenis_kelamin', 'email'])
            ->logOnlyDirty()
            ->dontSubmitEmptyLogs();
    }

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    // protected $casts = [
    //     'jabatan' => JabatanEnum::class,
    //     'status' =>  StatusAnggotaEnum::class,
    //     'jenis_kelamin' =>  JenisKelamin::class,
    // ];

    protected $casts = [
        'jabatan' => JabatanEnum::class,
        'status' => StatusAnggotaEnum::class,
        'jenis_kelamin' => JenisKelamin::class,
        'email_verified_at' => 'datetime',
        // jangan masukkan 'password' => 'hashed' jika kamu sudah men-Hash saat pembuatan user
    ];
    public function hasManagementRoleForAnggota(): bool
    {
        return in_array($this->jabatan, [
            JabatanEnum::Ketua,
            JabatanEnum::WakilKetua,
            JabatanEnum::Sekretaris,
        ]);
    }

    public function hasManagementRoleForVerificationAnggota(): bool
    {
        return in_array($this->jabatan, [
            JabatanEnum::Ketua,
        ]);
    }

    public function hasManagementRoleForKegiatan(): bool
    {
        return in_array($this->jabatan, [
            JabatanEnum::Ketua,
            JabatanEnum::WakilKetua,
            JabatanEnum::Sekretaris,
        ]);
    }

    public function hasManagementRoleForAbsensi(): bool
    {
        return in_array($this->jabatan, [
            JabatanEnum::Sekretaris,
            JabatanEnum::Ketua,
        ]);
    }
    public function hasManagementRoleForKeuangan(): bool
    {
        return in_array($this->jabatan, [
            JabatanEnum::Bendahara,
            JabatanEnum::Ketua,
        ]);
    }
    public function hasManagementRoleForGaleri(): bool
    {
        return in_array($this->jabatan, [
            JabatanEnum::Ketua,
            JabatanEnum::WakilKetua,
        ]);
    }
    public function hasManagementRoleForInventaris(): bool
    {
        return in_array($this->jabatan, [
            JabatanEnum::Sekretaris,
            JabatanEnum::Ketua,
        ]);
    }
    public function hasManagementRoleForBerita(): bool
    {
        return in_array($this->jabatan, [
            JabatanEnum::Sekretaris,
            JabatanEnum::Ketua,
        ]);
    }
    public function hasManagementRoleForSTT(): bool
    {
        return in_array($this->jabatan, [
            JabatanEnum::Ketua,
            JabatanEnum::WakilKetua,
            JabatanEnum::Sekretaris,
            JabatanEnum::Bendahara,
            JabatanEnum::Anggota,
        ]);
    }

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            // 'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function cashes(): HasMany
    {
        return $this->hasMany(Cash::class);
    }

    public function galeries(): HasMany
    {
        return $this->hasMany(Galery::class);
    }
    public function inventories(): HasMany
    {
        return $this->hasMany(Inventories::class);
    }
    public function attendances(): HasMany
    {
        return $this->hasMany(Attendances::class);
    }
    public function news(): HasMany
    {
        return $this->hasMany(News::class);
    }

    /**
     * Mutator: setiap kali atribut password di-set, akan otomatis di-hash.
     */
    public function setPasswordAttribute($value)
    {
        // jika ada nilai, hash nilai itu; jika null/empty, pakai 'password' lalu hash
        $plain = $value ?: 'password';
        $this->attributes['password'] = Hash::needsRehash($plain) ? Hash::make($plain) : $plain;
        // Catatan: Hash::needsRehash($plain) pada kondisi ini akan return true karena $plain adalah string, 
        // jadi pendekatan lebih aman adalah selalu Hash::make untuk input plain text.
    }
}
