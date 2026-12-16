<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Voucher extends Model
{
    use HasFactory;

    protected $fillable = [
        'code',
        'name',
        'type',
        'value',
        'min_purchase',
        'max_discount',
        'quota',
        'used_count',
        'starts_at',
        'expires_at',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'value' => 'decimal:2',
            'min_purchase' => 'decimal:2',
            'max_discount' => 'decimal:2',
            'quota' => 'integer',
            'used_count' => 'integer',
            'starts_at' => 'datetime',
            'expires_at' => 'datetime',
            'is_active' => 'boolean',
        ];
    }

    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }

    public function evaluateFor(float $subtotal): array
    {
        $now = now();

        if (! $this->is_active) {
            return ['valid' => false, 'message' => 'Voucher sudah tidak aktif.', 'discount' => 0.0];
        }

        if ($this->starts_at && $now->lt($this->starts_at)) {
            return ['valid' => false, 'message' => 'Voucher belum berlaku.', 'discount' => 0.0];
        }

        if ($this->expires_at && $now->gt($this->expires_at)) {
            return ['valid' => false, 'message' => 'Masa berlaku voucher telah berakhir.', 'discount' => 0.0];
        }

        if ($this->used_count >= $this->quota) {
            return ['valid' => false, 'message' => 'Kuota voucher telah habis.', 'discount' => 0.0];
        }

        if ($subtotal < (float) $this->min_purchase) {
            $min = 'Rp ' . number_format((float) $this->min_purchase, 0, ',', '.');
            return ['valid' => false, 'message' => "Minimal belanja untuk voucher ini adalah {$min}.", 'discount' => 0.0];
        }

        $discount = $this->calculateDiscount($subtotal);

        return [
            'valid' => true,
            'message' => "Voucher {$this->code} berhasil diterapkan!",
            'discount' => $discount,
        ];
    }

    public function calculateDiscount(float $subtotal): float
    {
        if ($this->type === 'percentage') {
            $discount = $subtotal * ((float) $this->value / 100);
            if ($this->max_discount && $discount > (float) $this->max_discount) {
                $discount = (float) $this->max_discount;
            }
        } else {
            $discount = (float) $this->value;
        }

        return round(min($discount, $subtotal), 2);
    }
}
