@extends('layouts.app')

@section('title', 'Клани та взводи')
@section('meta_description', 'Клани, взводи, командна гра та рейтинги у World of Tanks.')

@section('content')
<section class="border-b border-line/60 bg-black/20">
    <div class="container-page py-16 lg:py-20">
        <p class="section-kicker">Спільнота</p>
        <h1 class="section-title">Клани та взводи</h1>
        <p class="section-text">Грай не один. Вступай у клан, збирай взвод, координуй ролі та бери участь у командних режимах, івентах і Укріпрайонах.</p>
    </div>
</section>

<section class="container-page py-14 grid gap-8 xl:grid-cols-[1.4fr_.9fr]">
    <div class="panel overflow-hidden">
        <div class="border-b border-line/70 px-6 py-5">
            <h2 class="font-display text-2xl uppercase text-white">Рейтинг кланів (демо)</h2>
        </div>
        <div class="overflow-x-auto">
            <table class="table-dark min-w-full">
                <thead>
                    <tr>
                        <th>Тег</th>
                        <th>Назва</th>
                        <th>Рейтинг</th>
                        <th>Гравці</th>
                        <th>Фокус</th>
                        <th>Регіон</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($clans as $clan)
                        <tr>
                            <td class="font-semibold text-orange-300">{{ $clan['tag'] }}</td>
                            <td>{{ $clan['name'] }}</td>
                            <td>{{ number_format($clan['rating'], 0, ',', ' ') }}</td>
                            <td>{{ $clan['members'] }}/100</td>
                            <td class="text-zinc-400">{{ $clan['focus'] }}</td>
                            <td>{{ $clan['region'] }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <div class="space-y-6">
        <div class="panel p-6">
            <p class="section-kicker">Взводи</p>
            <h2 class="mt-2 font-display text-3xl uppercase text-white">Грай командою</h2>
            <div class="mt-5 space-y-4">
                @foreach($platoonTips as $tip)
                    <div class="panel-soft p-4">
                        <div class="font-semibold text-white">{{ $tip['title'] }}</div>
                        <p class="mt-1 text-sm text-zinc-400">{{ $tip['desc'] }}</p>
                    </div>
                @endforeach
            </div>
        </div>
        <div class="panel p-6 border-orange-500/20">
            <h3 class="font-display text-2xl uppercase text-white">Переваги клану</h3>
            <ul class="mt-4 space-y-3 text-sm text-zinc-300">
                <li class="flex gap-2"><span class="text-orange-400">■</span>Командна координація у випадкових і рейтингових боях.</li>
                <li class="flex gap-2"><span class="text-orange-400">■</span>Доступ до кланових активностей і спільних цілей.</li>
                <li class="flex gap-2"><span class="text-orange-400">■</span>Швидший обмін досвідом, тактиками та збірками.</li>
            </ul>
        </div>
    </div>
</section>
@endsection