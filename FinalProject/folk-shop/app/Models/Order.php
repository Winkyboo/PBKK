<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Order extends Model
{
    use HasFactory;

    public const STATUS_PENDING_PAYMENT = 'pending_payment';
    public const STATUS_PROCESSING = 'processing';
    public const STATUS_SHIPPED = 'shipped';
    public const STATUS_COMPLETED = 'completed';
    public const STATUS_CANCELLED = 'cancelled';

    public const SHIPPING_OPTIONS = [
        'hemat' => [
            'label' => 'Hemat (SiCepat Halu · 3–5 hari)',
            'cost' => 10000,
        ],
        'reguler' => [
            'label' => 'Reguler (J&T / JNE · 2–3 hari)',
            'cost' => 15000,
        ],
        'express' => [
            'label' => 'Express Next Day (1 hari)',
            'cost' => 28000,
        ],
    ];

    protected $fillable = [
        'order_code',
        'checkout_batch',
        'user_id',
        'store_id',
        'voucher_id',
        'shipping_recipient',
        'shipping_phone',
        'shipping_address',
        'shipping_city',
        'shipping_province',
        'shipping_postal_code',
        'shipping_method',
        'shipping_cost',
        'tracking_number',
        'subtotal',
        'discount_amount',
        'total_amount',
        'status',
        'customer_note',
        'paid_at',
        'shipped_at',
        'completed_at',
        'cancelled_at',
        'cancel_reason',
    ];

    protected function casts(): array
    {
        return [
            'shipping_cost' => 'decimal:2',
            'subtotal' => 'decimal:2',
            'discount_amount' => 'decimal:2',
            'total_amount' => 'decimal:2',
            'paid_at' => 'datetime',
            'shipped_at' => 'datetime',
            'completed_at' => 'datetime',
            'cancelled_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function store(): BelongsTo
    {
        return $this->belongsTo(Store::class);
    }

    public function voucher(): BelongsTo
    {
        return $this->belongsTo(Voucher::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public function payment(): HasOne
    {
        return $this->hasOne(Payment::class);
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class);
    }

    public static function statusOptions(): array
    {
        return [
            self::STATUS_PENDING_PAYMENT => 'Menunggu Pembayaran',
            self::STATUS_PROCESSING => 'Sedang Diproses',
            self::STATUS_SHIPPED => 'Dalam Pengiriman',
            self::STATUS_COMPLETED => 'Selesai',
            self::STATUS_CANCELLED => 'Dibatalkan',
        ];
    }

    public function statusLabel(): string
    {
        return self::statusOptions()[$this->status] ?? ucfirst($this->status);
    }

    public function statusBadgeClass(): string
    {
        return match ($this->status) {
            self::STATUS_PENDING_PAYMENT => 'badge-soft-warning',
            self::STATUS_PROCESSING => 'badge-soft-info',
            self::STATUS_SHIPPED => 'badge-soft-primary',
            self::STATUS_COMPLETED => 'badge-soft-success',
            self::STATUS_CANCELLED => 'badge-soft-danger',
            default => 'bg-secondary',
        };
    }
}
