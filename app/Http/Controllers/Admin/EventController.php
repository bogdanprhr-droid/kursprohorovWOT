<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\EventRequest;
use App\Support\ContentStore;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class EventController extends Controller
{
    public function index(ContentStore $store): View
    {
        return view('admin.events.index', [
            'events' => $store->events(),
        ]);
    }

    public function create(): View
    {
        return view('admin.events.form', [
            'event' => [
                'name' => '',
                'period' => '',
                'status' => 'Активний',
                'type' => 'season',
                'desc' => '',
            ],
            'action' => route('admin.events.store'),
            'method' => 'POST',
            'heading' => 'Новий івент',
        ]);
    }

    public function store(EventRequest $request, ContentStore $store): RedirectResponse
    {
        $data = $request->validated();

        if ($store->find(ContentStore::EVENTS, $store->slug(ContentStore::EVENTS, $data)) !== null) {
            return back()->withInput()->withErrors([
                'name' => 'Івент з такою назвою вже є — відкрийте його для редагування.',
            ]);
        }

        $store->save(ContentStore::EVENTS, $data);

        return redirect()->route('admin.events.index')
            ->with('status', 'Івент «'.$data['name'].'» додано.');
    }

    public function edit(string $event, ContentStore $store): View
    {
        $item = $store->find(ContentStore::EVENTS, $event);

        abort_if($item === null, 404);

        return view('admin.events.form', [
            'event' => $item,
            'action' => route('admin.events.update', $event),
            'method' => 'PUT',
            'heading' => 'Редагування: '.$item['name'],
        ]);
    }

    public function update(EventRequest $request, string $event, ContentStore $store): RedirectResponse
    {
        abort_if($store->find(ContentStore::EVENTS, $event) === null, 404);

        $data = $request->validated();

        $store->save(ContentStore::EVENTS, $data, $event);

        return redirect()->route('admin.events.index')
            ->with('status', 'Зміни для «'.$data['name'].'» збережено.');
    }

    public function destroy(string $event, ContentStore $store): RedirectResponse
    {
        $item = $store->find(ContentStore::EVENTS, $event);

        abort_if($item === null, 404);

        if ($item['source'] === 'default') {
            return back()->with('error', 'Вбудований івент не можна видалити — його можна лише змінити.');
        }

        $store->delete(ContentStore::EVENTS, $event);

        return redirect()->route('admin.events.index')->with(
            'status',
            $item['source'] === 'override'
                ? 'Зміни скасовано, повернуто оригінальні дані.'
                : 'Івент «'.$item['name'].'» видалено.'
        );
    }
}
