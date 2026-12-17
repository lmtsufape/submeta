<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Hash;

class UpdatePasswordRequest extends FormRequest
{
    protected $errorBag = 'password';

    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'senha_atual' => [
                'bail',
                'required',
                'string',
                function ($attribute, $value, $fail) {
                    if (!Hash::check($value, $this->user()->password)) {
                        $fail('A senha atual está incorreta.');
                    }
                },
            ],
            'nova_senha' => [
                'required',
                'string',
                'min:8',
                'confirmed',
                'different:senha_atual',
            ],
        ];
    }

    public function attributes(): array
    {
        return [
            'senha_atual' => 'senha atual',
            'nova_senha' => 'nova senha',
        ];
    }
}
