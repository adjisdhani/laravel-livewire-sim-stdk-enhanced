<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\Activitylog\LogOptions;

class Cash extends Model
{
    use HasFactory, LogsActivity;


    protected $fillable = [
        'user_id',
        'activity_id',
        'pemasukan',
        'pengeluaran',
        'tanggal',
    ];

    public function getDescriptionForEvent(string $eventName): string
    {
        return "Cash {$this->user_id} & {$this->activity_id} has been {$eventName}";
    }

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->useLogName('cash')
            ->logOnly([
                'user_id',
                'activity_id',
                'pemasukan',
                'pengeluaran',
                'tanggal',
            ])
            ->logOnlyDirty()
            ->dontSubmitEmptyLogs();
    }

    public function getPemasukanFormattedAttribute()
    {
        return 'Rp ' . number_format($this->pemasukan, 0, ',', '.');
    }

    public function getPengeluaranFormattedAttribute()
    {
        return 'Rp ' . number_format($this->pengeluaran, 0, ',', '.');
    }

    public function getTotalFormattedAttribute()
    {
        $total = $this->pemasukan - $this->pengeluaran;
        return 'Rp ' . number_format($total, 0, ',', '.');
    }




    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function activity(): BelongsTo
    {
        return $this->belongsTo(Activities::class);
    }
}
