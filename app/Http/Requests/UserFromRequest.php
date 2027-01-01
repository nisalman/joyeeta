<?php

namespace App\Http\Requests;

use App\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UserFromRequest extends FormRequest
{
    public function rules(): array
    {
        $id = $this->route('user');
        $isSuperAdmin = $id && User::findOrFail($id)->isSuperAdmin();

        return [
            'name' => 'required|string|max:255',
            'number' => 'required|string|max:30',
            'email' => ['required', 'email', 'max:255', Rule::unique('users')->ignore($id)],
            'address' => 'required|string|max:255',
            'password' => [$id ? 'nullable' : 'required', 'string', 'min:8'],
            'userType' => $isSuperAdmin ? 'nullable' : ['required', Rule::in([User::ADMIN, User::OPERATOR])],
        ];
    }

    public function attributes(): array
    {
        return ['number' => 'contact number', 'userType' => 'user type'];
    }
}
