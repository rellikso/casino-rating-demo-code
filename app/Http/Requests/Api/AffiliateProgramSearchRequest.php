<?php

namespace App\Http\Requests\Api;

use Illuminate\Foundation\Http\FormRequest;

class AffiliateProgramSearchRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            // Поля перевода
            'name' => ['nullable', 'string'],
            'payment_term' => ['nullable', 'string'],
            'reporting_period' => ['nullable', 'string'],
            'hold' => ['nullable', 'string'],
            'about_description' => ['nullable', 'string'],
            'commission_description' => ['nullable', 'string'],
            'tools_description' => ['nullable', 'string'],
            'referral_description' => ['nullable', 'string'],
            'payouts_description' => ['nullable', 'string'],

            // Пагинация
            'page' => ['nullable', 'integer', 'min:1', 'prohibits:limit'],
            'per_page' => ['nullable', 'integer', 'min:1', 'max:100', 'prohibits:limit'],
            'limit' => ['nullable', 'integer', 'min:1', 'prohibits:per_page,page'],
        ];
    }
}
