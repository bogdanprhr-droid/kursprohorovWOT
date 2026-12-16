<?php

namespace App\Http\Controllers;

use App\Http\Requests\HolidayOrderRequest;
use Illuminate\Http\RedirectResponse;

class HolidayOrderController extends Controller
{
    /**
     * @var array<string, string>
     */
    private const LABELS = [
        'all-four' => 'Усі чотири типи',
        'new-year' => 'Новорічні коробки',
        'christmas' => 'Різдвяні коробки',
        'lunar' => 'Місячні коробки',
        'magic' => 'Магічні коробки',
    ];

    public function store(HolidayOrderRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $label = self::LABELS[$data['box_type']];

        $message = sprintf(
            'Демо-замовлення прийнято: %d коробок «%s» для %s. Це демонстраційна форма — оплата не стягується, коробки не нараховуються.',
            $data['quantity'],
            $label,
            $data['nickname'],
        );

        if ($request->boolean('gift')) {
            $message .= ' Замовлення позначено як подарунок.';
        }

        return redirect()
            ->to(route('events.winter').'#boxes')
            ->with('status', $message);
    }
}
