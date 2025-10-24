<?php

namespace App\Models;

use App\Enums\statusAbsensi;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\Activitylog\LogOptions;

class Attendances extends Model
{
    use HasFactory, LogsActivity;
    protected $fillable = [
        'user_id',
        'activity_id',
        'status',
    ];

    public function getDescriptionForEvent(string $eventName): string
    {
        return "Attendance {$this->user_id} & {$this->activity_id} has been {$eventName}";
    }

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->useLogName('attendances')
            ->logOnly([
                'user_id',
                'activity_id',
                'status',
            ])
            ->logOnlyDirty()
            ->dontSubmitEmptyLogs();
    }

    protected $casts = [
        'statusAbsensi' =>  statusAbsensi::class,
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function activity()
    {
        return $this->belongsTo(Activities::class, 'activity_id', 'id');
    }
}
