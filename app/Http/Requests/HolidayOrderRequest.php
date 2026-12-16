<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;

class HolidayOrderRequest extends FormRequest
{
    /**
     * @var array<string, list<int>>
     */
    public const PACKAGES = [
        'all-four' => [12, 28, 80, 160, 240],
        'new-year' => [11, 25, 75],
        'christmas' => [11, 25, 75],
        'lunar' => [11, 25, 75],
        'magic' => [11, 25, 75],
    ];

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
            'box_type' => ['required', 'string', 'in:all-four,new-year,christmas,lunar,magic'],
            'quantity' => ['required', 'integer', 'min:1', 'max:240'],
            'nickname' => ['required', 'string', 'min:2', 'max:32'],
            'email' => ['required', 'string', 'email', 'max:255'],
            'gift' => ['nullable', 'boolean'],
            'terms' => ['accepted'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'box_type.required' => 'Оберіть тип коробок.',
            'box_type.in' => 'Обрано невідомий тип коробок.',
            'quantity.required' => 'Оберіть розмір набору.',
            'quantity.integer' => 'Кількість коробок має бути числом.',
            'quantity.min' => 'Мінімальний набір — одна коробка.',
            'quantity.max' => 'Максимальний набір — 240 коробок.',
            'nickname.required' => 'Вкажіть нікнейм у грі.',
            'nickname.min' => 'Нікнейм має містити щонайменше 2 символи.',
            'nickname.max' => 'Нікнейм не може бути довшим за 32 символи.',
            'email.required' => 'Вкажіть email для підтвердження.',
            'email.email' => 'Введіть коректний email.',
            'terms.accepted' => 'Підтвердьте, що це демонстраційне замовлення.',
        ];
    }

    /**
     * Reject bundle sizes that are not sold for the selected box type.
     */
    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator): void {
            $type = (string) $this->input('box_type');
            $quantity = (int) $this->input('quantity');

            if (isset(self::PACKAGES[$type]) && ! in_array($quantity, self::PACKAGES[$type], true)) {
                $validator->errors()->add(
                    'quantity',
                    'Для цього типу коробок доступні набори: '.implode(', ', self::PACKAGES[$type]).'.'
                );
            }
        });
    }
}
