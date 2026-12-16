@extends('layouts.app')

@section('content')
<section class="border-b border-line/60 bg-black/20">
    <div class="container-page py-8 lg:py-10">
        <div class="flex flex-wrap items-end justify-between gap-4">
            <div>
                <p class="section-kicker">Панель керування</p>
                <h1 class="mt-2 font-display text-3xl uppercase text-white sm:text-4xl">@yield('admin_title', 'Огляд')</h1>
                @hasSection('admin_subtitle')
                    <p class="mt-2 max-w-3xl text-sm text-zinc-400">@yield('admin_subtitle')</p>
                @endif
            </div>
            <a href="{{ route('home') }}" class="btn-secondary px-4 py-2 text-xs">На сайт</a>
        </div>
    </div>
</section>

<div class="container-page py-8 lg:py-10">
    @include('admin.partials.nav')

    @if ($errors->any())
        <div class="mt-6 rounded-xl border border-rose-500/40 bg-rose-500/10 p-4 text-sm text-rose-200">
            <div class="font-semibold uppercase tracking-wider">Перевірте форму</div>
            <ul class="mt-2 list-inside list-disc space-y-1">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @yield('admin_content')
</div>
@endsection
