@extends('layouts.app')

@section('title', 'Техніка')
@section('meta_description', 'Каталог техніки World of Tanks: нації, класи, рівні, моделі та характеристики.')

@section('content')
<section class="border-b border-line/60 bg-black/20">
    <div class="container-page py-16 lg:py-20">
        <p class="section-kicker">Ангар</p>
        <h1 class="section-title">Техніка та моделі</h1>
        <p class="section-text">Досліджуй машини за націями та класами. Важкі танки тиснуть бронею, СТ ловлять моменти, ЛТ дають засвіт, ПТ-САУ контролюють напрямки, а САУ підтримують команду здалеку.</p>
    </div>
</section>

<section class="container-page py-14" data-filter-root>
    <div class="panel p-6">
        <div class="grid gap-6 lg:grid-cols-2">
            <div>
                <div class="flex items-center justify-between gap-3">
                    <div class="text-sm font-semibold uppercase tracking-wider text-zinc-300">Нація</div>
                    <span class="text-xs uppercase tracking-wider text-zinc-500">{{ count($nations) }} націй</span>
                </div>
                <div class="mt-3 flex flex-wrap gap-2">
                    <button type="button" data-filter-key="nation" data-filter-value="all" class="filter-btn filter-btn-active">Усі</button>
                    @foreach($nations as $nation)
                        <button type="button" data-filter-key="nation" data-filter-value="{{ $nation['id'] }}" class="filter-btn">{{ $nation['name'] }}</button>
                    @endforeach
                </div>
            </div>
            <div>
                <div class="flex items-center justify-between gap-3">
                    <div class="text-sm font-semibold uppercase tracking-wider text-zinc-300">Клас</div>
                    <span class="text-xs uppercase tracking-wider text-zinc-500">{{ count($classes) }} класів</span>
                </div>
                <div class="mt-3 flex flex-wrap gap-2">
                    <button type="button" data-filter-key="class" data-filter-value="all" class="filter-btn filter-btn-active">Усі</button>
                    @foreach($classes as $class)
                        <button type="button" data-filter-key="class" data-filter-value="{{ $class['id'] }}" class="filter-btn">
                            <span class="mr-1 font-semibold text-orange-300">{{ $class['icon'] }}</span>{{ $class['name'] }}
                        </button>
                    @endforeach
                </div>
            </div>
            <div class="lg:col-span-2">
                <div class="flex items-center justify-between gap-3">
                    <div class="text-sm font-semibold uppercase tracking-wider text-zinc-300">Рівень</div>
                    <span class="text-xs uppercase tracking-wider text-amber-300">Нові машини XI</span>
                </div>
                <div class="mt-3 flex flex-wrap gap-2">
                    <button type="button" data-filter-key="tier" data-filter-value="all" class="filter-btn filter-btn-active">Усі</button>
                    @foreach(['XI' => 11, 'X' => 10, 'IX' => 9, 'VIII' => 8, 'VII' => 7, 'VI' => 6, 'V' => 5, 'IV' => 4, 'III' => 3, 'II' => 2, 'I' => 1] as $label => $value)
                        <button type="button" data-filter-key="tier" data-filter-value="{{ $value }}" class="filter-btn {{ $value === 11 ? 'border-amber-400/40 text-amber-200' : '' }}">{{ $label }}</button>
                    @endforeach
                </div>
            </div>
        </div>
        <div class="mt-5 flex flex-wrap items-center justify-between gap-3 border-t border-line/60 pt-4 text-sm text-zinc-400">
            <span>Знайдено: <span data-filter-count class="font-semibold text-orange-300">{{ count($tanks) }}</span></span>
            <button type="button" data-filter-reset class="text-xs font-semibold uppercase tracking-wider text-zinc-400 underline decoration-line underline-offset-4 transition hover:text-orange-300">Скинути фільтри</button>
        </div>
    </div>

    <div class="mt-8 grid gap-6 md:grid-cols-2 xl:grid-cols-3">
        @foreach($tanks as $tank)
            <article data-filter-item data-nation="{{ $tank['nation_id'] }}" data-class="{{ $tank['class_id'] }}" data-tier="{{ $tank['tier'] }}" class="panel overflow-hidden {{ $tank['tier'] === 11 ? 'ring-1 ring-amber-400/30' : '' }}">
                <div class="relative h-56 overflow-hidden bg-[radial-gradient(circle_at_50%_25%,rgba(255,140,0,.18),transparent_62%)]">
                    <div class="absolute inset-0 bg-[radial-gradient(circle_at_50%_120%,rgba(255,255,255,.06),transparent_55%)]"></div>
                    <img src="{{ asset($tank['image']) }}" alt="{{ $tank['name'] }}" loading="lazy" class="relative h-full w-full object-contain object-bottom p-2 drop-shadow-[0_18px_26px_rgba(0,0,0,.6)]">
                    <div class="pointer-events-none absolute inset-0 bg-gradient-to-t from-panel via-transparent to-transparent"></div>
                    <div class="absolute left-4 top-4 flex flex-wrap gap-2">
                        <span class="tag">{{ $tank['nation'] }}</span>
                        <span class="tag border-zinc-500/40 bg-black/30 text-zinc-200">{{ $tank['class'] }}</span>
                        <span class="tag border-amber-400/40 bg-amber-400/10 text-amber-200">Рівень {{ $tank['tier'] }}</span>
                    </div>
                </div>
                <div class="p-5">
                    <h2 class="font-display text-2xl uppercase text-white">{{ $tank['name'] }}</h2>
                    <p class="mt-2 text-sm leading-6 text-zinc-400">{{ $tank['description'] }}</p>
                    <div class="mt-4 flex flex-wrap gap-2">
                        @foreach($tank['strengths'] as $s)
                            <span class="rounded-md bg-white/5 px-2 py-1 text-xs text-zinc-300">{{ $s }}</span>
                        @endforeach
                    </div>
                </div>
            </article>
        @endforeach
    </div>

    <div data-filter-empty class="hidden panel mt-8 p-10 text-center">
        <h2 class="font-display text-3xl uppercase text-white">Нічого не знайдено</h2>
        <p class="mt-3 text-zinc-400">Спробуй іншу націю або клас техніки.</p>
    </div>
</section>

<section class="border-t border-line/60 bg-black/20 py-14">
    <div class="container-page">
        <p class="section-kicker">Нації</p>
        <h2 class="section-title">Дерева та стиль гри</h2>
        <div class="mt-8 grid gap-4 md:grid-cols-2 xl:grid-cols-3">
            @foreach($nations as $nation)
                <div class="panel-soft p-5">
                    <div class="flex items-center justify-between">
                        <h3 class="font-display text-2xl uppercase text-white">{{ $nation['name'] }}</h3>
                        <span class="text-xs uppercase tracking-wider text-orange-300">{{ strtoupper($nation['id']) }}</span>
                    </div>
                    <p class="mt-2 text-sm text-zinc-400">{{ $nation['style'] }}</p>
                    <p class="mt-3 text-sm text-zinc-300"><span class="text-zinc-500">Топи:</span> {{ $nation['highlight'] }}</p>
                </div>
            @endforeach
        </div>
    </div>
</section>
@endsection
