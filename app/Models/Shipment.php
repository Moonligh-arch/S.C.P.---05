<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Shipment extends Model
{
    public const STATUS_PACKED = 'packed';

    public const STATUS_HANDED_TO_COURIER = 'handed_to_courier';

    public const STATUS_PICKED_UP = 'picked_up';

    public const STATUS_SORTING = 'sorting';

    public const STATUS_IN_TRANSIT = 'in_transit';

    public const STATUS_DESTINATION_SORTING = 'destination_sorting';

    public const STATUS_OUT_FOR_DELIVERY = 'out_for_delivery';

    public const STATUS_DELIVERED = 'delivered';

    protected $fillable = [
        'order_id',
        'courier_user_id',
        'courier',
        'tracking_number',
        'status',
        'shipped_at',
        'delivered_at',
    ];

    public static function statusLabels(): array
    {
        return [
            self::STATUS_PACKED => 'Sedang Dipacking',
            self::STATUS_HANDED_TO_COURIER => 'Diserahkan ke Jasa Kurir',
            self::STATUS_PICKED_UP => 'Paket Diambil Kurir',
            self::STATUS_SORTING => 'Tiba di Tempat Sortir',
            self::STATUS_IN_TRANSIT => 'Dalam Perjalanan',
            self::STATUS_DESTINATION_SORTING => 'Tiba di Sortir Tujuan',
            self::STATUS_OUT_FOR_DELIVERY => 'Sedang Diantar ke Penerima',
            self::STATUS_DELIVERED => 'Selesai',
        ];
    }

    public static function courierStatusLabels(): array
    {
        return [
            self::STATUS_PICKED_UP => self::statusLabels()[self::STATUS_PICKED_UP],
            self::STATUS_SORTING => self::statusLabels()[self::STATUS_SORTING],
            self::STATUS_IN_TRANSIT => self::statusLabels()[self::STATUS_IN_TRANSIT],
            self::STATUS_DESTINATION_SORTING => self::statusLabels()[self::STATUS_DESTINATION_SORTING],
            self::STATUS_OUT_FOR_DELIVERY => self::statusLabels()[self::STATUS_OUT_FOR_DELIVERY],
            self::STATUS_DELIVERED => self::statusLabels()[self::STATUS_DELIVERED],
        ];
    }

    protected function casts(): array
    {
        return [
            'shipped_at' => 'datetime',
            'delivered_at' => 'datetime',
        ];
    }

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class, 'order_id');
    }

    public function courierUser(): BelongsTo
    {
        return $this->belongsTo(User::class, 'courier_user_id');
    }

    public function trackingEvents(): HasMany
    {
        return $this->hasMany(ShipmentTrackingEvent::class)->latest();
    }

    public function canCourierUpdate(): bool
    {
        return $this->status !== self::STATUS_PACKED
            && $this->status !== self::STATUS_DELIVERED
            && array_key_exists($this->status, self::statusLabels());
    }
}
