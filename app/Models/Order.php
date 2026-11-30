<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class Order extends Model
{
    public const STATUS_PENDING = 'pending';
    public const STATUS_WAITING_VERIFICATION = 'waiting_verification';
    public const STATUS_PAID = 'paid';
    public const STATUS_SHIPPED = 'shipped';
    public const STATUS_COMPLETED = 'completed';
    public const STATUS_CANCELLED = 'cancelled';

    protected $fillable = [
        'user_id',
        'order_code',
        'status',
        'payment_method',
        'subtotal',
        'shipping_cost',
        'shipping_method_id',
        'shipping_service',
        'total_amount',
        'recipient_name',
        'recipient_phone',
        'shipping_address',
        'shipping_city',
        'shipping_province',
        'shipping_postal_code',
    ];

    protected function casts(): array
    {
        return [
            'subtotal' => 'decimal:2',
            'shipping_cost' => 'decimal:2',
            'total_amount' => 'decimal:2',
        ];
    }

    /**
     * Daftar rekening bank / e-wallet tujuan toko.
     */
    public static function bankAccounts(): array
    {
        return [
            'Bank BRI' => [
                'bank' => 'Bank BRI',
                'account_number' => '057701066993505',
                'account_name' => 'Dhani Ramadhani',
            ],
            'Bank Jago' => [
                'bank' => 'Bank Jago',
                'account_number' => '105082879730',
                'account_name' => 'Dhani Ramadhani',
            ],
            'Shopeepay' => [
                'bank' => 'Shopeepay',
                'account_number' => '085707696940',
                'account_name' => 'Dhani Ramadhani',
            ],
        ];
    }

    /**
     * Daftar label status pesanan.
     */
    public static function statusLabels(): array
    {
        return [
            self::STATUS_PENDING => 'Belum Bayar',
            self::STATUS_WAITING_VERIFICATION => 'Menunggu Verifikasi',
            self::STATUS_PAID => 'Diproses',
            self::STATUS_SHIPPED => 'Dikirim',
            self::STATUS_COMPLETED => 'Selesai',
            self::STATUS_CANCELLED => 'Dibatalkan',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class, 'order_id');
    }

    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class, 'order_id');
    }

    public function latestPayment(): HasOne
    {
        return $this->hasOne(Payment::class, 'order_id')->latestOfMany();
    }

    public function shipment(): HasOne
    {
        return $this->hasOne(Shipment::class, 'order_id');
    }

    public function shippingMethod(): BelongsTo
    {
        return $this->belongsTo(ShippingMethod::class);
    }

    public function stockTransactions(): HasMany
    {
        return $this->hasMany(StockTransaction::class, 'order_id');
    }

    public function getStatusLabelAttribute(): string
    {
        return self::statusLabels()[$this->status] ?? ucfirst($this->status);
    }

    public function getStatusBadgeAttribute(): string
    {
        return match ($this->status) {
            self::STATUS_PENDING => 'warning text-dark',
            self::STATUS_WAITING_VERIFICATION => 'info text-dark',
            self::STATUS_PAID => 'primary',
            self::STATUS_SHIPPED => 'secondary',
            self::STATUS_COMPLETED => 'success',
            self::STATUS_CANCELLED => 'danger',
            default => 'secondary',
        };
    }

    public function getBatasBayarAttribute(): Carbon
    {
        return $this->created_at->copy()->addHours(24);
    }

    public function getBankInfoAttribute(): ?array
    {
        return self::bankAccounts()[$this->payment_method] ?? null;
    }

    /**
     * Cek apakah pesanan pending sudah melewati batas 24 jam.
     * Jika ya, batalkan otomatis dan kembalikan stok varian.
     */
    public function cekDanBatalkanJikaKedaluwarsa(): bool
    {
        if ($this->status !== self::STATUS_PENDING) {
            return false;
        }

        if (now()->lessThan($this->batas_bayar)) {
            return false;
        }

        return DB::transaction(function () {
            $lockedOrder = self::with('items')->where('id', $this->id)->lockForUpdate()->first();

            if (! $lockedOrder || $lockedOrder->status !== self::STATUS_PENDING) {
                return false;
            }

            if (now()->lessThan($lockedOrder->batas_bayar)) {
                return false;
            }

            $lockedOrder->update(['status' => self::STATUS_CANCELLED]);

            foreach ($lockedOrder->items as $item) {
                $varian = VarianProduk::where('id', $item->varian_produk_id)->lockForUpdate()->first();
                if ($varian) {
                    $varian->increment('stok', $item->quantity);
                }

                StockTransaction::create([
                    'varian_produk_id' => $item->varian_produk_id,
                    'order_id' => $lockedOrder->id,
                    'type' => StockTransaction::TYPE_IN,
                    'quantity' => $item->quantity,
                    'notes' => 'Auto-cancel: batas waktu pembayaran 24 jam berakhir (' . $lockedOrder->order_code . ')',
                ]);
            }

            $this->refresh();

            return true;
        });
    }
}
