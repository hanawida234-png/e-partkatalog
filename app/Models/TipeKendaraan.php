<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class TipeKendaraan extends Model
{
    protected $table = 'tipe_kendaraan';

    protected $fillable = [
        'nama',
        'kode_tipe_kendaraan',
        'nomor_model',
        'nomor_unit',
        'tahun_produksi',
        'deskripsi',
        'gambar',
        'id_model',
        'id_kategori',
    ];

    public function getGambarUrlAttribute(): ?string
    {
        if (!$this->gambar) {
            return null;
        }

        // Jika sudah berupa URL lengkap, gunakan langsung.
        if (Str::startsWith($this->gambar, ['http://', 'https://'])) {
            return $this->gambar;
        }

        // File lama berawalan storage/: gunakan lokal jika masih ada, jika tidak arahkan ke Supabase.
        if (Str::startsWith($this->gambar, 'storage/')) {
            $relativePath = substr($this->gambar, strlen('storage/'));

            if (Storage::disk('public')->exists($relativePath)) {
                return asset($this->gambar);
            }

            return Storage::disk('supabase')->url($relativePath);
        }

        // File baru yang tersimpan langsung di Supabase Storage (tanpa remote HEAD check).
        return Storage::disk('supabase')->url($this->gambar);
    }

    public function model()
    {
        return $this->belongsTo(VehicleModel::class, 'id_model');
    }

    public function kategori()
    {
        return $this->belongsTo(Kategori::class, 'id_kategori');
    }

    public function spareparts()
    {
        return $this->belongsToMany(
            Sparepart::class,
            'tipekendaraan_sparepart',
            'tipekendaraan_id',
            'sparepart_id'
        )->withTimestamps();
    }
}
