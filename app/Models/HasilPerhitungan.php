<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class HasilPerhitungan extends Model
{
    protected $table = 'hasil_perhitungans';

    protected $fillable = [
        'perhitungan_id',
        'alternatif_id',
        'd_plus',
        'd_minus',
        'nilai_preferensi',
        'peringkat',
        'status_kelayakan',
    ];

    protected $casts = [
        'd_plus' => 'float',
        'd_minus' => 'float',
        'nilai_preferensi' => 'float',
        'peringkat' => 'integer',
    ];

    public function perhitungan(): BelongsTo
    {
        return $this->belongsTo(Perhitungan::class, 'perhitungan_id');
    }

    public function alternatif(): BelongsTo
    {
        return $this->belongsTo(Alternatif::class, 'alternatif_id');
    }
}
