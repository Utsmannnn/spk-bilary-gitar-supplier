<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Alternatif extends Model
{
    protected $fillable = ['kode', 'nama_supplier', 'keterangan'];

    public function penilaians()
    {
        return $this->hasMany(Penilaian::class);
    }
}