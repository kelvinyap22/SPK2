<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Perhitungan extends Model
{
    protected $table = 'perhitungans';

    protected $fillable = [
        'user_id',
        'nama_sesi',
        'kuota_penerima',
        'detail_proses',
    ];

    protected $casts = [
        'user_id' => 'integer',
        'kuota_penerima' => 'integer',
        'detail_proses' => 'array',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function hasils(): HasMany
    {
        return $this->hasMany(HasilPerhitungan::class, 'perhitungan_id')->orderBy('peringkat');
    }
}
