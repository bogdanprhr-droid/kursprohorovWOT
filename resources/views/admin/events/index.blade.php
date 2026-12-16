@extends('admin.layout')

@section('title', 'Івенти — адмінка')
@section('admin_title', 'Івенти та сезони')
@section('admin_subtitle', 'Керуйте списком подій на сторінці «Івенти» та на головній. Тип «winter» підсвічується зимовим стилем.')

@section('admin_content')
<div class="mt-6 flex flex-wrap items-center justify-between gap-3">
    <p class="text-sm text-zinc-400">Усього івентів: <span class="font-semibold text-orange-300">{{ count($events) }}</span></p>
    <a href="{{ route('admin.events.create') }}" class="btn-primary px-4 py-2 text-xs">+ Додати івент</a>
</div>

<div class="panel mt-4 overflow-hidden">
    <div class="overflow-x-auto">
        <table class="table-dark min-w-full">
            <thead>
                <tr>
                    <th>Івент</th>
                    <th>Період</th>
                    <th>Статус</th>
                    <th>Тип</th>
                    <th>Джерело</th>
                    <th class="text-right">Дії</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($events as $event)
                    <tr>
                        <td>
                            <div class="font-semibold text-white">{{ $event['name'] }}</div>
                            <div class="max-w-md truncate text-xs text-zinc-500">{{ $event['desc'] }}</div>
                        </td>
                        <td class="text-zinc-300">{{ $event['period'] }}</td>
                        <td class="text-zinc-300">{{ $event['status'] }}</td>
                        <td>
                            <span class="tag {{ $event['type'] === 'winter' ? 'border-cyan-400/40 bg-cyan-400/10 text-cyan-100' : '' }}">{{ $event['type'] }}</span>
                        </td>
                        <td>@include('admin.partials.source-badge', ['source' => $event['source']])</td>
                        <td>
                            <div class="flex flex-wrap items-center justify-end gap-2">
                                <a href="{{ route('admin.events.edit', $event['slug']) }}" class="rounded-md border border-line px-3 py-1.5 text-xs font-semibold text-zinc-200 transition hover:border-orange-500/50 hover:text-orange-200">Редагувати</a>
                                @if ($event['source'] !== 'default')
                                    <form method="POST" action="{{ route('admin.events.destroy', $event['slug']) }}" onsubmit="return confirm('{{ $event['source'] === 'override' ? 'Скинути зміни до оригіналу?' : 'Видалити цей івент?' }}')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="rounded-md border border-rose-500/40 px-3 py-1.5 text-xs font-semibold text-rose-300 transition hover:bg-rose-500/10">
                                            {{ $event['source'] === 'override' ? 'Скинути' : 'Видалити' }}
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
