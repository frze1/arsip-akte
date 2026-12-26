<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Storage;

class PengambilanAkte extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'pengambilan_akte';

    protected $fillable = [
        'arsip_akte_id',
        'petugas_id',
        'nama_pengambil',
        'nik_pengambil',
        'hubungan_pengambil',
        'nomor_hp',
        'foto_wajah',
        'foto_berkas',
        'tanggal_pengambilan',
        'catatan',
    ];

    protected $casts = [
        'tanggal_pengambilan' => 'datetime',
    ];

    public function arsip(): BelongsTo
    {
        return $this->belongsTo(ArsipAkte::class, 'arsip_akte_id');
    }

    public function petugas(): BelongsTo
    {
        return $this->belongsTo(User::class, 'petugas_id');
    }

    public function getFotoWajahUrlAttribute(): ?string
    {
        return $this->foto_wajah ? Storage::url($this->foto_wajah) : null;
    }

    public function getFotoBerkasUrlAttribute(): ?string
    {
        return $this->foto_berkas ? Storage::url($this->foto_berkas) : null;
    }
}

