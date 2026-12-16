@extends('admin.layout')

@section('title', $heading)
@section('admin_title', $heading)
@section('admin_subtitle', 'Заповніть картку машини. Поля з позначкою * обов’язкові.')

@section('admin_content')
<form method="POST" action="{{ $action }}" enctype="multipart/form-data" class="mt-6 grid gap-6 lg:grid-cols-[1.45fr_1fr]">
    @csrf
    @if ($method !== 'POST')
        @method($method)
    @endif

    <div class="panel space-y-5 p-6">
        <div>
            <label for="name" class="form-label">Назва *</label>
            <input id="name" name="name" type="text" value="{{ old('name', $tank['name']) }}" required maxlength="80" class="form-input @error('name') border-rose-500/60 @enderror">
            @error('name')
                <p class="form-error">{{ $message }}</p>
            @enderror
        </div>

        <div class="grid gap-4 sm:grid-cols-3">
            <div>
                <label for="nation_id" class="form-label">Нація *</label>
                <select id="nation_id" name="nation_id" class="form-input">
                    @foreach ($nations as $nation)
                        <option value="{{ $nation['id'] }}" @selected(old('nation_id', $tank['nation_id']) === $nation['id'])>{{ $nation['name'] }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label for="class_id" class="form-label">Клас *</label>
                <select id="class_id" name="class_id" class="form-input">
                    @foreach ($classes as $class)
                        <option value="{{ $class['id'] }}" @selected(old('class_id', $tank['class_id']) === $class['id'])>{{ $class['name'] }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label for="tier" class="form-label">Рівень *</label>
                <input id="tier" name="tier" type="number" min="1" max="11" value="{{ old('tier', $tank['tier']) }}" required class="form-input @error('tier') border-rose-500/60 @enderror">
                @error('tier')
                    <p class="form-error">{{ $message }}</p>
                @enderror
            </div>
        </div>

        <div>
            <label for="description" class="form-label">Опис *</label>
            <textarea id="description" name="description" rows="4" required maxlength="600" class="form-input @error('description') border-rose-500/60 @enderror">{{ old('description', $tank['description']) }}</textarea>
            @error('description')
                <p class="form-error">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="strengths" class="form-label">Сильні сторони *</label>
            <textarea id="strengths" name="strengths" rows="2" required maxlength="240" placeholder="Броня, Гармата, Прорив" class="form-input @error('strengths') border-rose-500/60 @enderror">{{ old('strengths', $tank['strengths']) }}</textarea>
            <p class="form-hint">Розділяйте пункти комами. Вони показуються як теги в каталозі.</p>
            @error('strengths')
                <p class="form-error">{{ $message }}</p>
            @enderror
        </div>
    </div>

    <aside class="space-y-6">
        <div class="panel p-6">
            <div class="form-label">Зображення</div>
            @if (! empty($tank['image']))
                <div class="flex h-48 items-center justify-center overflow-hidden rounded-xl border border-line/70 bg-black/30">
                    <img src="{{ asset($tank['image']) }}" alt="{{ $tank['name'] }}" class="h-full w-full object-contain p-3">
                </div>
            @else
                <div class="flex h-48 items-center justify-center rounded-xl border border-dashed border-line bg-black/20 text-sm text-zinc-500">Попередній перегляд</div>
            @endif

            <div class="mt-4">
                <label for="image" class="form-label">Шлях до зображення</label>
                <input id="image" name="image" type="text" value="{{ old('image', $tank['image'] ?? '') }}" placeholder="images/tanks/is-7.png" class="form-input @error('image') border-rose-500/60 @enderror">
                <p class="form-hint">Наприклад <code>images/tanks/is-7.png</code>.</p>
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
            <a href="{{ route('admin.tanks.index') }}" class="btn-secondary w-full">Скасувати</a>
        </div>
    </aside>
</form>
@endsection
