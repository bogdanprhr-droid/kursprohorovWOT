@extends('layouts.app')

@section('title', 'Реєстрація')
@section('meta_description', 'Створення акаунта гравця або адміністратора WOT Fan Hub.')

@section('content')
<section class="container-page py-14 lg:py-20">
    <div class="panel mx-auto grid max-w-5xl overflow-hidden lg:grid-cols-2">
        <div data-force-dark class="relative hidden min-h-96 lg:block">
            <img src="{{ asset('images/hero/wot-hero.jpg') }}" alt="Ангар World of Tanks" class="absolute inset-0 h-full w-full object-cover">
            <div class="absolute inset-0 bg-gradient-to-t from-panel via-black/50 to-transparent"></div>
            <div class="absolute inset-0 bg-[radial-gradient(circle_at_80%_20%,rgba(255,159,26,.3),transparent_45%)]"></div>
            <div class="absolute bottom-8 left-8 right-8">
                <span class="tag">Новий екіпаж</span>
                <h2 class="mt-3 font-display text-4xl uppercase leading-none text-white">Займи місце у строю</h2>
                <p class="mt-3 text-sm leading-6 text-zinc-300">Створіть акаунт гравця для участі в житті сайту або акаунт адміністратора з кодом доступу, щоб керувати каталогом.</p>
            </div>
        </div>

        <div class="p-8 sm:p-10">
            <p class="section-kicker">Новий акаунт</p>
            <h1 class="mt-2 font-display text-4xl uppercase text-white">Реєстрація</h1>
            <p class="mt-3 text-sm text-zinc-400">Оберіть тип акаунта. Адміністратор отримує доступ до панелі керування контентом.</p>

            @if ($errors->any())
                <div class="mt-6 rounded-lg border border-rose-500/40 bg-rose-500/10 px-4 py-3 text-sm text-rose-200">
                    {{ $errors->first() }}
                </div>
            @endif

            <form method="POST" action="{{ route('register') }}" class="mt-6 space-y-5">
                @csrf

                <div class="grid gap-4 sm:grid-cols-2">
                    <div>
                        <label for="name" class="form-label">Нікнейм</label>
                        <input id="name" name="name" type="text" value="{{ old('name') }}" required autofocus autocomplete="nickname" placeholder="Commander" class="form-input @error('name') border-rose-500/60 @enderror">
                        @error('name')
                            <p class="form-error">{{ $message }}</p>
                        @enderror
                    </div>
                    <div>
                        <label for="email" class="form-label">Email</label>
                        <input id="email" name="email" type="email" value="{{ old('email') }}" required autocomplete="username" placeholder="commander@wotfanhub.test" class="form-input @error('email') border-rose-500/60 @enderror">
                        @error('email')
                            <p class="form-error">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div class="grid gap-4 sm:grid-cols-2">
                    <div>
                        <label for="password" class="form-label">Пароль</label>
                        <input id="password" name="password" type="password" required autocomplete="new-password" placeholder="Мінімум 8 символів" class="form-input @error('password') border-rose-500/60 @enderror">
                        @error('password')
                            <p class="form-error">{{ $message }}</p>
                        @enderror
                    </div>
                    <div>
                        <label for="password_confirmation" class="form-label">Повторіть пароль</label>
                        <input id="password_confirmation" name="password_confirmation" type="password" required autocomplete="new-password" placeholder="••••••••" class="form-input">
                    </div>
                </div>

                <fieldset>
                    <legend class="form-label">Тип акаунта</legend>
                    <div class="grid gap-3 sm:grid-cols-2">
                        <label class="cursor-pointer rounded-xl border border-line/80 bg-black/25 p-4 transition has-[:checked]:border-orange-500/60 has-[:checked]:bg-orange-500/10">
                            <div class="flex items-start gap-3">
                                <input type="radio" name="account_type" value="player" data-account-type class="mt-1 h-4 w-4 accent-orange-500" @checked(old('account_type', 'player') === 'player')>
                                <span>
                                    <span class="block text-sm font-semibold text-white">Гравець</span>
                                    <span class="mt-1 block text-xs leading-5 text-zinc-400">Доступ до сайту, огляду техніки та івентів.</span>
                                </span>
                            </div>
                        </label>
                        <label class="cursor-pointer rounded-xl border border-line/80 bg-black/25 p-4 transition has-[:checked]:border-orange-500/60 has-[:checked]:bg-orange-500/10">
                            <div class="flex items-start gap-3">
                                <input type="radio" name="account_type" value="admin" data-account-type class="mt-1 h-4 w-4 accent-orange-500" @checked(old('account_type') === 'admin')>
                                <span>
                                    <span class="block text-sm font-semibold text-white">Адміністратор</span>
                                    <span class="mt-1 block text-xs leading-5 text-zinc-400">Керування технікою, картами, івентами та користувачами.</span>
                                </span>
                            </div>
                        </label>
                    </div>
                    @error('account_type')
                        <p class="form-error">{{ $message }}</p>
                    @enderror
                </fieldset>

                <div data-admin-code class="{{ old('account_type') === 'admin' ? '' : 'hidden' }} rounded-xl border border-orange-500/30 bg-orange-500/5 p-4">
                    <label for="admin_code" class="form-label text-orange-200">Код адміністратора</label>
                    <input id="admin_code" name="admin_code" type="text" value="{{ old('admin_code') }}" autocomplete="off" placeholder="WOT-ADMIN-2026" class="form-input @error('admin_code') border-rose-500/60 @enderror">
                    <p class="form-hint">Код видає власник сайту. Без нього створюється звичайний акаунт гравця.</p>
                    @error('admin_code')
                        <p class="form-error">{{ $message }}</p>
                    @enderror
                </div>

                <button type="submit" class="btn-primary w-full">Створити акаунт</button>
            </form>

            <p class="mt-6 text-sm text-zinc-400">
                Вже маєте акаунт?
                <a href="{{ route('login') }}" class="font-semibold text-orange-300 hover:text-orange-200">Увійти</a>
            </p>
        </div>
    </div>
</section>
@endsection
