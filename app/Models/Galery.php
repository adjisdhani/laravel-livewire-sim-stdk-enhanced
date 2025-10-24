<?php

namespace App\Models;

use App\Enums\StatusEnum;
use App\Enums\TampilkanEnum;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\Activitylog\LogOptions;

class Galery extends Model
{
    use \Illuminate\Database\Eloquent\Factories\HasFactory, LogsActivity;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'users_id',
        'foto',
        'judul',
        'keterangan',
        'tampilkan',
        'tanggal',
    ];

    public function getDescriptionForEvent(string $eventName): string
    {
        return "Galery {$this->users_id} has been {$eventName}";
    }

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->useLogName('galery')
            ->logOnly([
                'users_id',
                'foto',
                'judul',
                'keterangan',
                'tampilkan',
                'tanggal',
            ])
            ->logOnlyDirty()
            ->dontSubmitEmptyLogs();
    }

    protected $casts = [
        'status' => StatusEnum::class,
    ];
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
