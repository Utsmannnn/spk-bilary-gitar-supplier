<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Pengiriman extends Model
{
    protected $table = 'pengirimans';

    protected $fillable = [
        'alternatif_id',
        'tanggal_kirim',
        'lama_kirim',
        'kualitas',
        'harga',
        'garansi',
        'kapasitas_pcs',
        'catatan',
        'status_rekap',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_kirim' => 'date',
            'lama_kirim' => 'float',
            'kualitas' => 'integer',
            'harga' => 'integer',
            'garansi' => 'integer',
            'kapasitas_pcs' => 'integer',
        ];
    }

    public function alternatif(): BelongsTo
    {
        return $this->belongsTo(Alternatif::class, 'alternatif_id');
    }
}
