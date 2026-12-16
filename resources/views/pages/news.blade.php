@extends('layouts.app')

@section('title', 'Новини')
@section('meta_description', 'Новини World of Tanks: оновлення, релізи, івенти та анонси нового рівня XI з офіційного центру гри.')

@php
    $featured = null;
    foreach ($news as $item) {
        if (! empty($item['featured'])) {
            $featured = $item;
            break;
        }
    }
    $feedCount = count(array_filter($news, fn ($item) => empty($item['featured'])));
@endphp

@section('content')
<section class="border-b border-line/60 bg-black/20">
    <div class="container-page py-16 lg:py-20">
        <p class="section-kicker">Центр новин</p>
        <h1 class="section-title">Новини та оновлення</h1>
        <p class="section-text">Усе, що відбувається у World of Tanks: святкові івенти, мікропатчі, релізи техніки та анонси нового рівня XI. Стрічка зібрана за офіційними публікаціями гри.</p>
        <div class="mt-6 flex flex-wrap gap-3">
            <span class="tag">{{ count($news) }} публікацій</span>
            <span class="tag border-amber-400/40 bg-amber-400/10 text-amber-200">Рівень XI</span>
            <span class="tag border-cyan-400/40 bg-cyan-400/10 text-cyan-100">Holiday Ops 2027</span>
        </div>
    </div>
</section>

@if($featured)
<section class="container-page pt-14">
    <a href="{{ $featured['url'] }}" target="_blank" rel="noopener" class="panel group grid overflow-hidden lg:grid-cols-[1.15fr_.85fr]">
        <div class="relative min-h-64 overflow-hidden">
            <img src="{{ asset($featured['image']) }}" alt="{{ $featured['title'] }}" class="absolute inset-0 h-full w-full object-cover transition duration-700 group-hover:scale-105">
            <div class="absolute inset-0 bg-gradient-to-r from-black/70 via-black/25 to-transparent"></div>
            <div class="absolute left-5 top-5 flex flex-wrap gap-2">
                <span class="tag">Головна новина</span>
                <span class="tag border-amber-400/40 bg-amber-400/10 text-amber-200">Реліз</span>
            </div>
        </div>
        <div class="flex flex-col justify-center p-7 lg:p-10">
            <p class="text-xs font-semibold uppercase tracking-[0.25em] text-orange-300">{{ $featured['date_label'] }}</p>
            <h2 class="mt-3 font-display text-3xl uppercase leading-tight text-white lg:text-4xl">{{ $featured['title'] }}</h2>
            <p class="mt-4 text-base leading-7 text-zinc-300">{{ $featured['excerpt'] }}</p>
            <span class="mt-6 inline-flex items-center gap-2 text-sm font-semibold uppercase tracking-wider text-orange-300">
                Читати на сайті WoT
                <svg class="h-4 w-4 transition group-hover:translate-x-1" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14m-6-6 6 6-6 6"/></svg>
            </span>
        </div>
    </a>
</section>
@endif

<section class="container-page py-14" data-filter-root>
    <div class="panel p-6">
        <div class="flex flex-wrap items-center justify-between gap-4">
            <div>
                <p class="section-kicker">Стрічка</p>
                <h2 class="mt-2 font-display text-2xl uppercase text-white">Останні публікації</h2>
            </div>
            <span class="text-sm text-zinc-400">Знайдено: <span data-filter-count class="font-semibold text-orange-300">{{ $feedCount }}</span></span>
        </div>
        <div class="mt-5 flex flex-wrap gap-2">
            @foreach($categories as $key => $label)
                <button type="button" data-filter-key="category" data-filter-value="{{ $key }}" class="filter-btn {{ $loop->first ? 'filter-btn-active' : '' }}">{{ $label }}</button>
            @endforeach
        </div>
    </div>

    <div class="mt-8 grid gap-6 md:grid-cols-2 xl:grid-cols-3">
        @foreach($news as $item)
            @continue(! empty($item['featured']))
            <article data-filter-item data-category="{{ $item['category'] }}" class="panel group overflow-hidden">
                <a href="{{ $item['url'] }}" target="_blank" rel="noopener" class="flex h-full flex-col">
                    <div class="relative h-48 overflow-hidden">
                        <img src="{{ asset($item['image']) }}" alt="{{ $item['title'] }}" loading="lazy" class="h-full w-full object-cover transition duration-700 group-hover:scale-105">
                        <div class="pointer-events-none absolute inset-0 bg-gradient-to-t from-panel via-transparent to-transparent"></div>
                        <div class="absolute left-4 top-4 flex flex-wrap gap-2">
                            <span class="tag">{{ $categories[$item['category']] ?? $item['category'] }}</span>
                        </div>
                    </div>
                    <div class="flex flex-1 flex-col p-5">
                        <p class="text-xs font-semibold uppercase tracking-[0.22em] text-zinc-500">{{ $item['date_label'] }}</p>
                        <h3 class="mt-2 font-display text-2xl uppercase leading-tight text-white transition group-hover:text-orange-300">{{ $item['title'] }}</h3>
                        <p class="mt-3 flex-1 text-sm leading-6 text-zinc-400">{{ $item['excerpt'] }}</p>
                        <span class="mt-4 inline-flex items-center gap-2 text-xs font-semibold uppercase tracking-wider text-orange-300">
                            Деталі
                            <svg class="h-3.5 w-3.5 transition group-hover:translate-x-1" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14m-6-6 6 6-6 6"/></svg>
                        </span>
                    </div>
                </a>
            </article>
        @endforeach
    </div>

    <div data-filter-empty class="hidden panel mt-8 p-10 text-center">
        <h2 class="font-display text-3xl uppercase text-white">Нових публікацій немає</h2>
        <p class="mt-3 text-zinc-400">Спробуй іншу категорію новин.</p>
    </div>
</section>

<section class="border-t border-line/60 bg-black/20 py-14">
    <div class="container-page grid gap-6 lg:grid-cols-[1fr_.8fr]">
        <div class="panel p-6 lg:p-8">
            <p class="section-kicker">Рівень XI</p>
            <h2 class="mt-2 font-display text-3xl uppercase text-white">Новий рубіж досліджень</h2>
            <p class="mt-3 text-sm leading-6 text-zinc-400">Оновлення 2.4.2 та 2.4.3 принесли машини XI рівня: 28 машин у звичайних боях, нові механіки та окрему гілку апгрейдів замість польових модифікацій. Дослідження відкривається з відповідного танка X рівня.</p>
            <div class="mt-5 flex flex-wrap gap-3">
                <a href="{{ route('tech-tree') }}" class="btn-primary">Дерево досліджень</a>
                <a href="{{ route('tanks') }}" class="btn-secondary">Техніка XI</a>
            </div>
        </div>
        <div class="panel-soft p-6">
            <div class="text-sm font-semibold uppercase tracking-wider text-orange-300">Джерело</div>
            <p class="mt-3 text-sm leading-6 text-zinc-400">Усі публікації ведуть на офіційний новинний центр World of Tanks. Дати вказані за матеріалами Wargaming.</p>
            <div class="mt-4 grid gap-2 text-sm">
                <a href="https://worldoftanks.eu/en/news/" target="_blank" rel="noopener" class="text-zinc-300 hover:text-orange-300">Офіційні новини WoT →</a>
                <a href="https://worldoftanks.eu/en/rss/news/" target="_blank" rel="noopener" class="text-zinc-300 hover:text-orange-300">RSS-стрічка новин →</a>
            </div>
        </div>
    </div>
</section>
@endsection
