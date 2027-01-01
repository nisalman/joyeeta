<?php

namespace App\Http\Requests;

use App\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class LocationFormRequest extends FormRequest
{
    public function rules(): array
    {
        $staff = fn (int $role) => Rule::exists('users', 'id')->where('user_role_id', $role);

        return [
            'store_name' => 'required|string|max:255',
            'slug' => 'required|string|max:20',
            'contactPerson' => 'required|string|max:255',
            'contactNumber' => 'required|string|max:30',
            'address' => 'required|string|max:255',
            'locationAdmin' => ['required', $staff(User::ADMIN)],
            'locationOperator' => ['required', $staff(User::OPERATOR)],
        ];
    }

    public function attributes(): array
    {
        return [
            'store_name' => 'location name',
            'slug' => 'prefix',
            'contactPerson' => 'contact person',
            'contactNumber' => 'contact number',
            'locationAdmin' => 'location admin',
            'locationOperator' => 'location operator',
        ];
    }
}
