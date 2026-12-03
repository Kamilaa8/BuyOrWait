<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Analysis extends Model
{
    protected $fillable = [
        'nama_barang',
        'kebutuhan',
        'urgensi',
        'kemampuan_keuangan',
        'nilai_prioritas',
        'rekomendasi',
    ];

    protected function casts(): array
    {
        return [
            'kebutuhan' => 'integer',
            'urgensi' => 'integer',
            'kemampuan_keuangan' => 'integer',
            'nilai_prioritas' => 'decimal:2',
        ];
    }
}
