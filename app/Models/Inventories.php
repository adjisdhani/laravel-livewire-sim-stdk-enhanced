<?php

namespace App\Models;

use App\Enums\KondisiEnum;
use Illuminate\Database\Eloquent\Model;
use \Illuminate\Database\Eloquent\Factories\HasFactory;

use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\Activitylog\LogOptions;

class Inventories extends Model
{

    use HasFactory, LogsActivity;
    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'user_id',
        'barang',
        'harga',
        'jumlah',
        'kondisi',
        'foto',
    ];

    public function getDescriptionForEvent(string $eventName): string
    {
        return "Inventories {$this->users_id} has been {$eventName}";
    }

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->useLogName('inventories')
            ->logOnly([
                'user_id',
                'barang',
                'harga',
                'jumlah',
                'kondisi',
                'foto',
            ])
            ->logOnlyDirty()
            ->dontSubmitEmptyLogs();
    }

    protected $casts = [
        'kondisi' => KondisiEnum::class,
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
