<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class MapRequest extends FormRequest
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
            'name' => ['required', 'string', 'max:80'],
            'size' => ['required', 'string', 'max:20'],
            'mode' => ['required', 'string', 'max:40'],
            'biome' => ['required', 'string', 'max:60'],
            'desc' => ['required', 'string', 'max:600'],
            'image' => ['nullable', 'string', 'max:255', 'required_without:image_file'],
            'image_file' => ['nullable', 'image', 'max:4096'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'name.required' => 'Вкажіть назву карти.',
            'size.required' => 'Вкажіть розмір карти.',
            'mode.required' => 'Вкажіть режим бою.',
            'biome.required' => 'Опишіть біом.',
            'desc.required' => 'Додайте короткий опис карти.',
            'image.required_without' => 'Вкажіть шлях до мінікарти або завантажте файл.',
            'image_file.image' => 'Файл має бути зображенням.',
            'image_file.max' => 'Зображення не може бути більшим за 4 МБ.',
        ];
    }
}
