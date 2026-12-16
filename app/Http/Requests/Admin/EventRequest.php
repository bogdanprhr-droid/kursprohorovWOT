<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class EventRequest extends FormRequest
{
    public function authorize(): bool
    {
        return (bool) $this->user()?->isAdmin();
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:120'],
            'period' => ['required', 'string', 'max:60'],
            'status' => ['required', 'string', 'max:60'],
            'type' => ['required', 'string', Rule::in(['winter', 'season', 'mode'])],
            'desc' => ['required', 'string', 'max:600'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'name.required' => 'Вкажіть назву івенту.',
            'period.required' => 'Вкажіть період проведення.',
            'status.required' => 'Вкажіть статус івенту.',
            'type.required' => 'Оберіть тип івенту.',
            'desc.required' => 'Додайте короткий опис івенту.',
        ];
    }
}
