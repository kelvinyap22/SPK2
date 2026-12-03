<?php

namespace App\Models;

use App\Services\KriteriaScoreConverter;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Kriteria extends Model
{
    protected $table = 'kriterias';

    protected $fillable = [
        'kode',
        'nama',
        'sifat',
        'bobot_awal',
        'bobot',
        'keterangan',
    ];

    protected $casts = [
        'bobot_awal' => 'integer',
        'bobot' => 'float',
    ];

    public function penilaians(): HasMany
    {
        return $this->hasMany(Penilaian::class, 'kriteria_id');
    }

    public function alternatifs(): BelongsToMany
    {
        return $this->belongsToMany(Alternatif::class, 'penilaians', 'kriteria_id', 'alternatif_id')
            ->withPivot('nilai')
            ->withTimestamps();
    }

    public function autoInputType(): ?string
    {
        return app(KriteriaScoreConverter::class)->detectAutoType($this);
    }
}
