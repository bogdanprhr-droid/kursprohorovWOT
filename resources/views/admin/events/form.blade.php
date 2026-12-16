@extends('admin.layout')

@section('title', $heading)
@section('admin_title', $heading)
@section('admin_subtitle', 'Опишіть подію, її період та статус. Поля з позначкою * обов’язкові.')

@section('admin_content')
<form method="POST" action="{{ $action }}" class="mt-6 grid gap-6 lg:grid-cols-[1.45fr_1fr]">
    @csrf
    @if ($method !== 'POST')
        @method($method)
    @endif

    <div class="panel space-y-5 p-6">
        <div>
            <label for="name" class="form-label">Назва *</label>
            <input id="name" name="name" type="text" value="{{ old('name', $event['name']) }}" required maxlength="120" class="form-input @error('name') border-rose-500/60 @enderror">
            @error('name')
                <p class="form-error">{{ $message }}</p>
            @enderror
        </div>

        <div class="grid gap-4 sm:grid-cols-3">
            <div>
                <label for="type" class="form-label">Тип *</label>
                <select id="type" name="type" class="form-input">
                    <option value="winter" @selected(old('type', $event['type']) === 'winter')>Зимовий</option>
                    <option value="season" @selected(old('type', $event['type']) === 'season')>Сезонний</option>
                    <option value="mode" @selected(old('type', $event['type']) === 'mode')>Режим</option>
                </select>
                @error('type')
                    <p class="form-error">{{ $message }}</p>
                @enderror
            </div>
            <div>
                <label for="period" class="form-label">Період *</label>
                <input id="period" name="period" type="text" value="{{ old('period', $event['period']) }}" required maxlength="60" placeholder="Грудень — Січень" class="form-input @error('period') border-rose-500/60 @enderror">
                @error('period')
                    <p class="form-error">{{ $message }}</p>
                @enderror
            </div>
            <div>
                <label for="status" class="form-label">Статус *</label>
                <input id="status" name="status" type="text" value="{{ old('status', $event['status']) }}" required maxlength="60" placeholder="Активний" class="form-input @error('status') border-rose-500/60 @enderror">
                @error('status')
                    <p class="form-error">{{ $message }}</p>
                @enderror
            </div>
        </div>

        <div>
            <label for="desc" class="form-label">Опис *</label>
            <textarea id="desc" name="desc" rows="5" required maxlength="600" class="form-input @error('desc') border-rose-500/60 @enderror">{{ old('desc', $event['desc']) }}</textarea>
            @error('desc')
                <p class="form-error">{{ $message }}</p>
            @enderror
        </div>
    </div>

    <aside class="space-y-6">
        <div class="panel p-6">
            <div class="form-label">Підказка</div>
            <p class="text-sm leading-6 text-zinc-400">Зимовий тип отримує блакитне оформлення та посилання на сторінку Новорічного наступу. Інші типи показуються як звичайні картки сезону.</p>
            <div class="mt-4 rounded-xl border border-cyan-400/30 bg-cyan-400/10 p-4 text-sm text-cyan-100">
                Слаг генерується з назви автоматично, тому перейменування не ламає існуючі посилання.
            </div>
        </div>

        <div class="panel space-y-3 p-6">
            <button type="submit" class="btn-primary w-full">Зберегти</button>
            <a href="{{ route('admin.events.index') }}" class="btn-secondary w-full">Скасувати</a>
        </div>
    </aside>
</form>
@endsection
