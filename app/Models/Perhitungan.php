<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Perhitungan extends Model
{
    protected $table = 'perhitungans';

    protected $fillable = [
        'nama_sesi',
        'kuota_penerima',
        'detail_proses',
    ];

    protected $casts = [
        'kuota_penerima' => 'integer',
        'detail_proses' => 'array',
    ];

    public function hasils(): HasMany
    {
        return $this->hasMany(HasilPerhitungan::class, 'perhitungan_id')->orderBy('peringkat');
    }
}
