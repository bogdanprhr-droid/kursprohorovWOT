@extends('layouts.app')

@section('title', 'Дерево дослідження')
@section('meta_description', 'Дерево дослідження World of Tanks: 11 рівнів, гілки від I до XI рівня, розвилки розвитку та нові машини XI рівня.')

@php
    $romans = ['I', 'II', 'III', 'IV', 'V', 'VI', 'VII', 'VIII', 'IX', 'X', 'XI'];
    $classIcons = collect($classes)->keyBy('id');
    $xiByName = collect($tierEleven)->keyBy('name');
@endphp

@section('content')
<section class="border-b border-line/60 bg-black/20">
    <div class="container-page py-16 lg:py-20">
        <p class="section-kicker">Прогресія</p>
        <h1 class="section-title">Дерево дослідження</h1>
        <p class="section-text">Кожна нація має власне дерево розвитку. Гілки починаються з техніки I рівня і розгалужуються до вищих рівнів — так само, як у грі: один танк може відкривати кілька напрямків. Новий рівень XI є логічним продовженням топових гілок.</p>
        <div class="mt-6 flex flex-wrap gap-3">
            <span class="tag">{{ count($trees) }} націй</span>
            <span class="tag">{{ collect($trees)->sum(fn ($tree) => count($tree['nodes'])) }} машин у деревах</span>
            <span class="tag border-amber-400/40 bg-amber-400/10 text-amber-200">{{ count($tierEleven) }} машин XI</span>
        </div>
    </div>
</section>

<section class="container-page py-14 grid gap-8 xl:grid-cols-[1.4fr_.6fr]">
    <div class="panel p-6 lg:p-8">
        <div class="flex flex-wrap items-center justify-between gap-4">
            <div>
                <p class="section-kicker">Нації</p>
                <h2 class="mt-2 font-display text-3xl uppercase text-white">Дерево нації</h2>
            </div>
            <span class="tag">I → XI</span>
        </div>

        <div class="mt-6" data-tabs>
            <div class="flex gap-2 overflow-x-auto pb-2" role="tablist" aria-label="Нації">
                @foreach($trees as $tree)
                    <button type="button" data-tab-button="{{ $tree['id'] }}" class="shrink-0 rounded-lg border px-3 py-2 text-sm font-medium transition {{ $loop->first ? 'border-orange-500/50 bg-orange-500/20 text-orange-200' : 'border-line/70 text-zinc-300 hover:border-orange-500/40 hover:text-white' }}">{{ $tree['name'] }}</button>
                @endforeach
            </div>

            <div class="mt-6">
                @foreach($trees as $tree)
                    @php
                        $colW = 128;
                        $rowH = 74;
                        $padX = 8;
                        $padY = 10;
                        $nodeW = $colW - $padX * 2;
                        $nodeH = $rowH - $padY * 2;
                        $rows = max(1, (int) ($tree['rows'] ?? 1));
                        $width = $colW * 11;
                        $height = $rowH * $rows;
                        $nodesById = collect($tree['nodes'])->keyBy('id');
                        $childrenCount = [];
                        foreach (($tree['edges'] ?? []) as $edge) {
                            $childrenCount[$edge['from']] = ($childrenCount[$edge['from']] ?? 0) + 1;
                        }
                    @endphp
                    <div data-tab-panel="{{ $tree['id'] }}" class="{{ $loop->first ? '' : 'hidden' }}">
                        <div class="flex flex-wrap items-center justify-between gap-3">
                            <h3 class="font-display text-2xl uppercase text-white">{{ $tree['name'] }}</h3>
                            <span class="text-xs uppercase tracking-wider text-zinc-500">{{ count($tree['nodes']) }} машин · гілки від I рівня</span>
                        </div>

                        <div class="mt-5 flex flex-wrap gap-2 text-[10px] uppercase tracking-wider text-zinc-400">
                            @foreach($classes as $class)
                                <span class="inline-flex items-center gap-1 rounded-full border border-line/70 bg-black/20 px-2.5 py-1">
                                    <span class="text-orange-300">{{ $class['icon'] }}</span>{{ $class['name'] }}
                                </span>
                            @endforeach
                        </div>

                        <div class="mt-6 overflow-x-auto pb-3">
                            <div class="min-w-[1408px]">
                                <div class="grid grid-cols-11 gap-0 mb-2" style="width: {{ $width }}px;">
                                    @foreach($romans as $index => $roman)
                                        <div class="tree-tier-head {{ $index + 1 === 11 ? 'tree-tier-head-xi' : '' }}" style="margin: 0 4px;">{{ $roman }}</div>
                                    @endforeach
                                </div>

                                <div class="relative rounded-xl border border-line/50 bg-black/10" style="width: {{ $width }}px; height: {{ $height }}px;">
                                    <svg class="pointer-events-none absolute inset-0" width="{{ $width }}" height="{{ $height }}" viewBox="0 0 {{ $width }} {{ $height }}" aria-hidden="true">
                                        <defs>
                                            <linearGradient id="edge-{{ $tree['id'] }}" x1="0%" y1="0%" x2="100%" y2="0%">
                                                <stop offset="0%" stop-color="#6b7280" stop-opacity="0.9" />
                                                <stop offset="100%" stop-color="#ff9f1a" stop-opacity="0.9" />
                                            </linearGradient>
                                        </defs>
                                        @foreach(($tree['edges'] ?? []) as $edge)
                                            @php
                                                $from = $nodesById->get($edge['from']);
                                                $to = $nodesById->get($edge['to']);
                                            @endphp
                                            @continue(! $from || ! $to)
                                            @php
                                                $x1 = ((int) $from['tier'] - 1) * $colW + $colW - $padX;
                                                $y1 = ((int) $from['row'] - 1) * $rowH + ($rowH / 2);
                                                $x2 = ((int) $to['tier'] - 1) * $colW + $padX;
                                                $y2 = ((int) $to['row'] - 1) * $rowH + ($rowH / 2);
                                                $midX = $x1 + (($x2 - $x1) / 2);
                                                $isFork = ($childrenCount[$edge['from']] ?? 0) > 1;
                                            @endphp
                                            @if($y1 === $y2)
                                                <line x1="{{ $x1 }}" y1="{{ $y1 }}" x2="{{ $x2 }}" y2="{{ $y2 }}" stroke="url(#edge-{{ $tree['id'] }})" stroke-width="2" stroke-linecap="round" />
                                            @else
                                                <path d="M {{ $x1 }} {{ $y1 }} H {{ $midX }} V {{ $y2 }} H {{ $x2 }}" fill="none" stroke="url(#edge-{{ $tree['id'] }})" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                                            @endif
                                            <circle cx="{{ $x2 - 2 }}" cy="{{ $y2 }}" r="2" fill="#ff9f1a" fill-opacity="0.9" />
                                            @if($isFork)
                                                <circle cx="{{ $x1 + 2 }}" cy="{{ $y1 }}" r="2.5" fill="#fbbf24" fill-opacity="0.9" />
                                            @endif
                                        @endforeach
                                    </svg>

                                    @foreach($tree['nodes'] as $node)
                                        @php
                                            $left = ((int) $node['tier'] - 1) * $colW + $padX;
                                            $top = ((int) $node['row'] - 1) * $rowH + $padY;
                                            $xi = $node['tier'] === 11 ? $xiByName->get($node['name']) : null;
                                            $title = $node['name'].' · рівень '.($romans[$node['tier'] - 1] ?? $node['tier']);
                                            if (! empty($node['note'])) { $title .= ' · '.$node['note']; }
                                            if ($xi) { $title .= ' · від '.$xi['predecessor']; }
                                        @endphp
                                        <div class="absolute" style="left: {{ $left }}px; top: {{ $top }}px; width: {{ $nodeW }}px; height: {{ $nodeH }}px;">
                                            <div class="tree-node h-full w-full {{ $node['tier'] === 11 ? 'tree-node-xi' : '' }}" title="{{ $title }}">
                                                <span class="line-clamp-2">{{ $node['name'] }}</span>
                                                @if($node['tier'] === 11)
                                                    <span class="tree-xi-badge">XI</span>
                                                @endif
                                            </div>
                                        </div>
                                    @endforeach
                                </div>

                                <p class="mt-3 text-xs text-zinc-500">Підказка: вузол із розвилкою веде до кількох машин наступного рівня. Прокрути дерево горизонтально, щоб побачити повну гілку до X–XI рівня.</p>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    <div class="space-y-6">
        <div class="panel p-6">
            <h2 class="font-display text-2xl uppercase text-white">Як досліджувати</h2>
            <ol class="mt-4 space-y-3 text-sm text-zinc-300">
                <li class="flex gap-3"><span class="font-bold text-orange-400">1.</span>Грай бої, заробляй бойовий досвід на техніці.</li>
                <li class="flex gap-3"><span class="font-bold text-orange-400">2.</span>Досліджуй модулі: гармату, башту, ходову, двигун.</li>
                <li class="flex gap-3"><span class="font-bold text-orange-400">3.</span>Відкрий наступну машину в гілці та купи її за кредити.</li>
                <li class="flex gap-3"><span class="font-bold text-orange-400">4.</span>Підготуй елітний статус, щоб ефективно накопичувати досвід.</li>
                <li class="flex gap-3"><span class="font-bold text-amber-400">5.</span>На рівні X відкривай техніку XI: 325 000 досвіду та 7 400 000 кредитів.</li>
            </ol>
        </div>

        <div class="panel p-6">
            <h3 class="font-display text-2xl uppercase text-white">Рівень XI</h3>
            <p class="mt-2 text-sm leading-6 text-zinc-400">Машини XI рівня — новий щабель прогресії. Вони не замінюють техніку X, а продовжують гілки розвитку. Кожна машина відкривається з конкретного танка X рівня.</p>
            <div class="mt-4 space-y-2 text-sm">
                <div class="flex items-center justify-between gap-3 rounded-lg border border-line/70 bg-black/20 px-3 py-2">
                    <span class="text-zinc-400">Досвід</span>
                    <span class="font-semibold text-amber-200">325 000</span>
                </div>
                <div class="flex items-center justify-between gap-3 rounded-lg border border-line/70 bg-black/20 px-3 py-2">
                    <span class="text-zinc-400">Кредити</span>
                    <span class="font-semibold text-amber-200">7 400 000</span>
                </div>
                <div class="flex items-center justify-between gap-3 rounded-lg border border-line/70 bg-black/20 px-3 py-2">
                    <span class="text-zinc-400">Машин у базі</span>
                    <span class="font-semibold text-amber-200">28</span>
                </div>
            </div>
        </div>

        <div class="panel p-6">
            <h3 class="font-display text-2xl uppercase text-white">Класи техніки</h3>
            <div class="mt-4 space-y-3">
                @foreach($classes as $class)
                    <div class="rounded-lg border border-line/70 bg-black/20 p-3">
                        <div class="flex items-center justify-between gap-3">
                            <span class="font-display text-lg uppercase text-white"><span class="mr-2 text-orange-300">{{ $class['icon'] }}</span>{{ $class['name'] }}</span>
                        </div>
                        <p class="mt-1 text-xs leading-5 text-zinc-400">{{ $class['role'] }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</section>

<section class="border-t border-line/60 bg-black/20 py-14" data-filter-root>
    <div class="container-page">
        <div class="flex flex-col gap-6 lg:flex-row lg:items-end lg:justify-between">
            <div>
                <p class="section-kicker">Новий рубіж</p>
                <h2 class="section-title">Машини XI рівня</h2>
                <p class="section-text">28 машин в одинадцяти націях. Обери націю, щоб побачити попередника та ключову механіку кожного зразка.</p>
            </div>
            <div class="panel-soft px-5 py-4">
                <div class="text-xs uppercase tracking-wider text-zinc-500">Показано</div>
                <div class="font-display text-3xl text-amber-200"><span data-filter-count>{{ count($tierEleven) }}</span> машин</div>
            </div>
        </div>

        <div class="mt-8 flex flex-wrap gap-2">
            <button type="button" data-filter-key="nation" data-filter-value="all" class="filter-btn filter-btn-active">Усі нації</button>
            @foreach($trees as $tree)
                <button type="button" data-filter-key="nation" data-filter-value="{{ $tree['id'] }}" class="filter-btn">{{ $tree['name'] }}</button>
            @endforeach
        </div>

        <div class="mt-8 grid gap-4 md:grid-cols-2 xl:grid-cols-3">
            @foreach($tierEleven as $tank)
                <article data-filter-item data-nation="{{ $tank['nation_id'] }}" class="panel group overflow-hidden">
                    <div class="grid grid-cols-[130px_1fr] items-center gap-3 p-4">
                        <div class="relative h-24 overflow-hidden rounded-lg bg-[radial-gradient(circle_at_50%_30%,rgba(255,170,40,.2),transparent_65%)]">
                            <img src="{{ asset($tank['image']) }}" alt="{{ $tank['name'] }}" loading="lazy" class="h-full w-full object-contain object-bottom p-1 transition duration-500 group-hover:scale-105">
                        </div>
                        <div class="min-w-0">
                            <div class="flex flex-wrap items-center gap-2">
                                <span class="tag border-amber-400/40 bg-amber-400/10 text-amber-200">XI</span>
                                <span class="text-[10px] font-semibold uppercase tracking-wider text-zinc-500">{{ $tank['nation'] }}</span>
                            </div>
                            <h3 class="mt-1 truncate font-display text-xl uppercase text-white" title="{{ $tank['name'] }}">{{ $tank['name'] }}</h3>
                            <p class="text-xs text-zinc-400">{{ $tank['class'] }}</p>
                        </div>
                    </div>
                    <div class="border-t border-line/60 bg-black/20 px-4 py-3 text-xs">
                        <div class="flex items-center justify-between gap-3">
                            <span class="text-zinc-500">Попередник</span>
                            <span class="truncate font-semibold text-zinc-200" title="{{ $tank['predecessor'] }}">{{ $tank['predecessor'] }}</span>
                        </div>
                        <div class="mt-1 flex items-center justify-between gap-3">
                            <span class="text-zinc-500">Механіка</span>
                            <span class="truncate font-semibold text-orange-300" title="{{ $tank['mechanic'] }}">{{ $tank['mechanic'] }}</span>
                        </div>
                    </div>
                </article>
            @endforeach
        </div>

        <div data-filter-empty class="hidden panel mt-8 p-10 text-center">
            <h2 class="font-display text-3xl uppercase text-white">Нічого не знайдено</h2>
            <p class="mt-3 text-zinc-400">Спробуй іншу націю.</p>
        </div>
    </div>
</section>
@endsection
