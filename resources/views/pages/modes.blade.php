@extends('layouts.app')

@section('title', 'Режими бою')
@section('meta_description', 'Постійні та тимчасові режими бою World of Tanks: правила, формати, особливості.')

@section('content')
<section class="border-b border-line/60 bg-black/20">
    <div class="container-page py-16 lg:py-20">
        <p class="section-kicker">Бойові формати</p>
        <h1 class="section-title">Режими бою</h1>
        <p class="section-text">World of Tanks пропонує класичні командні бої, змагальні сезони та тимчасові режими з унікальними правилами. Обирай формат під настрій і цілі.</p>
    </div>
</section>

<section class="container-page py-14 space-y-14">
    <div>
        <div class="flex items-center gap-3">
            <span class="tag">Постійні</span>
            <h2 class="font-display text-3xl uppercase text-white">Основні режими</h2>
        </div>
        <div class="mt-6 grid gap-6 lg:grid-cols-3">
            @foreach($modes['permanent'] as $mode)
                <article class="panel p-6">
                    <div class="flex items-start justify-between gap-4">
                        <h3 class="font-display text-2xl uppercase text-white">{{ $mode['name'] }}</h3>
                        <span class="tag">{{ $mode['format'] }}</span>
                    </div>
                    <p class="mt-3 text-sm leading-6 text-zinc-400">{{ $mode['desc'] }}</p>
                    <ul class="mt-5 space-y-2 text-sm text-zinc-300">
                        @foreach($mode['features'] as $feature)
                            <li class="flex items-center gap-2"><span class="h-1.5 w-1.5 rounded-full bg-orange-400"></span>{{ $feature }}</li>
                        @endforeach
                    </ul>
                </article>
            @endforeach
        </div>
    </div>

    <div>
        <div class="flex items-center gap-3">
            <span class="tag border-cyan-400/40 bg-cyan-400/10 text-cyan-100">Тимчасові</span>
            <h2 class="font-display text-3xl uppercase text-white">Обмежені події</h2>
        </div>
        <div class="mt-6 grid gap-6 lg:grid-cols-3">
            @foreach($modes['temporary'] as $mode)
                <article class="panel p-6 border-cyan-400/10">
                    <div class="flex items-start justify-between gap-4">
                        <h3 class="font-display text-2xl uppercase text-white">{{ $mode['name'] }}</h3>
                        <span class="tag border-cyan-400/40 bg-cyan-400/10 text-cyan-100">{{ $mode['format'] }}</span>
                    </div>
                    <p class="mt-3 text-sm leading-6 text-zinc-400">{{ $mode['desc'] }}</p>
                    <ul class="mt-5 space-y-2 text-sm text-zinc-300">
                        @foreach($mode['features'] as $feature)
                            <li class="flex items-center gap-2"><span class="h-1.5 w-1.5 rounded-full bg-cyan-300"></span>{{ $feature }}</li>
                        @endforeach
                    </ul>
                </article>
            @endforeach
        </div>
    </div>
</section>
@endsection