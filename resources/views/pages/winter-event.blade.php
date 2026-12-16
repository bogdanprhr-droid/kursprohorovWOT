@extends('layouts.app')

@section('title', 'Новорічний наступ 2027 — Holiday Ops')
@section('meta_description', 'Новорічний наступ 2027 у World of Tanks: великі коробки, вміст і шанси випадання, преміум техніка X рівня, 3D-стилі та придбання наборів.')

@section('content')
@php
    $accentMap = [
        'sky' => [
            'badge' => 'border-sky-400/40 bg-sky-400/10 text-sky-200',
            'glow' => 'bg-sky-400/20',
            'image' => 'from-sky-500/25 via-cyan-400/5 to-transparent',
            'button' => 'border-sky-400/40 bg-sky-400/10 text-sky-100 hover:bg-sky-400/20',
        ],
        'rose' => [
            'badge' => 'border-rose-400/40 bg-rose-400/10 text-rose-200',
            'glow' => 'bg-rose-400/20',
            'image' => 'from-rose-500/25 via-pink-400/5 to-transparent',
            'button' => 'border-rose-400/40 bg-rose-400/10 text-rose-100 hover:bg-rose-400/20',
        ],
        'violet' => [
            'badge' => 'border-violet-400/40 bg-violet-400/10 text-violet-200',
            'glow' => 'bg-violet-400/20',
            'image' => 'from-violet-500/25 via-fuchsia-400/5 to-transparent',
            'button' => 'border-violet-400/40 bg-violet-400/10 text-violet-100 hover:bg-violet-400/20',
        ],
        'amber' => [
            'badge' => 'border-amber-400/40 bg-amber-400/10 text-amber-200',
            'glow' => 'bg-amber-400/20',
            'image' => 'from-amber-500/25 via-orange-400/5 to-transparent',
            'button' => 'border-amber-400/40 bg-amber-400/10 text-amber-100 hover:bg-amber-400/20',
        ],
    ];

    $toneBars = [
        'emerald' => 'from-emerald-500 to-teal-300',
        'amber' => 'from-amber-500 to-orange-300',
        'orange' => 'from-orange-600 to-amber-400',
        'violet' => 'from-violet-500 to-fuchsia-300',
        'sky' => 'from-sky-500 to-cyan-300',
        'rose' => 'from-rose-500 to-pink-300',
        'zinc' => 'from-zinc-500 to-zinc-300',
    ];

    $orderTypes = [
        'all-four' => [
            'label' => $event['bundle']['name'],
            'quantities' => collect($event['bundle']['bundles'])
                ->mapWithKeys(fn ($bundle) => [(string) $bundle['quantity'] => ['discount' => $bundle['discount'], 'url' => $bundle['url']]])
                ->all(),
        ],
    ];

    foreach ($event['boxes'] as $box) {
        $orderTypes[$box['slug']] = [
            'label' => $box['name'],
            'quantities' => collect($box['bundles'])
                ->mapWithKeys(fn ($bundle) => [(string) $bundle['quantity'] => ['discount' => $bundle['discount'], 'url' => $bundle['url']]])
                ->all(),
        ];
    }
@endphp

<section data-force-dark class="relative overflow-hidden border-b border-cyan-400/20">
    <div class="absolute inset-0 bg-cover bg-center" style="background-image:url('{{ asset($event['hero_image']) }}');"></div>
    <div class="absolute inset-0 bg-gradient-to-r from-[#08131d]/95 via-[#08131d]/85 to-[#08131d]/35"></div>
    <div class="absolute inset-0 bg-[radial-gradient(circle_at_18%_20%,rgba(103,232,249,.24),transparent_28%),radial-gradient(circle_at_82%_32%,rgba(255,159,26,.2),transparent_30%),linear-gradient(180deg,rgba(8,19,29,.2),rgba(8,15,22,.82))]"></div>
    <div class="snowfall absolute inset-0"></div>

    <div class="container-page relative py-20 lg:py-28">
        <div class="grid items-center gap-14 lg:grid-cols-[1.05fr_.95fr]">
            <div>
                <div class="flex flex-wrap items-center gap-3">
                    <span class="tag border-cyan-400/40 bg-cyan-400/10 text-cyan-100">Holiday Ops 2027</span>
                    <span class="tag border-emerald-400/40 bg-emerald-400/10 text-emerald-200">{{ $event['status'] }}</span>
                    <span class="text-xs font-semibold uppercase tracking-[0.22em] text-cyan-100/80">{{ $event['dates'] }}</span>
                </div>

                <h1 class="mt-6 font-display text-5xl uppercase leading-[0.92] text-white sm:text-6xl xl:text-7xl">
                    Новорічний
                    <span class="block bg-gradient-to-r from-cyan-200 via-white to-amber-300 bg-clip-text text-transparent">наступ 2027</span>
                </h1>
                <p class="mt-4 font-display text-2xl uppercase tracking-[0.22em] text-cyan-200/80">Holiday Ops 2027</p>
                <p class="mt-6 max-w-2xl text-lg leading-8 text-zinc-200">{{ $event['tagline'] }}</p>

                <div class="mt-8 grid grid-cols-2 gap-3 sm:grid-cols-4">
                    @foreach($event['hero_stats'] as $stat)
                        <div class="rounded-xl border border-white/10 bg-white/5 p-4 backdrop-blur">
                            <div class="font-display text-3xl text-amber-300">{{ $stat['value'] }}</div>
                            <div class="mt-1 text-[11px] uppercase leading-4 tracking-wider text-zinc-300">{{ $stat['label'] }}</div>
                        </div>
                    @endforeach
                </div>

                <div class="mt-9 flex flex-wrap gap-4">
                    <a href="#boxes" class="btn-primary from-cyan-600 to-sky-400 text-slate-950 hover:from-cyan-500 hover:to-sky-300">До великих коробок</a>
                    <a href="{{ $event['links'][0]['url'] }}" target="_blank" rel="noopener" class="btn-secondary border-cyan-400/40 bg-cyan-400/10 text-cyan-100 hover:bg-cyan-400/20">Офіційний гід</a>
                </div>
            </div>

            <div class="relative">
                <div class="absolute -inset-8 rounded-full bg-cyan-400/10 blur-3xl"></div>
                <div class="relative grid grid-cols-2 gap-4">
                    @foreach($event['boxes'] as $box)
                        @php $accent = $accentMap[$box['accent']]; @endphp
                        <a href="#{{ $box['slug'] }}" class="group rounded-2xl border border-white/15 bg-black/25 p-3 backdrop-blur transition hover:-translate-y-1 hover:border-cyan-300/50">
                            <div class="relative flex h-32 items-center justify-center overflow-hidden rounded-xl bg-gradient-to-b {{ $accent['image'] }}">
                                <div class="absolute inset-0 {{ $accent['glow'] }} blur-2xl"></div>
                                <img src="{{ asset($box['image']) }}" alt="{{ $box['name'] }}" class="relative h-full w-full object-contain p-2 drop-shadow-[0_16px_22px_rgba(0,0,0,.55)] transition duration-500 group-hover:scale-105">
                            </div>
                            <div class="mt-3 text-center">
                                <div class="text-xs font-semibold uppercase tracking-wider text-white">{{ $box['name_en'] }}</div>
                                <div class="mt-1 text-[11px] text-zinc-400">{{ $box['resource'] }}</div>
                            </div>
                        </a>
                    @endforeach
                </div>
                <p class="mt-4 text-center text-xs text-zinc-400">У кожній коробці — 250 золота та ресурси події</p>
            </div>
        </div>
    </div>
</section>

<section class="container-page py-14 lg:py-16">
    <div class="grid gap-5 md:grid-cols-3">
        @foreach($event['guaranteed'] as $item)
            <div class="panel flex items-center gap-5 p-5">
                <div class="flex h-20 w-20 shrink-0 items-center justify-center rounded-xl border border-line/70 bg-white/5">
                    <img src="{{ asset($item['image']) }}" alt="" class="h-16 w-16 object-contain">
                </div>
                <div>
                    <div class="font-display text-3xl text-amber-300">{{ $item['value'] }}</div>
                    <div class="text-sm font-semibold text-white">{{ $item['label'] }}</div>
                    <div class="mt-1 text-xs leading-5 text-zinc-400">{{ $item['note'] }}</div>
                </div>
            </div>
        @endforeach
    </div>
</section>

<section id="boxes" class="border-y border-line/60 bg-black/20 py-14 lg:py-16">
    <div class="container-page">
        <div class="flex flex-col gap-5 lg:flex-row lg:items-end lg:justify-between">
            <div>
                <p class="section-kicker text-cyan-300">Великі коробки</p>
                <h2 class="section-title">Чотири типи — один святковий пул</h2>
                <p class="section-text">Кожен тип коробки дає 50 одиниць ресурсів свого типу та 150 випадкових ресурсів. Обирайте окремий тип або набір з усіма чотирма — що більший набір, то більша знижка.</p>
            </div>
            <div class="flex flex-wrap gap-2">
                <span class="tag border-cyan-400/40 bg-cyan-400/10 text-cyan-100">250 золота гарантовано</span>
                <span class="tag border-amber-400/40 bg-amber-400/10 text-amber-200">1 з 50 — преміум VIII–X</span>
            </div>
        </div>

        <div class="mt-6 flex flex-wrap items-center gap-3">
            <button type="button" data-order-open data-order-type="all-four" data-order-quantity="12" class="btn-primary from-cyan-600 to-sky-400 text-slate-950 hover:from-cyan-500 hover:to-sky-300">
                Оформити демо-замовлення
            </button>
            <span class="text-xs leading-5 text-zinc-500">Демонстраційна форма: оберіть набір, заповніть дані — оплата не стягується.</span>
        </div>

        <div class="mt-9 grid gap-6 md:grid-cols-2 xl:grid-cols-4">
            @foreach($event['boxes'] as $box)
                @php $accent = $accentMap[$box['accent']]; @endphp
                <article id="{{ $box['slug'] }}" class="panel flex flex-col overflow-hidden {{ $accent['badge'] }}">
                    <div class="relative flex h-52 items-center justify-center overflow-hidden bg-gradient-to-b {{ $accent['image'] }}">
                        <div class="absolute inset-0 {{ $accent['glow'] }} blur-3xl"></div>
                        <img src="{{ asset($box['image']) }}" alt="{{ $box['name'] }}" loading="lazy" class="relative h-full w-full object-contain p-4 drop-shadow-[0_18px_26px_rgba(0,0,0,.5)]">
                        <span class="tag absolute left-4 top-4 {{ $accent['badge'] }}">{{ $box['name_en'] }}</span>
                    </div>
                    <div class="flex flex-1 flex-col p-5">
                        <h3 class="font-display text-2xl uppercase leading-tight text-white">{{ $box['name'] }}</h3>
                        <p class="mt-2 flex-1 text-sm leading-6 text-zinc-400">{{ $box['description'] }}</p>
                        <div class="mt-4 rounded-lg border border-line/60 bg-white/5 px-3 py-2 text-xs text-zinc-300">
                            <span class="font-semibold text-white">{{ $box['resource'] }}</span> — 50 од. у кожній коробці
                        </div>
                        <div class="mt-4 grid gap-2">
                            @foreach($box['bundles'] as $bundle)
                                <button type="button" data-order-open data-order-type="{{ $box['slug'] }}" data-order-quantity="{{ $bundle['quantity'] }}" class="group flex w-full items-center justify-between gap-3 rounded-lg border border-line/70 bg-black/20 px-3 py-2 text-left transition hover:border-orange-400/50 hover:bg-orange-500/10">
                                    <span class="text-sm font-semibold text-white">{{ $bundle['quantity'] }} коробок</span>
                                    <span class="rounded-full bg-amber-400/15 px-2 py-0.5 text-[11px] font-bold text-amber-300">−{{ $bundle['discount'] }}%</span>
                                    <span class="text-[11px] font-semibold uppercase tracking-wider text-orange-300 group-hover:text-orange-200">Купити →</span>
                                </button>
                            @endforeach
                        </div>
                    </div>
                </article>
            @endforeach
        </div>

        <div class="mt-8 panel overflow-hidden">
            <div class="grid lg:grid-cols-[.6fr_1.4fr]">
                <div class="relative flex min-h-64 items-center justify-center overflow-hidden bg-gradient-to-br from-amber-500/25 via-orange-500/10 to-cyan-500/10 p-8">
                    <div class="absolute inset-0 bg-amber-400/10 blur-3xl"></div>
                    <img src="{{ asset($event['bundle']['image']) }}" alt="{{ $event['bundle']['name'] }}" loading="lazy" class="relative h-56 w-full object-contain drop-shadow-[0_20px_30px_rgba(0,0,0,.5)]">
                </div>
                <div class="p-6 lg:p-8">
                    <div class="flex flex-wrap items-center gap-3">
                        <span class="tag border-amber-400/40 bg-amber-400/10 text-amber-200">Найкраща ціна</span>
                        <span class="text-xs uppercase tracking-[0.22em] text-zinc-500">{{ $event['bundle']['name_en'] }}</span>
                    </div>
                    <h3 class="mt-3 font-display text-3xl uppercase text-white">{{ $event['bundle']['name'] }}</h3>
                    <p class="mt-2 text-sm leading-6 text-zinc-400">{{ $event['bundle']['description'] }}</p>
                    <div class="mt-5 grid gap-2 sm:grid-cols-2">
                        @foreach($event['bundle']['bundles'] as $bundle)
                            <button type="button" data-order-open data-order-type="all-four" data-order-quantity="{{ $bundle['quantity'] }}" class="group flex w-full items-center justify-between gap-3 rounded-xl border border-line/70 bg-black/20 px-4 py-3 text-left transition hover:border-amber-400/50 hover:bg-amber-400/10">
                                <span class="font-semibold text-white">{{ $bundle['quantity'] }} коробок</span>
                                <span class="text-xs font-bold text-amber-300">−{{ $bundle['discount'] }}%</span>
                                <span class="text-[11px] font-semibold uppercase tracking-wider text-orange-300 group-hover:text-orange-200">Придбати</span>
                            </button>
                        @endforeach
                    </div>
                    <p class="mt-4 text-xs leading-5 text-zinc-500">Кнопки відкривають демо-оформлення замовлення. Оплата не стягується, а в модальному вікні є посилання на офіційний преміум-магазин Wargaming. Великі коробки недоступні для придбання в Бельгії.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="container-page py-14 lg:py-16">
    <div class="grid gap-10 lg:grid-cols-[1.15fr_.85fr]">
        <div>
            <p class="section-kicker text-cyan-300">Шанси та гарантії</p>
            <h2 class="section-title">Що може випасти з коробки</h2>
            <p class="section-text">У кожній коробці гарантовано є золото й ресурси. Додатково можуть випасти преміум машини, 3D-стилі, 3D-обвіси, прикраси та бонуси.</p>

            <div class="mt-8 overflow-hidden panel">
                <div class="overflow-x-auto">
                    <table class="table-dark min-w-full">
                        <thead>
                            <tr>
                                <th>Нагорода</th>
                                <th>Тип</th>
                                <th class="min-w-48">Шанс</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($event['chances'] as $chance)
                                <tr>
                                    <td>
                                        <div class="font-semibold text-white">{{ $chance['name'] }}</div>
                                        <div class="mt-1 max-w-md text-xs leading-5 text-zinc-500">{{ $chance['note'] }}</div>
                                    </td>
                                    <td>
                                        <span class="tag {{ $chance['type'] === 'Гарантія' ? 'border-emerald-400/40 bg-emerald-400/10 text-emerald-200' : 'border-zinc-500/40 bg-zinc-500/10 text-zinc-300' }}">{{ $chance['type'] }}</span>
                                    </td>
                                    <td>
                                        <div class="flex items-center gap-3">
                                            <div class="h-2 flex-1 overflow-hidden rounded-full bg-white/10">
                                                <div class="h-full rounded-full bg-gradient-to-r {{ $toneBars[$chance['tone']] }}" style="width: {{ $chance['percent'] }}%"></div>
                                            </div>
                                            <span class="w-16 shrink-0 text-right text-sm font-semibold text-amber-300">{{ $chance['chance'] }}</span>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
            <p class="mt-3 text-xs leading-5 text-zinc-500">{{ $event['chance_note'] }}</p>
        </div>

        <aside class="space-y-5">
            <div class="panel p-6">
                <p class="section-kicker text-amber-300">Гарантія техніки</p>
                <h3 class="mt-2 font-display text-3xl uppercase text-white">1 з 50 коробок</h3>
                <p class="mt-3 text-sm leading-6 text-zinc-400">Якщо перші 49 коробок не принесли преміум машину VIII–X рівня, 50-та гарантовано буде з нею. Лічильник скидається після кожного випадання.</p>
                <div class="mt-5 grid grid-cols-10 gap-1.5">
                    @for($i = 1; $i <= 50; $i++)
                        <span class="h-2.5 rounded-full {{ $i === 50 ? 'bg-amber-400 shadow-[0_0_10px_rgba(251,191,36,.8)]' : 'bg-white/15' }}" title="{{ $i }}-а коробка"></span>
                    @endfor
                </div>
                <div class="mt-3 flex justify-between text-[11px] uppercase tracking-wider text-zinc-500">
                    <span>1-а коробка</span>
                    <span class="text-amber-300">50-а — гарантія</span>
                </div>
            </div>

            <div class="panel p-6">
                <div class="flex items-center justify-between gap-3">
                    <div>
                        <p class="section-kicker text-cyan-300">Бонус</p>
                        <h3 class="mt-2 font-display text-2xl uppercase text-white">Ziqiang IX</h3>
                    </div>
                    <span class="tag border-cyan-400/40 bg-cyan-400/10 text-cyan-100">Китай</span>
                </div>
                <p class="mt-3 text-sm leading-6 text-zinc-400">{{ $event['bonus_vehicle']['condition'] }}</p>
                <a href="#ziqiang" class="mt-4 inline-flex text-sm font-semibold text-cyan-300 underline decoration-cyan-400/40 underline-offset-4 hover:text-cyan-200">Деталі бонусної машини →</a>
            </div>

            <div class="panel p-6">
                <p class="section-kicker text-orange-300">Офіційні джерела</p>
                <div class="mt-3 grid gap-2 text-sm">
                    @foreach($event['links'] as $link)
                        <a href="{{ $link['url'] }}" target="_blank" rel="noopener" class="text-zinc-300 hover:text-orange-300">{{ $link['label'] }} →</a>
                    @endforeach
                </div>
            </div>
        </aside>
    </div>
</section>

<section class="border-y border-line/60 bg-black/20 py-14 lg:py-16">
    <div class="container-page">
        <div class="flex flex-col gap-5 lg:flex-row lg:items-end lg:justify-between">
            <div>
                <p class="section-kicker text-amber-300">Преміум техніка</p>
                <h2 class="section-title">Шість нових машин VIII–X</h2>
                <p class="section-text">Уперше з великих коробок може випасти преміум техніка X рівня. Машини VIII–X не повторюються, доки ви не зберете всі шість.</p>
            </div>
            <span class="tag border-amber-400/40 bg-amber-400/10 text-amber-200">X рівень уперше</span>
        </div>

        <div class="mt-9 grid gap-6 md:grid-cols-2 xl:grid-cols-3">
            @foreach($event['vehicles'] as $vehicle)
                <article class="panel group overflow-hidden">
                    <div class="relative h-44 overflow-hidden bg-[radial-gradient(circle_at_50%_30%,rgba(255,140,0,.2),transparent_65%)]">
                        <img src="{{ asset($vehicle['image']) }}" alt="{{ $vehicle['name'] }}" loading="lazy" class="relative h-full w-full object-contain p-3 drop-shadow-[0_18px_24px_rgba(0,0,0,.55)] transition duration-500 group-hover:scale-105">
                        <span class="tag absolute left-4 top-4 border-amber-400/40 bg-amber-400/10 text-amber-200">Рівень {{ $vehicle['tier'] }}</span>
                    </div>
                    <div class="p-5">
                        <div class="text-xs uppercase tracking-wider text-orange-300">{{ $vehicle['nation'] }} · {{ $vehicle['class'] }}</div>
                        <h3 class="mt-1 font-display text-2xl uppercase text-white">{{ $vehicle['name'] }}</h3>
                        <p class="mt-2 text-sm leading-6 text-zinc-400">{{ $vehicle['note'] }}</p>
                    </div>
                </article>
            @endforeach
        </div>

        <div class="mt-6 grid gap-6 lg:grid-cols-[.85fr_1.15fr]">
            <div id="ziqiang" class="panel overflow-hidden">
                <div data-force-dark class="relative h-56 overflow-hidden">
                    <img src="{{ asset($event['bonus_vehicle']['image']) }}" alt="{{ $event['bonus_vehicle']['name'] }}" class="h-full w-full object-cover">
                    <div class="absolute inset-0 bg-gradient-to-t from-[#08131d] via-[#08131d]/30 to-transparent"></div>
                    <div class="absolute bottom-4 left-5">
                        <span class="tag border-cyan-400/40 bg-cyan-400/10 text-cyan-100">Бонус за 10 коробок</span>
                        <div class="mt-2 font-display text-3xl uppercase text-white">{{ $event['bonus_vehicle']['name'] }} <span class="text-cyan-200">IX</span></div>
                    </div>
                </div>
                <div class="p-6">
                    <p class="text-sm leading-6 text-zinc-400">{{ $event['bonus_vehicle']['note'] }}</p>
                </div>
            </div>

            <div class="panel p-6 lg:p-8">
                <p class="section-kicker">Низькі рівні</p>
                <h3 class="mt-2 font-display text-3xl uppercase text-white">Ще п’ять преміум машин II–V</h3>
                <p class="mt-3 text-sm leading-6 text-zinc-400">Крім високорівневої техніки, з коробок можуть випасти п’ять нових преміум машин низьких рівнів — для колекції та швидкого старту.</p>
                <div class="mt-5 grid gap-2 sm:grid-cols-2">
                    @foreach($event['low_tier'] as $tank)
                        <div class="flex items-center justify-between gap-3 rounded-lg border border-line/60 bg-black/20 px-3 py-2">
                            <div>
                                <div class="text-sm font-semibold text-white">{{ $tank['name'] }}</div>
                                <div class="text-[11px] text-zinc-500">{{ $tank['nation'] }} · {{ $tank['class'] }}</div>
                            </div>
                            <span class="tag border-zinc-500/40 bg-zinc-500/10 text-zinc-300">{{ $tank['tier'] }}</span>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</section>

<section class="container-page py-14 lg:py-16">
    <div class="flex flex-col gap-5 lg:flex-row lg:items-end lg:justify-between">
        <div>
            <p class="section-kicker text-violet-300">Колекції</p>
            <h2 class="section-title">Стилі, обвіси та прикраси</h2>
            <p class="section-text">Косметика випадає без дублікатів, поки ви не зберете колекцію. Деякі прикраси змінюють базовий колір вашої ялинки.</p>
        </div>
        <span class="tag border-violet-400/40 bg-violet-400/10 text-violet-200">10 стилів · 15 обвісів</span>
    </div>

    <div class="mt-8 grid gap-6 md:grid-cols-3">
        @foreach($event['rewards'] as $reward)
            <article class="panel group overflow-hidden">
                <div class="relative h-44 overflow-hidden bg-black/20">
                    <img src="{{ asset($reward['image']) }}" alt="{{ $reward['title'] }}" loading="lazy" class="h-full w-full object-cover transition duration-700 group-hover:scale-105">
                    <div class="absolute inset-0 bg-gradient-to-t from-panel via-transparent to-transparent"></div>
                    <span class="tag absolute left-4 top-4 border-violet-400/40 bg-violet-400/10 text-violet-200">{{ $reward['tag'] }}</span>
                </div>
                <div class="p-5">
                    <h3 class="font-display text-2xl uppercase text-white">{{ $reward['title'] }}</h3>
                    <p class="mt-2 text-sm leading-6 text-zinc-400">{{ $reward['desc'] }}</p>
                </div>
            </article>
        @endforeach
    </div>
</section>

<section class="border-y border-line/60 bg-black/20 py-14 lg:py-16">
    <div class="container-page">
        <p class="section-kicker text-cyan-300">Що ще в події</p>
        <h2 class="section-title">Новорічний наступ — це більше, ніж коробки</h2>
        <div class="mt-8 grid gap-5 md:grid-cols-2 xl:grid-cols-3">
            @foreach($event['activities'] as $activity)
                <div class="panel p-6">
                    <div class="flex h-11 w-11 items-center justify-center rounded-xl border border-cyan-400/30 bg-cyan-400/10 text-cyan-100">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 3l2.3 4.7 5.2.8-3.8 3.7.9 5.2L12 15l-4.6 2.4.9-5.2-3.8-3.7 5.2-.8L12 3z"/></svg>
                    </div>
                    <h3 class="mt-4 font-display text-2xl uppercase text-white">{{ $activity['title'] }}</h3>
                    <p class="mt-2 text-sm leading-6 text-zinc-400">{{ $activity['desc'] }}</p>
                </div>
            @endforeach
        </div>
    </div>
</section>

<section class="container-page py-14 lg:py-16">
    <div class="grid gap-8 lg:grid-cols-[.75fr_1.25fr]">
        <div>
            <p class="section-kicker">Питання та відповіді</p>
            <h2 class="section-title">Коротко про головне</h2>
            <p class="section-text">Найчастіші запитання про великі коробки, гарантії та бонусну техніку.</p>
        </div>
        <div class="space-y-3">
            @foreach($event['faq'] as $faq)
                <details class="panel group p-5">
                    <summary class="flex cursor-pointer list-none items-center justify-between gap-4 font-display text-xl uppercase text-white">
                        {{ $faq['q'] }}
                        <span class="text-orange-300 transition group-open:rotate-45">+</span>
                    </summary>
                    <p class="mt-3 text-sm leading-6 text-zinc-400">{{ $faq['a'] }}</p>
                </details>
            @endforeach
        </div>
    </div>

    <div class="mt-12 panel relative overflow-hidden p-8 text-center lg:p-10">
        <div class="absolute inset-0 bg-[radial-gradient(circle_at_20%_20%,rgba(103,232,249,.16),transparent_30%),radial-gradient(circle_at_80%_30%,rgba(255,159,26,.16),transparent_30%)]"></div>
        <div class="relative">
            <p class="section-kicker text-cyan-300">Святковий сезон</p>
            <h2 class="mt-2 font-display text-4xl uppercase text-white">Обирайте коробки та прикрашайте містечко</h2>
            <p class="mx-auto mt-4 max-w-2xl text-sm leading-7 text-zinc-400">Відкривайте великі коробки до завершення Новорічного наступу, щоб отримати ресурси події та прикраси. Невідкриті коробки автоматично відкриються після завершення, але вже без цих бонусів.</p>
            <div class="mt-7 flex flex-wrap justify-center gap-4">
                <button type="button" data-order-open data-order-type="all-four" data-order-quantity="12" class="btn-primary from-cyan-600 to-sky-400 text-slate-950 hover:from-cyan-500 hover:to-sky-300">Придбати коробки</button>
                <a href="{{ route('events') }}" class="btn-secondary">До всіх івентів</a>
                <a href="{{ route('tanks') }}" class="btn-secondary">Підібрати техніку</a>
            </div>
        </div>
    </div>
</section>

<dialog data-order-dialog class="max-h-[90vh] w-[calc(100vw-2rem)] max-w-2xl overflow-y-auto rounded-2xl border border-line bg-panel p-0 text-zinc-100 shadow-2xl backdrop:bg-slate-950/80">
    <div class="flex items-start justify-between gap-4 border-b border-line/70 px-6 py-5">
        <div>
            <p class="section-kicker text-cyan-300">Демо-замовлення</p>
            <h2 class="mt-1 font-display text-3xl uppercase text-white">Придбати коробки</h2>
            <p class="mt-1 text-xs leading-5 text-zinc-500">Оберіть тип і розмір набору. Це демонстраційна форма — реальна оплата не стягується.</p>
        </div>
        <button type="button" data-order-close aria-label="Закрити" class="inline-flex h-9 w-9 shrink-0 items-center justify-center rounded-lg border border-line/70 text-zinc-400 transition hover:border-orange-400/50 hover:text-orange-300">
            <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 6l12 12M18 6L6 18"/></svg>
        </button>
    </div>

    <form method="POST" action="{{ route('events.winter.order') }}" data-order-form
          data-order-packages="{{ json_encode($orderTypes, JSON_UNESCAPED_UNICODE) }}"
          data-old-type="{{ old('box_type', 'all-four') }}"
          data-old-quantity="{{ old('quantity') }}"
          @if ($errors->any()) data-autoopen="1" @endif
          class="px-6 py-5">
        @csrf

        @if ($errors->any())
            <div class="mb-5 rounded-xl border border-rose-500/40 bg-rose-500/10 p-4 text-sm text-rose-200">
                <div class="font-semibold uppercase tracking-wider">Перевірте форму</div>
                <ul class="mt-2 list-disc space-y-1 pl-5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="grid gap-4 sm:grid-cols-2">
            <div>
                <label for="order-box-type" class="form-label">Тип коробок</label>
                <select id="order-box-type" name="box_type" class="form-input">
                    @foreach ($orderTypes as $slug => $type)
                        <option value="{{ $slug }}" @selected(old('box_type', 'all-four') === $slug)>{{ $type['label'] }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label for="order-quantity" class="form-label">Розмір набору</label>
                <select id="order-quantity" name="quantity" class="form-input" data-order-quantity-select>
                    @foreach ([11, 12, 25, 28, 75, 80, 160, 240] as $quantity)
                        <option value="{{ $quantity }}" @selected((string) old('quantity') === (string) $quantity)>{{ $quantity }} коробок</option>
                    @endforeach
                </select>
            </div>
        </div>

        <div class="mt-4 rounded-xl border border-line/70 bg-white/5 px-4 py-3 text-sm text-zinc-300" data-order-summary></div>

        <div class="mt-4 grid gap-4 sm:grid-cols-2">
            <div>
                <label for="order-nickname" class="form-label">Нікнейм у грі</label>
                <input id="order-nickname" name="nickname" type="text" value="{{ old('nickname') }}" placeholder="Наприклад, SteelWolf" class="form-input" autocomplete="nickname">
                @error('nickname')<p class="form-error">{{ $message }}</p>@enderror
            </div>
            <div>
                <label for="order-email" class="form-label">Email</label>
                <input id="order-email" name="email" type="email" value="{{ old('email') }}" placeholder="you@example.com" class="form-input" autocomplete="email">
                @error('email')<p class="form-error">{{ $message }}</p>@enderror
            </div>
        </div>

        <div class="mt-4 space-y-3">
            <label class="flex items-start gap-3 text-sm leading-6 text-zinc-300">
                <input type="checkbox" name="gift" value="1" @checked(old('gift')) class="mt-1 h-4 w-4 rounded border-line bg-black/40 accent-orange-500">
                <span>Це подарунок іншому гравцю</span>
            </label>
            <label class="flex items-start gap-3 text-sm leading-6 text-zinc-300">
                <input type="checkbox" name="terms" value="1" @checked(old('terms')) class="mt-1 h-4 w-4 rounded border-line bg-black/40 accent-orange-500">
                <span>Розумію, що це демонстраційне замовлення без оплати та нарахування коробок.</span>
            </label>
            @error('terms')<p class="form-error">{{ $message }}</p>@enderror
        </div>

        <div class="mt-6 flex flex-col gap-3 border-t border-line/70 pt-5 sm:flex-row sm:items-center sm:justify-between">
            <a href="#" target="_blank" rel="noopener" data-order-shop-link class="text-sm font-semibold text-cyan-300 underline decoration-cyan-400/40 underline-offset-4 hover:text-cyan-200">Офіційний магазин Wargaming →</a>
            <div class="flex flex-wrap gap-3">
                <button type="button" data-order-close class="btn-secondary px-4 py-2 text-xs">Скасувати</button>
                <button type="submit" class="btn-primary px-4 py-2 text-xs">Підтвердити демо-замовлення</button>
            </div>
        </div>
    </form>
</dialog>
@endsection
