<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Produk extends Model
{
    use HasFactory;

    protected $table = 'produks';

    protected $primaryKey = 'id_produk';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'id_produk',
        'gambar',
        'nama_produk',
        'kategori',
        'harga',
        'stok',
        'deskripsi',
    ];

    /**
     * Gunakan id_produk untuk route model binding (/admin/produk/{produk}/edit).
     */
    public function getRouteKeyName(): string
    {
        return 'id_produk';
    }

    /**
     * Mengambil URL gambar yang valid baik dari folder public/ maupun storage/app/public/.
     */
    public function getGambarUrlAttribute(): string
    {
        if (!$this->gambar) {
            return asset('images/no-image.png');
        }

        if (str_starts_with($this->gambar, 'http://') || str_starts_with($this->gambar, 'https://')) {
            return $this->gambar;
        }

        $cleanPath = ltrim($this->gambar, '/');

        // Jika path mengarah ke storage/..., cek di disk 'public'
        if (str_starts_with($cleanPath, 'storage/')) {
            $diskPath = substr($cleanPath, strlen('storage/'));
            if (Storage::disk('public')->exists($diskPath)) {
                return asset('storage/' . $diskPath);
            }
        }

        // Hapus prefix 'public/' jika ada, lalu cek di folder public/
        $publicRelative = preg_replace('#^public/#', '', $cleanPath);
        if (file_exists(public_path($publicRelative))) {
            return asset($publicRelative);
        }

        // Fallback cek langsung di disk 'public'
        if (Storage::disk('public')->exists($publicRelative)) {
            return asset('storage/' . $publicRelative);
        }

        return asset($publicRelative);
    }
}