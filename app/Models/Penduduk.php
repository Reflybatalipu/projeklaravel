<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Penduduk extends Model
{
    protected $table = 'penduduks';

    protected $fillable = [
        'kartu_keluarga_id',
        'nik',
        'nama_lengkap',
        'hubungan_keluarga',
        'jenis_kelamin',
        'tempat_lahir',
        'tanggal_lahir',
        'agama',
        'pendidikan',
        'pekerjaan',    
        'status_perkawinan',
        'status_kependudukan'
    ];

    protected $casts = [
        'tanggal_lahir' => 'date',
        ];

    public function kartuKeluarga()
    {
        return $this->belongsTo(KartuKeluarga::class);
    }

    public function scopeAktif($query)
    {
        return $query->where('status_kependudukan', 'aktif');
    }

    public function punyaPengajuanMenunggu(): bool
    {
        return Pengajuan::where('penduduk_id', $this->id)
            ->whereIn('status', Pengajuan::STATUS_BERJALAN)
            ->exists();
    }
}
