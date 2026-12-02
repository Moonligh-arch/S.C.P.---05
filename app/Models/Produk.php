<?php

namespace App\Models;

use App\Enums\KategoriProduk;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Storage;

class Produk extends Model
{
    protected $table = 'produk';

    protected $fillable = [
        'merek_id',
        'nama',
        'kategori',
        'deskripsi',
        'gambar',
    ];

    protected function casts(): array
    {
        return [
            'kategori' => KategoriProduk::class,
        ];
    }

    public function merek(): BelongsTo
    {
        return $this->belongsTo(Merek::class, 'merek_id');
    }

    public function varian(): HasMany
    {
        return $this->hasMany(VarianProduk::class, 'produk_id');
    }

    public function spesifikasi(): HasMany
    {
        return $this->hasMany(SpesifikasiProduk::class, 'produk_id')->orderBy('urutan');
    }

    public function ulasan(): HasMany
    {
        return $this->hasMany(Ulasan::class, 'produk_id');
    }

    public function orderItems(): HasMany
    {
        return $this->hasMany(OrderItem::class, 'produk_id');
    }

    public function bisaDihapus(): bool
    {
        return ! $this->orderItems()->exists();
    }

    public function getRatingRataAttribute(): ?float
    {
        return (float) ($this->ulasan_avg_rating ?? $this->ulasan()->avg('rating') ?? 0);
    }

    public function getJumlahUlasanAttribute(): int
    {
        return (int) ($this->ulasan_count ?? $this->ulasan()->count() ?? 0);
    }

    public function getHargaMulaiAttribute(): ?float
    {
        return (float) ($this->varian_min_harga ?? $this->varian()->min('harga') ?? 0);
    }

    public function getTotalStokAttribute(): int
    {
        return (int) ($this->varian_sum_stok ?? $this->varian()->sum('stok') ?? 0);
    }

    public function getGambarUrlAttribute(): string
    {
        if ($this->gambar && Storage::disk('public')->exists($this->gambar)) {
            return asset('storage/' . $this->gambar);
        }

        if ($this->gambar && file_exists(public_path($this->gambar))) {
            return asset($this->gambar);
        }

        return asset('images/placeholder.png');
    }

    public function hapusGambar(): void
    {
        if ($this->gambar && Storage::disk('public')->exists($this->gambar)) {
            Storage::disk('public')->delete($this->gambar);
        }
    }

    protected static function booted(): void
    {
        static::deleting(function (Produk $produk) {
            $produk->hapusGambar();
        });
    }
}
