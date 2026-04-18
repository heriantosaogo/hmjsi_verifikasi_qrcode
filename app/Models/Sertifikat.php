<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Sertifikat extends Model
{
    protected $fillable = [
        'kode_unik',
        'nama_peserta',
        'nama_kegiatan',
        'jenis_kegiatan',
        'tanggal_kegiatan',
        'penyelenggara',
        'penandatangan',
    ];

    protected $casts = [
        'tanggal_kegiatan' => 'date',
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
