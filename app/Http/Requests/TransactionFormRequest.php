<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class TransactionFormRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'storeLocation' => ['required', Rule::in($this->user()->locations()->pluck('id'))],
            'store_id' => ['required', Rule::exists('stores', 'id')
                ->where('location_id', $this->input('storeLocation'))
                ->where('is_active', 1)],
            'customer_number' => 'required|digits_between:6,15',
            'customerName' => 'required|string|max:255',
            'customerAddress' => 'required|string|max:255',
            'receiveable_payment' => 'required|numeric|gt:0|max:99999999',
            'cardNo' => 'required|string|max:30',
            'cardType' => 'required|exists:cards,id',
            'apprCode' => 'required|string|max:50',
            'dateTime' => 'required|date',
        ];
    }

    public function messages(): array
    {
        return [
            'store_id.exists' => 'Please select an active store of this location',
        ];
    }

    public function attributes(): array
    {
        return [
            'storeLocation' => 'location',
            'store_id' => 'store',
            'customer_number' => 'customer number',
            'customerName' => 'customer name',
            'customerAddress' => 'customer address',
            'receiveable_payment' => 'payable amount',
            'cardNo' => 'card number',
            'cardType' => 'card type',
            'apprCode' => 'APPR code',
            'dateTime' => 'date and time',
        ];
    }
}
