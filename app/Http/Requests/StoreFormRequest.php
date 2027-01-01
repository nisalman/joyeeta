<?php

namespace App\Http\Requests;

use App\Store;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreFormRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'storeName' => 'required|string|max:255',
            'storeNumber' => 'required|string|max:50',
            'locationAdmin' => ['required', Rule::in($this->user()->locations()->pluck('id'))],
            'contactName' => 'required|string|max:255',
            'contactNumber' => 'required|string|max:30',
            'paymenMethod' => ['required', Rule::in(array_keys(Store::PAYMENT_METHODS))],
            'bank_mfs_name' => 'required|string|max:255',
            'acNumber' => 'required|string|max:100',
            'paymentDetails' => 'nullable|string|max:255',
        ];
    }

    public function attributes(): array
    {
        return [
            'storeName' => 'store name',
            'storeNumber' => 'store number',
            'locationAdmin' => 'location',
            'contactName' => 'contact name',
            'contactNumber' => 'contact number',
            'paymenMethod' => 'payment method',
            'bank_mfs_name' => 'bank/MFS name',
            'acNumber' => 'account number',
            'paymentDetails' => 'payment details',
        ];
    }
}
