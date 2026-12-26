<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;

class ArsipAkte extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'arsip_akte';

    protected $fillable = [
        'nomor_perkara',
        'nomor_akta_cerai',
        'jenis_perkara',
        'nama_suami',
        'nik_suami',
        'nama_istri',
        'nik_istri',
        'tanggal_putusan',
        'tanggal_akta_cerai',
        'tahun_perkara',
        'lokasi_rak',
        'lokasi_baris',
        'lokasi_box',
        'catatan_fisik',
        'file_akta_pdf',
        'status',
    ];

    protected $casts = [
        'tanggal_putusan' => 'date',
        'tanggal_akta_cerai' => 'date',
        'tahun_perkara' => 'integer',
    ];

    public function pengambilan(): HasOne
    {
        return $this->hasOne(PengambilanAkte::class, 'arsip_akte_id');
    }

    public function getLokasiLengkapAttribute(): string
    {
        $parts = array_filter([
            $this->lokasi_rak ? $this->lokasi_rak : null,
            $this->lokasi_baris ? $this->lokasi_baris : null,
            $this->lokasi_box ? $this->lokasi_box : null,
        ]);

        return !empty($parts) ? implode(' / ', $parts) : '-';
    }

    public function scopeSearch($query, $keyword)
    {
        if (empty($keyword)) {
            return $query;
        }

        $term = '%' . trim($keyword) . '%';

        return $query->where(function ($q) use ($term) {
            $q->where('nomor_perkara', 'like', $term)
              ->orWhere('nomor_akta_cerai', 'like', $term)
              ->orWhere('nama_suami', 'like', $term)
              ->orWhere('nama_istri', 'like', $term)
              ->orWhere('nik_suami', 'like', $term)
              ->orWhere('nik_istri', 'like', $term)
              ->orWhere('lokasi_rak', 'like', $term)
              ->orWhere('lokasi_box', 'like', $term);
        });
    }
}

