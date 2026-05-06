<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * Унаследованные статические хелперы из JsonResource (вынесены в @method для явности и IDE-подсказок):
 *
 * @method static static make(mixed ...$parameters) Создаёт один ресурс вокруг модели Payment. Используется в PaymentController::store и show.
 * @method static AnonymousResourceCollection collection(mixed $resource) Оборачивает коллекцию или массив моделей в ресурс-коллекцию. Используется в PaymentController::index.
 */
class PaymentResource extends JsonResource
{
    /**
     * Сериализует модель Payment в нормализованный JSON.
     * $request обязателен по контракту JsonResource::toArray (Laravel передаёт его при сериализации).
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'provider' => $this->provider,
            'order_id' => $this->order_id,
            'external_id' => $this->external_id,
            'amount' => $this->amount,
            'currency' => $this->currency,
            'status' => $this->status->value,
            'payment_url' => $this->payment_url,
            'created_at' => $this->created_at?->toIso8601String(),
        ];
    }
}
