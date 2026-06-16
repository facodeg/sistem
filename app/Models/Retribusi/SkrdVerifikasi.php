<?php

namespace App\Models\Retribusi;

use App\Models\Auth\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class SkrdVerifikasi extends Model
{
    use HasFactory;

    protected $table = 't_skrd_verifikasi';

    protected $fillable = [
        'skrd_type',
        'skrd_id',
        'peran',
        'user_id',
        'keputusan',
        'catatan',
        'diputuskan_pada',
    ];

    protected $casts = [
        'diputuskan_pada' => 'datetime',
    ];

    public function skrd(): MorphTo
    {
        return $this->morphTo('skrd', 'skrd_type', 'skrd_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
