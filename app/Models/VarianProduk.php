<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class VarianProduk extends Model
{
    protected $table = 'varian_produk';

    protected $fillable = [
        'produk_id',
        'ram',
        'penyimpanan',
        'warna',
        'harga',
        'stok',
    ];

    /**
     * Cast tipe data supaya konsisten.
     */
    protected function casts(): array
    {
        return [
            'harga' => 'decimal:2',
            'stok'  => 'integer',
        ];
    }

    /**
     * Relasi: varian milik satu produk.
     */
    public function produk(): BelongsTo
    {
        return $this->belongsTo(Produk::class, 'produk_id');
    }

    /**
     * Label stok untuk tampilan di halaman detail.
     */
    public function getLabelStokAttribute(): string
    {
        if ($this->stok === 0) {
            return 'Habis';
        }

        if ($this->stok <= 5) {
            return 'Stok Menipis';
        }

        return 'Tersedia';
    }

    /**
     * Warna badge sesuai status stok (untuk Bootstrap).
     */
    public function getBadgeStokAttribute(): string
    {
        return match (true) {
            $this->stok === 0  => 'danger',
            $this->stok <= 5   => 'warning',
            default            => 'success',
        };
    }

    public function orderItems(): HasMany
    {
        return $this->hasMany(OrderItem::class, 'varian_produk_id');
    }

    /**
     * Cek apakah varian bisa dihapus.
     */
    public function bisaDihapus(): bool
    {
        return ! $this->orderItems()->exists();
    }

    /**
     * Deskripsi ringkas varian (untuk label).
     */
    public function getLabelAttribute(): string
    {
        return "{$this->ram} / {$this->penyimpanan} - {$this->warna}";
    }
}
