<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class CreatePaymentRequest extends FormRequest
{

    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'provider' => ['required', Rule::in($this->knownProviders())],
            'amount' => ['required', 'numeric', 'min:0.01'],
            'currency' => ['required', 'string', 'size:3'],
            'order_id' => ['required', 'string', 'max:255'],
        ];
    }

    public function messages(): array
    {
        return [
            'provider.in' => 'Provider must be one of: ' . implode(', ', $this->knownProviders()),
        ];
    }

    /**
     * Возвращает список зарегистрированных идентификаторов провайдеров (snake_case).
     */
    private function knownProviders(): array
    {
        return array_keys(config('payments.providers', []));
    }
}
