<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Surat extends Model
{
    protected $fillable = [
        'kode_unik',
        'nomor_surat',
        'jenis_surat',
        'nama_penerima',
        'perihal',
        'isi_surat',
        'tanggal',
        'penandatangan',
    ];

    protected $casts = [
        'tanggal' => 'date',
    ];

    protected static function boot()
    {
        parent::boot();
        static::creating(function ($model) {
            if (!$model->kode_unik) {
                $model->kode_unik = strtoupper(\Illuminate\Support\Str::random(10));
            }
        });
    }
}
