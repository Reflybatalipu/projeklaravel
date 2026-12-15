<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RiwayatKetuaRw extends Model
{
    protected $table = 'riwayat_ketua_rw';

    protected $fillable = [
        'rukun_warga_id',
        'nama_ketua_lama',
        'nama_ketua_baru',
        'diubah_oleh',
    ];

    public function rukunWarga()
    {
        return $this->belongsTo(RukunWarga::class, 'rukun_warga_id');
    }

    public function admin()
    {
        return $this->belongsTo(User::class, 'diubah_oleh');
    }
}