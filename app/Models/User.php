<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;


class User extends Authenticatable
{
    protected $fillable = [
        'nama',
        'username',
        'password',
        'peran',
        'rukun_warga_id',
        'status_verifikasi',
        'verified_at',      
        'verified_by',      
        'alasan_penolakan',
        'is_active'  
    ];

    protected $casts = [
        'verified_at' => 'datetime',
        ];

    public function kartuKeluarga()
    {
        return $this->hasOne(KartuKeluarga::class);
    }

    public function rw()
    {
        return $this->belongsTo(RukunWarga::class, 'rukun_warga_id');
    }

     public function verifikator()
    {
        return $this->belongsTo(User::class, 'verified_by');
    }

    public function isWarga(): bool
    {
        return $this->peran === 'warga';
    }

    public function isRw(): bool
    {
        return in_array($this->peran, ['rw', 'ketua_rw']);
    }

    public function isAdmin(): bool
    {
        return $this->peran === 'admin';
    }

     public function isPending(): bool
    {
        return $this->status_verifikasi === 'pending';
    }

    public function isTerverifikasi(): bool
    {
        return $this->status_verifikasi === 'terverifikasi';
    }

    public function isDitolak(): bool
    {
        return $this->status_verifikasi === 'ditolak';
    }

    public function verifier()
    {
        return $this->belongsTo(User::class, 'verified_by');
    }
}
