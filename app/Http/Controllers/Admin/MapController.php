<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\MapRequest;
use App\Support\ContentStore;
use App\Support\ImageUploader;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class MapController extends Controller
{
    public function index(ContentStore $store): View
    {
        return view('admin.maps.index', [
            'maps' => $store->maps(),
        ]);
    }

    public function create(): View
    {
        return view('admin.maps.form', [
            'map' => [
                'name' => '',
                'size' => '1000x1000',
                'mode' => 'Стандартний бій',
                'biome' => '',
                'desc' => '',
                'image' => '',
            ],
            'action' => route('admin.maps.store'),
            'method' => 'POST',
            'heading' => 'Нова карта',
        ]);
    }

    public function store(MapRequest $request, ContentStore $store, ImageUploader $uploader): RedirectResponse
    {
        $data = $this->payload($request, $uploader);

        if ($store->find(ContentStore::MAPS, $store->slug(ContentStore::MAPS, $data)) !== null) {
            return back()->withInput()->withErrors([
                'name' => 'Карта з такою назвою вже є в каталозі — відкрийте її для редагування.',
            ]);
        }

        $store->save(ContentStore::MAPS, $data);

        return redirect()->route('admin.maps.index')
            ->with('status', 'Карту «'.$data['name'].'» додано.');
    }

    public function edit(string $map, ContentStore $store): View
    {
        $item = $store->find(ContentStore::MAPS, $map);

        abort_if($item === null, 404);

        return view('admin.maps.form', [
            'map' => $item,
            'action' => route('admin.maps.update', $map),
            'method' => 'PUT',
            'heading' => 'Редагування: '.$item['name'],
        ]);
    }

    public function update(MapRequest $request, string $map, ContentStore $store, ImageUploader $uploader): RedirectResponse
    {
        $current = $store->find(ContentStore::MAPS, $map);

        abort_if($current === null, 404);

        $data = $this->payload($request, $uploader, $current['image'] ?? null);

        $store->save(ContentStore::MAPS, $data, $map);

        return redirect()->route('admin.maps.index')
            ->with('status', 'Зміни для «'.$data['name'].'» збережено.');
    }

    public function destroy(string $map, ContentStore $store): RedirectResponse
    {
        $item = $store->find(ContentStore::MAPS, $map);

        abort_if($item === null, 404);

        if ($item['source'] === 'default') {
            return back()->with('error', 'Вбудовану карту не можна видалити — її можна лише змінити.');
        }

        $store->delete(ContentStore::MAPS, $map);

        return redirect()->route('admin.maps.index')->with(
            'status',
            $item['source'] === 'override'
                ? 'Зміни скасовано, повернуто оригінальні дані.'
                : 'Карту «'.$item['name'].'» видалено.'
        );
    }

    /**
     * @return array<string, mixed>
     */
    protected function payload(MapRequest $request, ImageUploader $uploader, ?string $fallbackImage = null): array
    {
        $data = $request->validated();

        $uploaded = $uploader->store($request->file('image_file'), 'maps');
        unset($data['image_file']);

        $data['image'] = $uploaded ?: ($data['image'] ?? null) ?: $fallbackImage;

        return $data;
    }
}
