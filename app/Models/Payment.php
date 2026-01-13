<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Payment extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_id',
        'payment_id',
        'conversation_id',
        'amount',
        'status',
        'payment_method',
        'card_family',
        'card_association',
        'installment',
        'error_message',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'installment' => 'integer',
    ];

    /**
     * İlişki: Payment -> Order
     */
    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    /**
     * Başarılı ödeme mi?
     */
    public function isSuccessful(): bool
    {
        return $this->status === 'success';
    }

    /**
     * Başarısız ödeme mi?
     */
    public function isFailed(): bool
    {
        return $this->status === 'failed';
    }

    /**
     * Beklemede mi?
     */
    public function isPending(): bool
    {
        return $this->status === 'pending';
    }

    /**
     * Scope: Başarılı ödemeler
     */
    public function scopeSuccessful($query)
    {
        return $query->where('status', 'success');
    }

    /**
     * Scope: Başarısız ödemeler
     */
    public function scopeFailed($query)
    {
        return $query->where('status', 'failed');
    }
}
