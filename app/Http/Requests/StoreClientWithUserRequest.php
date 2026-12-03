<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class StoreClientWithUserRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'nom' => 'required|string|unique:clients,nom',
            'adresse' => 'nullable|string',
            'telephone' => [
                'required',
                'unique:clients,telephone',
                'regex:/^(70|75|76|77|78)[0-9]{7}$/'
            ],
            'login' => 'required|string|unique:users,login',
            'password' => [
                'required',
                'min:5',
                'regex: /^/(?=.*[a-z])(?=.*[A-Z])(?=.*[\W_]).+$/',
            ],
        ];
    }
}
