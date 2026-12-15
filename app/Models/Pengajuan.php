<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pengajuan extends Model
{
     protected $fillable = [
        'kartu_keluarga_id', 
        'jenis', 
        'penduduk_id', 
        'kartu_keluarga_tujuan_id',
        'data', 
        'keterangan', 
        'status', 
        'catatan_rw', 
        'diproses_oleh', 
        'diproses_at',
    ];

    protected $casts = [
        'data' => 'array',
        'diproses_at' => 'datetime',
    ];

    public function kartuKeluarga()
    {
        return $this->belongsTo(KartuKeluarga::class);
    }

    public function kartuKeluargaTujuan()
    {
        return $this->belongsTo(KartuKeluarga::class, 'kartu_keluarga_tujuan_id');
    }

    public function penduduk()
    {
        return $this->belongsTo(Penduduk::class);
    }

    public function pemroses()
    {
        return $this->belongsTo(User::class, 'diproses_oleh');
    }

    public const JENIS = ['meninggal', 'mutasi'];

    public const STATUS_MENUNGGU_RW = 'menunggu_rw';

    public const STATUS_DITOLAK_RW = 'ditolak_rw';

    public const STATUS_MENUNGGU_KK_TUJUAN = 'menunggu_kk_tujuan';

    public const STATUS_DITOLAK_KK_TUJUAN = 'ditolak_kk_tujuan';
    
    public const STATUS_SELESAI = 'selesai';

    public const STATUS_BERJALAN = [
        self::STATUS_MENUNGGU_RW,
        self::STATUS_MENUNGGU_KK_TUJUAN,
    ];
}
