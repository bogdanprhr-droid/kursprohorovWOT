@extends('admin.layout')

@section('title', $heading)
@section('admin_title', $heading)
@section('admin_subtitle', 'Опишіть карту та її тактичні особливості. Поля з позначкою * обов’язкові.')

@section('admin_content')
<form method="POST" action="{{ $action }}" enctype="multipart/form-data" class="mt-6 grid gap-6 lg:grid-cols-[1.45fr_1fr]">
    @csrf
    @if ($method !== 'POST')
        @method($method)
    @endif

    <div class="panel space-y-5 p-6">
        <div>
            <label for="name" class="form-label">Назва *</label>
            <input id="name" name="name" type="text" value="{{ old('name', $map['name']) }}" required maxlength="80" class="form-input @error('name') border-rose-500/60 @enderror">
            @error('name')
                <p class="form-error">{{ $message }}</p>
            @enderror
        </div>

        <div class="grid gap-4 sm:grid-cols-3">
            <div>
                <label for="size" class="form-label">Розмір *</label>
                <input id="size" name="size" type="text" value="{{ old('size', $map['size']) }}" required maxlength="20" placeholder="1000x1000" class="form-input @error('size') border-rose-500/60 @enderror">
                @error('size')
                    <p class="form-error">{{ $message }}</p>
                @enderror
            </div>
            <div>
                <label for="mode" class="form-label">Режим *</label>
                <input id="mode" name="mode" type="text" value="{{ old('mode', $map['mode']) }}" required maxlength="40" placeholder="Стандартний бій" class="form-input @error('mode') border-rose-500/60 @enderror">
                @error('mode')
                    <p class="form-error">{{ $message }}</p>
                @enderror
            </div>
            <div>
                <label for="biome" class="form-label">Біом *</label>
                <input id="biome" name="biome" type="text" value="{{ old('biome', $map['biome']) }}" required maxlength="60" placeholder="Місто / пагорб" class="form-input @error('biome') border-rose-500/60 @enderror">
                @error('biome')
                    <p class="form-error">{{ $message }}</p>
                @enderror
            </div>
        </div>

        <div>
            <label for="desc" class="form-label">Опис *</label>
            <textarea id="desc" name="desc" rows="5" required maxlength="600" class="form-input @error('desc') border-rose-500/60 @enderror">{{ old('desc', $map['desc']) }}</textarea>
            @error('desc')
                <p class="form-error">{{ $message }}</p>
            @enderror
        </div>
    </div>

    <aside class="space-y-6">
        <div class="panel p-6">
            <div class="form-label">Мінікарта</div>
            @if (! empty($map['image']))
                <div class="aspect-square overflow-hidden rounded-xl border border-line/70 bg-black/30">
                    <img src="{{ asset($map['image']) }}" alt="{{ $map['name'] }}" class="h-full w-full object-cover">
                </div>
            @else
                <div class="flex aspect-square items-center justify-center rounded-xl border border-dashed border-line bg-black/20 text-sm text-zinc-500">Попередній перегляд</div>
            @endif

            <div class="mt-4">
                <label for="image" class="form-label">Шлях до мінікарти</label>
                <input id="image" name="image" type="text" value="{{ old('image', $map['image'] ?? '') }}" placeholder="images/maps/himmelsdorf.webp" class="form-input @error('image') border-rose-500/60 @enderror">
                <p class="form-hint">Наприклад <code>images/maps/himmelsdorf.webp</code>.</p>
                @error('image')
                    <p class="form-error">{{ $message }}</p>
                @enderror
            </div>

            <div class="mt-4">
                <label for="image_file" class="form-label">Або завантажити файл</label>
                <input id="image_file" name="image_file" type="file" accept="image/*" class="form-input p-2 file:mr-3 file:rounded-md file:border-0 file:bg-orange-500/20 file:px-3 file:py-1 file:text-xs file:font-semibold file:uppercase file:tracking-wider file:text-orange-200">
                <p class="form-hint">PNG, JPG або WebP до 4 МБ. Файл має пріоритет над шляхом.</p>
                @error('image_file')
                    <p class="form-error">{{ $message }}</p>
                @enderror
            </div>
        </div>

        <div class="panel space-y-3 p-6">
            <button type="submit" class="btn-primary w-full">Зберегти</button>
            <a href="{{ route('admin.maps.index') }}" class="btn-secondary w-full">Скасувати</a>
        </div>
    </aside>
</form>
@endsection
