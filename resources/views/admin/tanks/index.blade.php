@extends('admin.layout')

@section('title', 'Техніка — адмінка')
@section('admin_title', 'Каталог техніки')
@section('admin_subtitle', 'Редагуйте базові машини, додавайте власні та скидайте зміни до оригіналу.')

@section('admin_content')
<div class="mt-6 flex flex-wrap items-center justify-between gap-3">
    <p class="text-sm text-zinc-400">Усього машин: <span class="font-semibold text-orange-300">{{ count($tanks) }}</span></p>
    <a href="{{ route('admin.tanks.create') }}" class="btn-primary px-4 py-2 text-xs">+ Додати машину</a>
</div>

<div class="panel mt-4 overflow-hidden">
    <div class="overflow-x-auto">
        <table class="table-dark min-w-full">
            <thead>
                <tr>
                    <th>Машина</th>
                    <th>Нація</th>
                    <th>Клас</th>
                    <th>Рівень</th>
                    <th>Джерело</th>
                    <th class="text-right">Дії</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($tanks as $tank)
                    <tr>
                        <td>
                            <div class="flex items-center gap-3">
                                <div class="flex h-12 w-16 shrink-0 items-center justify-center overflow-hidden rounded-md border border-line/70 bg-black/30">
                                    <img src="{{ asset($tank['image']) }}" alt="{{ $tank['name'] }}" class="h-full w-full object-contain p-1">
                                </div>
                                <div>
                                    <div class="font-semibold text-white">{{ $tank['name'] }}</div>
                                    <div class="text-xs text-zinc-500">/{{ $tank['slug'] }}</div>
                                </div>
                            </div>
                        </td>
                        <td class="text-zinc-300">{{ $tank['nation'] }}</td>
                        <td class="text-zinc-300">{{ $tank['class'] }}</td>
                        <td class="text-zinc-300">T{{ $tank['tier'] }}</td>
                        <td>@include('admin.partials.source-badge', ['source' => $tank['source']])</td>
                        <td>
                            <div class="flex flex-wrap items-center justify-end gap-2">
                                <a href="{{ route('admin.tanks.edit', $tank['slug']) }}" class="rounded-md border border-line px-3 py-1.5 text-xs font-semibold text-zinc-200 transition hover:border-orange-500/50 hover:text-orange-200">Редагувати</a>
                                @if ($tank['source'] !== 'default')
                                    <form method="POST" action="{{ route('admin.tanks.destroy', $tank['slug']) }}" onsubmit="return confirm('{{ $tank['source'] === 'override' ? 'Скинути зміни до оригіналу?' : 'Видалити цю машину?' }}')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="rounded-md border border-rose-500/40 px-3 py-1.5 text-xs font-semibold text-rose-300 transition hover:bg-rose-500/10">
                                            {{ $tank['source'] === 'override' ? 'Скинути' : 'Видалити' }}
                                        </button>
                                    </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
