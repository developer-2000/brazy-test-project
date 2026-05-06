<?php

namespace App\Models;

use App\Enums\PaymentStatus;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    protected $fillable = [
        'provider',
        'order_id',
        'external_id',
        'amount',
        'currency',
        'status',
        'payment_url',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'status' => PaymentStatus::class,
    ];

    /**
     * Ограничивает выборку платежами указанного провайдера.
     * Используется в PaymentController::index для фильтра ?provider=...
     */
    public function scopeForProvider(Builder $query, string $provider): Builder
    {
        return $query->where('provider', $provider);
    }
}
