@extends('layouts.app')

@section('title', 'Івенти')
@section('meta_description', 'Івенти World of Tanks: сезонні події, Battle Pass, новорічна операція та нагороди.')

@section('content')
<section class="border-b border-line/60 bg-black/20">
    <div class="container-page py-16 lg:py-20">
        <p class="section-kicker">Сезони та активності</p>
        <h1 class="section-title">Івенти World of Tanks</h1>
        <p class="section-text">Сезонні події, режими, бойові пропуски та святкові активності. Слідкуй за календарем, виконуй завдання й забирай нагороди.</p>
    </div>
</section>

<section class="container-page py-14">
    <div class="grid gap-6 lg:grid-cols-3">
        @foreach($events as $event)
            <article class="panel p-6 {{ $event['type'] === 'winter' ? 'border-cyan-400/30 bg-gradient-to-b from-cyan-500/10 to-panel' : '' }}">
                <div class="flex items-center justify-between gap-3">
                    <span class="tag {{ $event['type'] === 'winter' ? 'border-cyan-400/40 bg-cyan-400/10 text-cyan-100' : '' }}">{{ $event['status'] }}</span>
                    <span class="text-xs text-zinc-400">{{ $event['period'] }}</span>
                </div>
                <h2 class="mt-4 font-display text-3xl uppercase text-white">{{ $event['name'] }}</h2>
                <p class="mt-3 text-sm leading-6 text-zinc-400">{{ $event['desc'] }}</p>
                @if($event['slug'] === 'winter')
                    <a href="{{ route('events.winter') }}" class="btn-primary mt-6 from-cyan-600 to-sky-400 text-slate-950 hover:from-cyan-500 hover:to-sky-300">Відкрити Новорічний наступ</a>
                @else
                    <div class="mt-6 rounded-lg border border-line/70 bg-black/20 px-4 py-3 text-sm text-zinc-300">Деталі з'являються в сезон розкладу.</div>
                @endif
            </article>
        @endforeach
    </div>

    <div class="mt-14 panel overflow-hidden">
        <div class="grid lg:grid-cols-[.9fr_1.1fr]">
            <div data-force-dark class="relative min-h-72">
                <img src="{{ asset('images/maps/tundra.webp') }}" alt="Зимова карта Тундра" class="absolute inset-0 h-full w-full object-cover">
                <div class="absolute inset-0 bg-gradient-to-t from-[#08131d] via-[#08131d]/30 to-[#08131d]/45"></div>
                <div class="absolute inset-0 bg-[radial-gradient(circle_at_30%_20%,rgba(143,211,255,.25),transparent_45%)]"></div>
                <div class="snowfall absolute inset-0"></div>
                <div class="absolute bottom-5 left-6 right-6">
                    <span class="tag border-cyan-400/40 bg-cyan-400/10 text-cyan-100">Holiday Ops 2027</span>
                    <h3 class="mt-2 font-display text-3xl uppercase text-white">{{ $winterEvent['title'] }}</h3>
                </div>
            </div>
            <div class="p-8">
                <p class="section-kicker text-cyan-300">Фокус сезону</p>
                <h2 class="mt-2 font-display text-4xl uppercase text-white">{{ $winterEvent['title'] }}</h2>
                <p class="mt-4 text-zinc-300">{{ $winterEvent['tagline'] }}</p>
                <div class="mt-6 grid gap-3 sm:grid-cols-2 xl:grid-cols-4">
                    @foreach($winterEvent['boxes'] as $box)
                        <div class="rounded-xl border border-cyan-400/20 bg-cyan-400/5 p-3">
                            <div class="flex h-16 items-center justify-center">
                                <img src="{{ asset($box['image']) }}" alt="{{ $box['name'] }}" loading="lazy" class="h-full w-full object-contain">
                            </div>
                            <div class="mt-2 text-sm font-semibold text-white">{{ $box['name'] }}</div>
                            <div class="mt-1 text-xs text-zinc-400">{{ $box['resource'] }}</div>
                        </div>
                    @endforeach
                </div>
                <a href="{{ route('events.winter') }}" class="btn-secondary mt-8 border-cyan-400/40 bg-cyan-400/10 text-cyan-100 hover:bg-cyan-400/20">До Новорічного наступу</a>
            </div>
        </div>
    </div>
</section>
@endsection