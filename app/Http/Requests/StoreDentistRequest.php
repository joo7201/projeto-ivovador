<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreDentistRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => 'required|string|max:255',
            'cro' => 'required|string|max:20|unique:dentists,cro',
            'specialty' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'email' => 'required|email|max:255|unique:dentists,email',
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'O nome é obrigatório.',
            'cro.required' => 'O CRO é obrigatório.',
            'cro.unique' => 'Este CRO já está cadastrado.',
            'specialty.required' => 'A especialidade é obrigatória.',
            'email.unique' => 'Este e-mail já está cadastrado.',
        ];
    }
}
