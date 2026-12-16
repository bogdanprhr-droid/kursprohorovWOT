<?php

namespace App\Http\Requests\Auth;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Illuminate\Validation\Validator;

class RegisterRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:60'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'confirmed', Password::min(8)],
            'account_type' => ['required', 'string', Rule::in(['player', 'admin'])],
            'admin_code' => ['nullable', 'string'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'name.required' => 'Вкажіть нікнейм.',
            'name.max' => 'Нікнейм не може бути довшим за 60 символів.',
            'email.required' => 'Вкажіть email.',
            'email.email' => 'Введіть коректний email.',
            'email.unique' => 'Користувач із таким email вже зареєстрований.',
            'password.required' => 'Вкажіть пароль.',
            'password.confirmed' => 'Паролі не збігаються.',
            'password.min' => 'Пароль має містити щонайменше 8 символів.',
            'account_type.in' => 'Оберіть тип акаунта.',
        ];
    }

    /**
     * @return array<int, callable>
     */
    public function after(): array
    {
        return [
            function (Validator $validator): void {
                if ($this->input('account_type') !== 'admin') {
                    return;
                }

                $expected = (string) config('admin.registration_code');

                if ($expected === '' || ! hash_equals($expected, (string) $this->input('admin_code'))) {
                    $validator->errors()->add('admin_code', 'Невірний код адміністратора.');
                }
            },
        ];
    }
}
