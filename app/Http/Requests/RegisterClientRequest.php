<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class RegisterClientRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()
            && $this->user()->role === 'Boutiquier';
    }

    public function rules(): array
    {
        return [
            'login' => 'required|string|unique:users,login',
            'prenom' => 'required|string',
            'password' => [
                'required',
                'string',
                'min:5',
                'regex:/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[\W_]).+$/',
            ],
            'clientId' => 'required|integer|exists:clients,id',
            'photo' => 'required|image|mimes:jpg,jpeg,png,webp|max:2048',
        ];
    }
}
