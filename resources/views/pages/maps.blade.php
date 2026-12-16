@extends('layouts.app')

@section('title', 'Карти')
@section('meta_description', 'Карти World of Tanks: біоми, розміри, режими та тактичні особливості.')

@section('content')
<section class="border-b border-line/60 bg-black/20">
    <div class="container-page py-16 lg:py-20">
        <div class="flex flex-wrap items-end justify-between gap-4">
            <div>
                <p class="section-kicker">Локації</p>
                <h1 class="section-title">Карти боїв</h1>
            </div>
            <span class="tag">{{ count($maps) }} локацій · мінікарти</span>
        </div>
        <p class="section-text">Знання карти — половина перемоги. Контролюй ключові напрямки, використовуй укриття, читай мінікарту та адаптуйся до біому.</p>
    </div>
</section>

<section class="container-page py-14">
    <div class="grid gap-6 md:grid-cols-2 xl:grid-cols-3">
        @foreach($maps as $map)
            <article class="panel group overflow-hidden">
                <div class="relative aspect-square overflow-hidden bg-black/40">
                    <img src="{{ asset($map['image']) }}" alt="Мінікарта: {{ $map['name'] }}" loading="lazy" class="h-full w-full object-cover transition duration-500 group-hover:scale-105">
                    <div class="absolute inset-0 bg-gradient-to-t from-panel via-transparent to-black/25"></div>
                    <div class="absolute bottom-4 left-4 right-4 flex items-end justify-between gap-3">
                        <h2 class="font-display text-3xl uppercase leading-none text-white drop-shadow">{{ $map['name'] }}</h2>
                        <span class="tag shrink-0">{{ $map['size'] }}</span>
                    </div>
                </div>
                <div class="p-5">
                    <div class="flex flex-wrap gap-2 text-xs">
                        <span class="rounded-md bg-white/5 px-2 py-1 text-zinc-300">{{ $map['biome'] }}</span>
                        <span class="rounded-md bg-orange-500/10 px-2 py-1 text-orange-200">{{ $map['mode'] }}</span>
                    </div>
                    <p class="mt-4 text-sm leading-6 text-zinc-400">{{ $map['desc'] }}</p>
                </div>
            </article>
        @endforeach
    </div>

    <div class="mt-12 panel p-6 lg:p-8">
        <h2 class="font-display text-3xl uppercase text-white">Тактичні поради</h2>
        <div class="mt-6 grid gap-4 md:grid-cols-3">
            @foreach([
                ['title' => 'Читай напрямки', 'desc' => 'Визнач, де важкі танки можуть продавити, а де СТ мають простір для флангу.'],
                ['title' => 'Контролюй ключові точки', 'desc' => 'Пагорби, кущі, проходи та перехрестя часто вирішують результат бою.'],
                ['title' => 'Адаптуй спорядження', 'desc' => 'На відкритих картах важливіший огляд, у місті — ремонт, аптечка та бронебійність.'],
            ] as $tip)
                <div class="panel-soft p-5">
                    <div class="font-display text-xl uppercase text-orange-300">{{ $tip['title'] }}</div>
                    <p class="mt-2 text-sm text-zinc-400">{{ $tip['desc'] }}</p>
                </div>
            @endforeach
        </div>
    </div>
</section>
@endsection
