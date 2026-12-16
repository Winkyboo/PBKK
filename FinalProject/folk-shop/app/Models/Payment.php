<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Payment extends Model
{
    use HasFactory;

    public const METHOD_BANK_TRANSFER = 'bank_transfer';
    public const METHOD_QRIS = 'qris';
    public const METHOD_EWALLET = 'ewallet';
    public const METHOD_COD = 'cod';

    public const STATUS_UNPAID = 'unpaid';
    public const STATUS_WAITING = 'waiting_verification';
    public const STATUS_PAID = 'paid';
    public const STATUS_REJECTED = 'rejected';
    public const STATUS_REFUNDED = 'refunded';

    protected $fillable = [
        'order_id',
        'payment_code',
        'method',
        'amount',
        'status',
        'proof_image',
        'verified_by',
        'verified_at',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'amount' => 'decimal:2',
            'verified_at' => 'datetime',
        ];
    }

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    public function verifier(): BelongsTo
    {
        return $this->belongsTo(User::class, 'verified_by');
    }

    public static function methodOptions(): array
    {
        return [
            self::METHOD_BANK_TRANSFER => 'Transfer Bank / Virtual Account',
            self::METHOD_QRIS => 'QRIS (Scan Instan)',
            self::METHOD_EWALLET => 'E-Wallet (GoPay / OVO / DANA)',
            self::METHOD_COD => 'COD (Bayar di Tempat)',
        ];
    }

    public function methodLabel(): string
    {
        return self::methodOptions()[$this->method] ?? ucfirst($this->method);
    }

    public function statusLabel(): string
    {
        return match ($this->status) {
            self::STATUS_UNPAID => 'Belum Dibayar',
            self::STATUS_WAITING => 'Menunggu Verifikasi',
            self::STATUS_PAID => 'Lunas',
            self::STATUS_REJECTED => 'Ditolak',
            self::STATUS_REFUNDED => 'Dikembalikan',
            default => ucfirst($this->status),
        };
    }

    public function statusBadgeClass(): string
    {
        return match ($this->status) {
            self::STATUS_UNPAID => 'badge-soft-warning',
            self::STATUS_WAITING => 'badge-soft-info',
            self::STATUS_PAID => 'badge-soft-success',
            self::STATUS_REJECTED => 'badge-soft-danger',
            self::STATUS_REFUNDED => 'badge-soft-secondary',
            default => 'bg-secondary',
        };
    }

    public function getProofUrlAttribute(): ?string
    {
        if (! $this->proof_image) {
            return null;
        }

        return asset($this->proof_image);
    }
}
