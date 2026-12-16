@extends('admin.layout')

@section('title', 'Панель керування')
@section('admin_title', 'Огляд контенту')
@section('admin_subtitle', 'Керуйте каталогом техніки, картами, івентами та ролями користувачів. Зміни одразу з’являються на сайті.')

@section('admin_content')
<div class="mt-6 grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
    @foreach ($stats as $stat)
        <a href="{{ $stat['route'] }}" class="panel p-5 transition hover:border-orange-500/50 hover:bg-white/5">
            <div class="text-xs font-semibold uppercase tracking-[0.25em] text-zinc-500">{{ $stat['label'] }}</div>
            <div class="mt-3 font-display text-4xl text-orange-300">{{ $stat['value'] }}</div>
            <div class="mt-2 text-xs text-zinc-500">Перейти до розділу →</div>
        </a>
    @endforeach
</div>

<div class="mt-6 grid gap-6 lg:grid-cols-[1.4fr_1fr]">
    <div class="panel overflow-hidden">
        <div class="flex items-center justify-between gap-4 border-b border-line/70 px-5 py-4">
            <h2 class="font-display text-2xl uppercase text-white">Останні реєстрації</h2>
            <a href="{{ route('admin.users.index') }}" class="text-xs font-semibold uppercase tracking-wider text-orange-300 hover:text-orange-200">Усі користувачі</a>
        </div>
        <div class="overflow-x-auto">
            <table class="table-dark min-w-full">
                <thead>
                    <tr>
                        <th>Гравець</th>
                        <th>Роль</th>
                        <th>Дата</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($latestUsers as $user)
                        <tr>
                            <td>
                                <div class="font-semibold text-white">{{ $user->name }}</div>
                                <div class="text-xs text-zinc-500">{{ $user->email }}</div>
                            </td>
                            <td>
                                @if ($user->isAdmin())
                                    <span class="tag border-orange-400/50 bg-orange-500/10 text-orange-200">Адмін</span>
                                @else
                                    <span class="inline-flex rounded-full border border-line bg-white/5 px-2.5 py-1 text-[11px] font-semibold uppercase tracking-wider text-zinc-300">Гравець</span>
                                @endif
                            </td>
                            <td class="text-zinc-400">{{ $user->created_at?->format('d.m.Y') ?? '—' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="text-zinc-500">Ще немає зареєстрованих користувачів.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="space-y-6">
        <div class="panel p-5">
            <h2 class="font-display text-2xl uppercase text-white">Стан бази</h2>
            <dl class="mt-4 space-y-3 text-sm">
                <div class="flex items-center justify-between gap-4">
                    <dt class="text-zinc-400">Адміністраторів</dt>
                    <dd class="font-semibold text-orange-200">{{ $admins }}</dd>
                </div>
                <div class="flex items-center justify-between gap-4">
                    <dt class="text-zinc-400">Змін та нових записів</dt>
                    <dd class="font-semibold text-orange-200">{{ $changes }}</dd>
                </div>
            </dl>
            <p class="mt-4 text-xs leading-5 text-zinc-500">Базовий контент зберігається в коді. Редагування створює перевизначення, яке можна скинути до оригіналу.</p>
        </div>

        <div class="panel p-5">
            <h2 class="font-display text-2xl uppercase text-white">Швидкі дії</h2>
            <div class="mt-4 grid gap-2">
                <a href="{{ route('admin.tanks.create') }}" class="btn-primary px-4 py-2 text-xs">+ Додати машину</a>
                <a href="{{ route('admin.maps.create') }}" class="btn-secondary px-4 py-2 text-xs">+ Додати карту</a>
                <a href="{{ route('admin.events.create') }}" class="btn-secondary px-4 py-2 text-xs">+ Додати івент</a>
            </div>
        </div>
    </div>
</div>
@endsection
