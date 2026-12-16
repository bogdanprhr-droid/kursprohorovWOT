<?php

namespace App\Http\Requests\Admin;

use App\Data\GameData;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class TankRequest extends FormRequest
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
            'nation_id' => ['required', 'string', Rule::in(array_column(GameData::nations(), 'id'))],
            'class_id' => ['required', 'string', Rule::in(array_column(GameData::tankClasses(), 'id'))],
            'tier' => ['required', 'integer', 'between:1,11'],
            'description' => ['required', 'string', 'max:600'],
            'strengths' => ['required', 'string', 'max:240'],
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
            'name.required' => 'Вкажіть назву машини.',
            'nation_id.required' => 'Оберіть націю.',
            'class_id.required' => 'Оберіть клас техніки.',
            'tier.required' => 'Вкажіть рівень.',
            'tier.between' => 'Рівень має бути від I до XI.',
            'description.required' => 'Додайте короткий опис.',
            'strengths.required' => 'Вкажіть сильні сторони через кому.',
            'image.required_without' => 'Вкажіть шлях до зображення або завантажте файл.',
            'image_file.image' => 'Файл має бути зображенням.',
            'image_file.max' => 'Зображення не може бути більшим за 4 МБ.',
        ];
    }
}
