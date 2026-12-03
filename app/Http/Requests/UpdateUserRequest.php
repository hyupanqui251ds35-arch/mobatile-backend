<?php

namespace App\Http\Requests;

use App\Models\User;
use Illuminate\Validation\Rule;

class UpdateUserRequest extends StoreUserRequest
{
    public function rules(): array
    {
        $usuario = $this->route('usuario');

        return [
            'name'     => ['required', 'string', 'max:100'],
            'email'    => ['required', 'email', 'max:150', Rule::unique('users', 'email')->ignore($usuario)],
            'rol'      => ['required', Rule::in(array_keys(User::ROLES))],
            'password' => ['nullable', 'confirmed', 'min:8'],
        ];
    }
}