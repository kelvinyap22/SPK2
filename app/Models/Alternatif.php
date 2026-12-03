<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Alternatif extends Model
{
    protected $table = 'alternatifs';

    protected $fillable = [
        'kode_alternatif',
        'nama',
        'kelas',
        'jurusan',
        'gaji',
        'jarak',
    ];

    protected $casts = [
        'gaji' => 'integer',
        'jarak' => 'float',
    ];

    public function penilaians(): HasMany
    {
        return $this->hasMany(Penilaian::class, 'alternatif_id');
    }

    public function kriterias(): BelongsToMany
    {
        return $this->belongsToMany(Kriteria::class, 'penilaians', 'alternatif_id', 'kriteria_id')
            ->withPivot('nilai')
            ->withTimestamps();
    }

    public function hasilPerhitungans(): HasMany
    {
        return $this->hasMany(HasilPerhitungan::class, 'alternatif_id');
    }
}
