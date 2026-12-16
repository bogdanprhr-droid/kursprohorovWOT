@extends('layouts.app')

@section('title', 'Головна')
@section('meta_description', 'Масштабний фан-сайт World of Tanks: техніка, карти, режими бою, клани, дерево дослідження та новорічний івент.')

@section('content')
<section data-force-dark class="relative overflow-hidden border-b border-line/60">
    <div class="absolute inset-0 bg-cover bg-center" style="background-image:url('{{ asset('images/hero/wot-hero.jpg') }}');"></div>
    <div class="absolute inset-0 bg-gradient-to-r from-armor via-armor/85 to-armor/40"></div>
    <div class="absolute inset-0 bg-[radial-gradient(circle_at_20%_20%,rgba(255,122,0,.35),transparent_28%),radial-gradient(circle_at_80%_30%,rgba(255,180,0,.14),transparent_25%),linear-gradient(120deg,rgba(10,12,15,.55),rgba(10,12,15,.9))]"></div>
    <div class="container-page relative py-20 lg:py-28">
        <div class="grid items-center gap-12 lg:grid-cols-2">
            <div>
                <p class="section-kicker">Світ броні. Тактика. Перемога.</p>
                <h1 class="mt-4 font-display text-5xl uppercase leading-[0.95] text-white sm:text-6xl xl:text-7xl">
                    World of Tanks
                    <span class="block bg-gradient-to-r from-orange-400 via-amber-300 to-orange-500 bg-clip-text text-transparent">Fan Command Center</span>
                </h1>
                <p class="mt-6 max-w-2xl text-lg leading-8 text-zinc-300">Усе про гру в одному місці: нації, танки, карти, режими бою, клани, дерево дослідження, взводи та сезонні івенти. Темний ангарний стиль, помаранчеві акценти й зимовий спецрозділ.</p>
                <div class="mt-8 flex flex-wrap gap-4">
                    <a href="{{ route('tanks') }}" class="btn-primary">Переглянути техніку</a>
                    <a href="{{ route('events.winter') }}" class="btn-secondary border-cyan-400/50 bg-cyan-400/10 text-cyan-100 hover:bg-cyan-400/20">Новорічний наступ 2027</a>
                </div>
                <div class="mt-10 grid grid-cols-2 gap-4 sm:grid-cols-4">
                    @foreach($stats as $stat)
                        <div class="panel-soft p-4">
                            <div class="font-display text-3xl text-orange-300"><span data-count="{{ $stat['value'] }}">0</span>{{ $stat['suffix'] }}</div>
                            <div class="mt-1 text-sm font-semibold text-white">{{ $stat['label'] }}</div>
                            <div class="text-xs text-zinc-400">{{ $stat['note'] }}</div>
                        </div>
                    @endforeach
                </div>
            </div>
            <div class="panel relative overflow-hidden p-6">
                <div class="absolute -right-16 -top-16 h-40 w-40 rounded-full bg-orange-500/20 blur-3xl"></div>
                <div class="flex items-center justify-between">
                    <div>
                        <p class="section-kicker">Швидкий доступ</p>
                        <h2 class="mt-2 font-display text-3xl uppercase text-white">Бойовий брифінг</h2>
                    </div>
                    <span class="tag">Live Intel</span>
                </div>
                <div class="mt-6 grid gap-4 sm:grid-cols-2">
                    @foreach([
                        ['title' => 'Карти', 'desc' => 'Тактичні напрямки, біоми, розміри.', 'route' => 'maps'],
                        ['title' => 'Режими', 'desc' => 'Постійні, тимчасові, командні.', 'route' => 'modes'],
                        ['title' => 'Клани', 'desc' => 'Рейтинги, фокус, взводи.', 'route' => 'clans'],
                        ['title' => 'Дослідження', 'desc' => 'Дерева націй та гілки техніки.', 'route' => 'tech-tree'],
                    ] as $card)
                        <a href="{{ route($card['route']) }}" class="panel-soft group p-4 transition hover:border-orange-500/50 hover:bg-white/5">
                            <div class="font-display text-xl uppercase text-white group-hover:text-orange-300">{{ $card['title'] }}</div>
                            <p class="mt-2 text-sm text-zinc-400">{{ $card['desc'] }}</p>
                        </a>
                    @endforeach
                </div>
                <div class="mt-6 rounded-xl border border-cyan-400/30 bg-cyan-400/10 p-4">
                    <div class="flex items-center justify-between gap-4">
                        <div>
                            <div class="text-sm font-semibold text-cyan-100">{{ $winterEvent['title'] }}</div>
                            <div class="text-sm text-cyan-200/80">Великі коробки, 28 карток випробувань, Стів Бушемі та техніка X рівня.</div>
                        </div>
                        <a href="{{ route('events.winter') }}" class="text-sm font-semibold text-cyan-100 underline decoration-cyan-300/50 underline-offset-4">Відкрити</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="container-page py-16 lg:py-20">
    <div class="flex flex-col gap-6 lg:flex-row lg:items-end lg:justify-between">
        <div>
            <p class="section-kicker">Ангар</p>
            <h2 class="section-title">Популярна техніка</h2>
            <p class="section-text">Важкі, середні, легкі танки, ПТ-САУ та артилерія. Кожен клас має свою роль у команді та на карті.</p>
        </div>
        <a href="{{ route('tanks') }}" class="btn-secondary">Усі машини</a>
    </div>
    <div class="mt-10 grid gap-6 md:grid-cols-2 xl:grid-cols-4">
        @foreach($featuredTanks as $tank)
            <article class="panel group overflow-hidden">
                <div class="relative h-48 overflow-hidden bg-[radial-gradient(circle_at_50%_25%,rgba(255,140,0,.16),transparent_62%)]">
                    <img src="{{ asset($tank['image']) }}" alt="{{ $tank['name'] }}" loading="lazy" class="relative h-full w-full object-contain object-bottom p-4 drop-shadow-[0_16px_22px_rgba(0,0,0,.6)] transition duration-500 group-hover:scale-105">
                    <div class="pointer-events-none absolute inset-0 bg-gradient-to-t from-panel via-transparent to-transparent"></div>
                    <div class="absolute left-4 top-4 flex gap-2">
                        <span class="tag">{{ $tank['nation'] }}</span>
                        <span class="tag border-zinc-500/40 bg-black/30 text-zinc-200">T{{ $tank['tier'] }}</span>
                    </div>
                </div>
                <div class="p-5">
                    <div class="text-xs uppercase tracking-wider text-orange-300">{{ $tank['class'] }}</div>
                    <h3 class="mt-1 font-display text-2xl uppercase text-white">{{ $tank['name'] }}</h3>
                    <p class="mt-3 text-sm leading-6 text-zinc-400">{{ $tank['description'] }}</p>
                    <div class="mt-4 flex flex-wrap gap-2">
                        @foreach($tank['strengths'] as $s)
                            <span class="rounded-md bg-white/5 px-2 py-1 text-xs text-zinc-300">{{ $s }}</span>
                        @endforeach
                    </div>
                </div>
            </article>
        @endforeach
    </div>
</section>

<section class="border-t border-line/60 bg-black/20 py-16 lg:py-20">
    <div class="container-page">
        <div class="flex flex-col gap-6 lg:flex-row lg:items-end lg:justify-between">
            <div>
                <p class="section-kicker">Центр новин</p>
                <h2 class="section-title">Останні новини</h2>
                <p class="section-text">Оновлення, святкові івенти та релізи техніки — найсвіжіше з офіційного новинного центру World of Tanks.</p>
            </div>
            <a href="{{ route('news') }}" class="btn-secondary">Усі новини</a>
        </div>
        <div class="mt-10 grid gap-6 md:grid-cols-3">
            @foreach($latestNews as $item)
                <a href="{{ $item['url'] }}" target="_blank" rel="noopener" class="panel group overflow-hidden">
                    <div class="relative h-44 overflow-hidden">
                        <img src="{{ asset($item['image']) }}" alt="{{ $item['title'] }}" loading="lazy" class="h-full w-full object-cover transition duration-700 group-hover:scale-105">
                        <div class="pointer-events-none absolute inset-0 bg-gradient-to-t from-panel via-transparent to-transparent"></div>
                        <span class="absolute left-4 top-4 tag">{{ $item['date_label'] }}</span>
                    </div>
                    <div class="p-5">
                        <h3 class="font-display text-xl uppercase leading-tight text-white transition group-hover:text-orange-300">{{ $item['title'] }}</h3>
                        <p class="mt-2 text-sm leading-6 text-zinc-400">{{ $item['excerpt'] }}</p>
                    </div>
                </a>
            @endforeach
        </div>
    </div>
</section>

<section class="border-y border-line/60 bg-black/20 py-16 lg:py-20">
    <div class="container-page grid gap-10 lg:grid-cols-2">
        <div>
            <p class="section-kicker">Режими бою</p>
            <h2 class="section-title">Постійні та тимчасові</h2>
            <p class="section-text">Від класичних 15v15 до масштабних сезонних режимів. Обирай формат під свій стиль: розвідка, прорив, підтримка чи командна координація.</p>
            <div class="mt-8 space-y-4">
                @foreach($modes['permanent'] as $mode)
                    <div class="panel-soft p-5">
                        <div class="flex items-center justify-between gap-4">
                            <h3 class="font-display text-xl uppercase text-white">{{ $mode['name'] }}</h3>
                            <span class="tag">{{ $mode['format'] }}</span>
                        </div>
                        <p class="mt-2 text-sm text-zinc-400">{{ $mode['desc'] }}</p>
                    </div>
                @endforeach
            </div>
        </div>
        <div class="panel p-6">
            <p class="section-kicker">Сезонні активності</p>
            <h3 class="mt-2 font-display text-3xl uppercase text-white">Івенти та прогресія</h3>
            <div class="mt-6 space-y-4">
                @foreach($events as $event)
                    <a href="{{ $event['slug'] === 'winter' ? route('events.winter') : route('events') }}" class="block rounded-xl border border-line/70 p-4 transition hover:border-orange-500/40 hover:bg-white/5">
                        <div class="flex flex-wrap items-center gap-2">
                            <span class="tag {{ $event['type'] === 'winter' ? 'border-cyan-400/40 bg-cyan-400/10 text-cyan-100' : '' }}">{{ $event['status'] }}</span>
                            <span class="text-xs text-zinc-400">{{ $event['period'] }}</span>
                        </div>
                        <div class="mt-2 font-display text-xl uppercase text-white">{{ $event['name'] }}</div>
                        <p class="mt-1 text-sm text-zinc-400">{{ $event['desc'] }}</p>
                    </a>
                @endforeach
            </div>
        </div>
    </div>
</section>

<section class="container-page py-16 lg:py-20">
    <div class="panel overflow-hidden">
        <div class="grid lg:grid-cols-2">
            <div data-force-dark class="relative min-h-80">
                <img src="{{ asset('images/maps/tundra.webp') }}" alt="Зимова карта Тундра" class="absolute inset-0 h-full w-full object-cover">
                <div class="absolute inset-0 bg-gradient-to-r from-[#050d15]/85 via-[#082030]/45 to-[#04101a]/75"></div>
                <div class="snowfall absolute inset-0"></div>
                <div class="absolute bottom-6 left-6 right-6">
                    <span class="tag border-cyan-400/40 bg-cyan-400/10 text-cyan-100">Holiday Ops 2027</span>
                    <h2 class="mt-3 font-display text-4xl uppercase text-white">{{ $winterEvent['title'] }}</h2>
                </div>
            </div>
            <div class="p-8 lg:p-10">
                <p class="section-kicker text-cyan-300">Тимчасова вкладка</p>
                <p class="mt-4 text-lg text-zinc-200">{{ $winterEvent['tagline'] }}</p>
                <p class="mt-2 text-sm text-cyan-200/80">Період: {{ $winterEvent['dates'] }}</p>
                <div class="mt-6 grid gap-3 sm:grid-cols-2 xl:grid-cols-4">
                    @foreach($winterEvent['boxes'] as $box)
                        <a href="{{ route('events.winter') }}#{{ $box['slug'] }}" class="group rounded-xl border border-cyan-400/20 bg-cyan-400/5 p-3 transition hover:border-cyan-300/50 hover:bg-cyan-400/10">
                            <div class="flex h-20 items-center justify-center">
                                <img src="{{ asset($box['image']) }}" alt="{{ $box['name'] }}" loading="lazy" class="h-full w-full object-contain drop-shadow-[0_10px_16px_rgba(0,0,0,.4)] transition group-hover:scale-105">
                            </div>
                            <div class="mt-2 text-sm font-semibold text-white">{{ $box['name'] }}</div>
                            <div class="mt-1 text-xs text-cyan-200">від {{ $box['bundles'][0]['quantity'] }} коробок</div>
                        </a>
                    @endforeach
                </div>
                <div class="mt-8 flex flex-wrap gap-4">
                    <a href="{{ route('events.winter') }}" class="btn-primary from-cyan-600 to-sky-400 text-slate-950 hover:from-cyan-500 hover:to-sky-300">Деталі івенту</a>
                    <a href="{{ route('events') }}" class="btn-secondary">Усі івенти</a>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection