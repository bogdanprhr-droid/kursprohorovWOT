@extends('layouts.app')

@section('title', 'Вхід')
@section('meta_description', 'Вхід до акаунта WOT Fan Hub.')

@section('content')
<section class="container-page py-14 lg:py-20">
    <div class="panel mx-auto grid max-w-5xl overflow-hidden lg:grid-cols-2">
        <div data-force-dark class="relative hidden min-h-96 lg:block">
            <img src="{{ asset('images/hero/wot-hero.jpg') }}" alt="Ангар World of Tanks" class="absolute inset-0 h-full w-full object-cover">
            <div class="absolute inset-0 bg-gradient-to-t from-panel via-black/50 to-transparent"></div>
            <div class="absolute inset-0 bg-[radial-gradient(circle_at_20%_20%,rgba(255,122,0,.35),transparent_45%)]"></div>
            <div class="absolute bottom-8 left-8 right-8">
                <span class="tag">Ангар відкрито</span>
                <h2 class="mt-3 font-display text-4xl uppercase leading-none text-white">З поверненням, командире</h2>
                <p class="mt-3 text-sm leading-6 text-zinc-300">Увійдіть, щоб керувати контентом сайту або продовжити подорож деревами досліджень.</p>
            </div>
        </div>

        <div class="p-8 sm:p-10">
            <p class="section-kicker">Авторизація</p>
            <h1 class="mt-2 font-display text-4xl uppercase text-white">Вхід до ангару</h1>
            <p class="mt-3 text-sm text-zinc-400">Введіть дані акаунта. Адміністратори після входу потрапляють до панелі керування.</p>

            @if ($errors->any())
                <div class="mt-6 rounded-lg border border-rose-500/40 bg-rose-500/10 px-4 py-3 text-sm text-rose-200">
                    {{ $errors->first() }}
                </div>
            @endif

            <form method="POST" action="{{ route('login') }}" class="mt-6 space-y-5">
                @csrf

                <div>
                    <label for="email" class="form-label">Email</label>
                    <input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus autocomplete="username" placeholder="commander@wotfanhub.test" class="form-input @error('email') border-rose-500/60 @enderror">
                    @error('email')
                        <p class="form-error">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="password" class="form-label">Пароль</label>
                    <input id="password" name="password" type="password" required autocomplete="current-password" placeholder="••••••••" class="form-input @error('password') border-rose-500/60 @enderror">
                    @error('password')
                        <p class="form-error">{{ $message }}</p>
                    @enderror
                </div>

                <label class="flex items-center gap-3 text-sm text-zinc-400">
                    <input type="checkbox" name="remember" value="1" class="h-4 w-4 rounded border-line bg-black/40 accent-orange-500">
                    Запам'ятати мене
                </label>

                <button type="submit" class="btn-primary w-full">Увійти</button>
            </form>

            <p class="mt-6 text-sm text-zinc-400">
                Ще немає акаунта?
                <a href="{{ route('register') }}" class="font-semibold text-orange-300 hover:text-orange-200">Зареєструватися</a>
            </p>

            <div class="mt-6 rounded-lg border border-line/70 bg-black/25 p-4 text-xs leading-5 text-zinc-400">
                <div class="font-semibold uppercase tracking-wider text-zinc-300">Демо-акаунти після сідингу</div>
                <p class="mt-2">Адмін: <span class="text-orange-200">admin@wotfanhub.test</span> / password</p>
                <p>Гравець: <span class="text-zinc-200">player@wotfanhub.test</span> / password</p>
            </div>
        </div>
    </div>
</section>
@endsection
