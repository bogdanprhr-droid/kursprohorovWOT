<?php

namespace App\Http\Controllers\Admin;

use App\Data\GameData;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\TankRequest;
use App\Support\ContentStore;
use App\Support\ImageUploader;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class TankController extends Controller
{
    public function index(ContentStore $store): View
    {
        return view('admin.tanks.index', [
            'tanks' => $store->tanks(),
        ]);
    }

    public function create(): View
    {
        return view('admin.tanks.form', [
            'tank' => [
                'name' => '',
                'nation_id' => 'ussr',
                'class_id' => 'heavy',
                'tier' => 10,
                'description' => '',
                'strengths' => '',
                'image' => '',
            ],
            'nations' => GameData::nations(),
            'classes' => GameData::tankClasses(),
            'action' => route('admin.tanks.store'),
            'method' => 'POST',
            'heading' => 'Нова машина',
        ]);
    }

    public function store(TankRequest $request, ContentStore $store, ImageUploader $uploader): RedirectResponse
    {
        $data = $this->payload($request, $uploader);

        if ($store->find(ContentStore::TANKS, $store->slug(ContentStore::TANKS, $data)) !== null) {
            return back()->withInput()->withErrors([
                'name' => 'Машина з такою назвою вже є в каталозі — відкрийте її для редагування.',
            ]);
        }

        $store->save(ContentStore::TANKS, $data);

        return redirect()->route('admin.tanks.index')
            ->with('status', 'Техніку «'.$data['name'].'» додано до каталогу.');
    }

    public function edit(string $tank, ContentStore $store): View
    {
        $item = $store->find(ContentStore::TANKS, $tank);

        abort_if($item === null, 404);

        $item['strengths'] = implode(', ', $item['strengths'] ?? []);

        return view('admin.tanks.form', [
            'tank' => $item,
            'nations' => GameData::nations(),
            'classes' => GameData::tankClasses(),
            'action' => route('admin.tanks.update', $tank),
            'method' => 'PUT',
            'heading' => 'Редагування: '.$item['name'],
        ]);
    }

    public function update(TankRequest $request, string $tank, ContentStore $store, ImageUploader $uploader): RedirectResponse
    {
        $current = $store->find(ContentStore::TANKS, $tank);

        abort_if($current === null, 404);

        $data = $this->payload($request, $uploader, $current['image'] ?? null);

        $store->save(ContentStore::TANKS, $data, $tank);

        return redirect()->route('admin.tanks.index')
            ->with('status', 'Зміни для «'.$data['name'].'» збережено.');
    }

    public function destroy(string $tank, ContentStore $store): RedirectResponse
    {
        $item = $store->find(ContentStore::TANKS, $tank);

        abort_if($item === null, 404);

        if ($item['source'] === 'default') {
            return back()->with('error', 'Вбудовану машину не можна видалити — її можна лише змінити.');
        }

        $store->delete(ContentStore::TANKS, $tank);

        return redirect()->route('admin.tanks.index')->with(
            'status',
            $item['source'] === 'override'
                ? 'Зміни скасовано, повернуто оригінальні дані.'
                : 'Машину «'.$item['name'].'» видалено.'
        );
    }

    /**
     * @return array<string, mixed>
     */
    protected function payload(TankRequest $request, ImageUploader $uploader, ?string $fallbackImage = null): array
    {
        $data = $request->validated();

        $uploaded = $uploader->store($request->file('image_file'), 'tanks');
        unset($data['image_file']);

        $data['image'] = $uploaded ?: ($data['image'] ?? null) ?: $fallbackImage;

        $data['nation'] = collect(GameData::nations())->firstWhere('id', $data['nation_id'])['name'];
        $data['class'] = GameData::tankClassLabel($data['class_id']);
        $data['type'] = 'Техніка';
        $data['tier'] = (int) $data['tier'];
        $data['strengths'] = array_values(array_filter(array_map(
            'trim',
            preg_split('/[,;\n]+/', $data['strengths']) ?: []
        )));

        return $data;
    }
}
