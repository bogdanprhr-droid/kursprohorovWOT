<?php

namespace App\Support;

use App\Data\GameData;
use App\Models\ContentItem;
use Illuminate\Support\Arr;
use Illuminate\Support\Str;
use InvalidArgumentException;

/**
 * Merges the canonical game content with administrator overrides stored in
 * the database. Defaults can be overridden (and reverted) while new items
 * live entirely in the content_items table.
 */
class ContentStore
{
    public const TANKS = 'tank';

    public const MAPS = 'map';

    public const EVENTS = 'event';

    public function tanks(): array
    {
        return $this->all(self::TANKS);
    }

    public function maps(): array
    {
        return $this->all(self::MAPS);
    }

    public function events(): array
    {
        return $this->all(self::EVENTS);
    }

    public function all(string $type): array
    {
        $this->guardType($type);

        $items = [];

        foreach ($this->defaults($type) as $item) {
            $slug = $this->slug($type, $item);
            $items[$slug] = array_merge($item, ['slug' => $slug, 'source' => 'default']);
        }

        $records = ContentItem::query()
            ->where('type', $type)
            ->orderBy('sort')
            ->orderBy('id')
            ->get();

        foreach ($records as $record) {
            $existing = $items[$record->slug] ?? null;

            $items[$record->slug] = array_merge(
                $existing ?? [],
                $record->data,
                ['slug' => $record->slug, 'source' => $existing ? 'override' : 'custom'],
            );
        }

        return array_values($items);
    }

    public function find(string $type, string $slug): ?array
    {
        foreach ($this->all($type) as $item) {
            if ($item['slug'] === $slug) {
                return $item;
            }
        }

        return null;
    }

    public function save(string $type, array $data, ?string $slug = null): ContentItem
    {
        $this->guardType($type);

        $slug = $slug ?: $this->slug($type, $data);

        $record = ContentItem::query()->firstOrNew([
            'type' => $type,
            'slug' => $slug,
        ]);

        $record->data = Arr::except($data, ['_token', '_method', 'slug', 'source']);

        if (! $record->exists) {
            $record->sort = (int) ContentItem::query()->where('type', $type)->max('sort') + 1;
        }

        $record->save();

        return $record;
    }

    public function delete(string $type, string $slug): bool
    {
        $this->guardType($type);

        return (bool) ContentItem::query()
            ->where('type', $type)
            ->where('slug', $slug)
            ->delete();
    }

    public function slug(string $type, array $item): string
    {
        if (! empty($item['slug'])) {
            return Str::slug($item['slug']);
        }

        $slug = Str::slug((string) ($item['name'] ?? ''));

        return $slug !== '' ? $slug : 'item-'.substr(md5(json_encode($item)), 0, 8);
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    protected function defaults(string $type): array
    {
        return match ($type) {
            self::TANKS => GameData::tanks(),
            self::MAPS => GameData::maps(),
            self::EVENTS => GameData::events(),
        };
    }

    protected function guardType(string $type): void
    {
        if (! in_array($type, [self::TANKS, self::MAPS, self::EVENTS], true)) {
            throw new InvalidArgumentException("Unknown content type [{$type}].");
        }
    }
}
