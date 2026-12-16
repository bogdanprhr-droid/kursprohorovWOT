@extends('admin.layout')

@section('title', 'Карти — адмінка')
@section('admin_title', 'Каталог карт')
@section('admin_subtitle', 'Керуйте мінікартами, біомами та режимами. Нові карти одразу з’являються в розділі «Карти».')

@section('admin_content')
<div class="mt-6 flex flex-wrap items-center justify-between gap-3">
    <p class="text-sm text-zinc-400">Усього карт: <span class="font-semibold text-orange-300">{{ count($maps) }}</span></p>
    <a href="{{ route('admin.maps.create') }}" class="btn-primary px-4 py-2 text-xs">+ Додати карту</a>
</div>

<div class="panel mt-4 overflow-hidden">
    <div class="overflow-x-auto">
        <table class="table-dark min-w-full">
            <thead>
                <tr>
                    <th>Карта</th>
                    <th>Розмір</th>
                    <th>Режим</th>
                    <th>Біом</th>
                    <th>Джерело</th>
                    <th class="text-right">Дії</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($maps as $map)
                    <tr>
                        <td>
                            <div class="flex items-center gap-3">
                                <div class="h-12 w-16 shrink-0 overflow-hidden rounded-md border border-line/70 bg-black/30">
                                    <img src="{{ asset($map['image']) }}" alt="{{ $map['name'] }}" class="h-full w-full object-cover">
                                </div>
                                <div>
                                    <div class="font-semibold text-white">{{ $map['name'] }}</div>
                                    <div class="max-w-xs truncate text-xs text-zinc-500">{{ $map['desc'] }}</div>
                                </div>
                            </div>
                        </td>
                        <td class="text-zinc-300">{{ $map['size'] }}</td>
                        <td class="text-zinc-300">{{ $map['mode'] }}</td>
                        <td class="text-zinc-300">{{ $map['biome'] }}</td>
                        <td>@include('admin.partials.source-badge', ['source' => $map['source']])</td>
                        <td>
                            <div class="flex flex-wrap items-center justify-end gap-2">
                                <a href="{{ route('admin.maps.edit', $map['slug']) }}" class="rounded-md border border-line px-3 py-1.5 text-xs font-semibold text-zinc-200 transition hover:border-orange-500/50 hover:text-orange-200">Редагувати</a>
                                @if ($map['source'] !== 'default')
                                    <form method="POST" action="{{ route('admin.maps.destroy', $map['slug']) }}" onsubmit="return confirm('{{ $map['source'] === 'override' ? 'Скинути зміни до оригіналу?' : 'Видалити цю карту?' }}')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="rounded-md border border-rose-500/40 px-3 py-1.5 text-xs font-semibold text-rose-300 transition hover:bg-rose-500/10">
                                            {{ $map['source'] === 'override' ? 'Скинути' : 'Видалити' }}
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
