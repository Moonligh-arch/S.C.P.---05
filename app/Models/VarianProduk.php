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

    protected function casts(): array
    {
        return [
            'harga' => 'decimal:2',
            'stok'  => 'integer',
        ];
    }

    public function produk(): BelongsTo
    {
        return $this->belongsTo(Produk::class, 'produk_id');
    }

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

    public function bisaDihapus(): bool
    {
        return ! $this->orderItems()->exists();
    }

    public function getLabelAttribute(): string
    {
        return "{$this->ram} / {$this->penyimpanan} - {$this->warna}";
    }
}
