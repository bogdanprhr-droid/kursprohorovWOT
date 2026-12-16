<!DOCTYPE html>
<html lang="uk" data-theme="dark" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <script>
        (function () {
            try {
                var params = new URLSearchParams(window.location.search);
                var requested = params.get('theme');
                var stored = requested === 'light' || requested === 'dark'
                    ? requested
                    : localStorage.getItem('wot-theme');
                document.documentElement.dataset.theme = stored === 'light' ? 'light' : 'dark';
                if (requested === 'light' || requested === 'dark') {
                    localStorage.setItem('wot-theme', requested);
                }
            } catch (error) {
                document.documentElement.dataset.theme = 'dark';
            }
        })();
    </script>
    <title>@yield('title', 'WOT Fan Hub') — World of Tanks</title>
    <meta name="description" content="@yield('meta_description', 'Фан-сайт World of Tanks: танки, карти, режими, клани, дерево дослідження та новорічні івенти.')">
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700,800&family=oswald:500,600,700&display=swap" rel="stylesheet" />
    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @endif
</head>
<body class="min-h-screen bg-armor text-zinc-100">
    <div class="pointer-events-none fixed inset-0 -z-10 overflow-hidden">
        <div class="site-backdrop absolute inset-0 bg-[radial-gradient(ellipse_at_top,rgba(255,106,0,.18),transparent_45%),radial-gradient(ellipse_at_bottom_right,rgba(255,159,26,.12),transparent_35%),linear-gradient(180deg,#15181d_0%,#0f1115_45%,#0b0d10_100%)]"></div>
        <div class="hero-grid absolute inset-0 opacity-40"></div>
    </div>

    <div class="border-b border-orange-500/20 bg-black/40 text-xs text-zinc-300">
        <div class="container-page flex flex-col gap-2 py-2 sm:flex-row sm:items-center sm:justify-between">
            <p><span class="font-semibold text-orange-300">WOT FAN HUB</span> — неофіційний фан-проєкт для демонстрації світу World of Tanks.</p>
            <a href="{{ route('events.winter') }}" class="inline-flex items-center gap-2 text-cyan-200 hover:text-white">
                <span class="inline-block h-2 w-2 rounded-full bg-cyan-300 animate-pulse"></span>
                Новорічний наступ 2027 активний
            </a>
        </div>
    </div>

    <header class="sticky top-0 z-50 border-b border-line/70 bg-armor/85 backdrop-blur-xl">
        <div class="container-page">
            <div class="flex h-20 items-center justify-between gap-4">
                <a href="{{ route('home') }}" class="group flex items-center gap-3">
                    <div class="flex h-11 w-11 items-center justify-center rounded-lg border border-orange-500/40 bg-gradient-to-br from-orange-500/30 to-amber-500/10 text-orange-300 shadow-[0_0_30px_rgba(255,106,0,.2)]">
                        <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 17h16M6 17l1-5h10l1 5M8 12V9h8v3m-5-3V5h2v1"/></svg>
                    </div>
                    <div>
                        <div class="font-display text-xl uppercase tracking-wider text-white">WOT FAN HUB</div>
                        <div class="text-[11px] uppercase tracking-[0.25em] text-zinc-400">World of Tanks</div>
                    </div>
                </a>

                <nav class="hidden items-center gap-1 lg:flex">
                    @foreach([
                        ['route' => 'home', 'label' => 'Головна'],
                        ['route' => 'news', 'label' => 'Новини'],
                        ['route' => 'tanks', 'label' => 'Техніка'],
                        ['route' => 'maps', 'label' => 'Карти'],
                        ['route' => 'modes', 'label' => 'Режими'],
                        ['route' => 'clans', 'label' => 'Клани'],
                        ['route' => 'tech-tree', 'label' => 'Дослідження'],
                        ['route' => 'events', 'label' => 'Івенти'],
                    ] as $item)
                        <a href="{{ route($item['route']) }}" class="nav-link {{ request()->routeIs($item['route']) ? 'nav-link-active' : '' }}">{{ $item['label'] }}</a>
                    @endforeach
                    <a href="{{ route('events.winter') }}" class="ml-2 inline-flex items-center gap-2 rounded-lg border border-cyan-400/40 bg-cyan-400/10 px-3 py-2 text-sm font-semibold text-cyan-100 hover:bg-cyan-400/20 {{ request()->routeIs('events.winter') ? 'ring-1 ring-cyan-300/60' : '' }}">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 3v18m9-9H3m15.364-6.364L5.636 18.364m12.728 0L5.636 5.636"/></svg>
                        Новорічний наступ
                    </a>
                </nav>

                <div class="hidden items-center gap-2 lg:flex">
                    <button type="button" data-theme-toggle aria-label="Перемкнути тему" title="Темна / світла тема" class="inline-flex h-10 w-10 items-center justify-center rounded-lg border border-line/70 text-zinc-300 transition hover:border-orange-500/40 hover:bg-white/5 hover:text-orange-300">
                        <svg class="theme-icon-light h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4V2m0 20v-2m8-8h2M2 12h2m13.657-5.657 1.414-1.414M4.929 19.071l1.414-1.414m12.728 0 1.414 1.414M4.929 4.929 6.343 6.343M12 8a4 4 0 100 8 4 4 0 000-8z"/></svg>
                        <svg class="theme-icon-dark h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 12.79A9 9 0 1111.21 3 7 7 0 0021 12.79z"/></svg>
                        <span class="sr-only" data-theme-label>Світла тема</span>
                    </button>
                    @auth
                        @if(auth()->user()->isAdmin())
                            <a href="{{ route('admin.dashboard') }}" class="inline-flex items-center gap-2 rounded-lg border border-orange-500/40 bg-orange-500/10 px-3 py-2 text-sm font-semibold text-orange-200 transition hover:bg-orange-500/20">
                                <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 3l7 3v5c0 4.5-3 8.2-7 10-4-1.8-7-5.5-7-10V6l7-3zm0 5v4m0 3h.01"/></svg>
                                Адмінка
                            </a>
                        @endif
                        <span class="max-w-32 truncate rounded-md bg-white/5 px-3 py-2 text-sm text-zinc-300" title="{{ auth()->user()->email }}">{{ auth()->user()->name }}</span>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="nav-link">Вийти</button>
                        </form>
                    @else
                        <a href="{{ route('login') }}" class="nav-link {{ request()->routeIs('login') ? 'nav-link-active' : '' }}">Увійти</a>
                        <a href="{{ route('register') }}" class="btn-secondary px-4 py-2 text-xs {{ request()->routeIs('register') ? 'border-orange-400' : '' }}">Реєстрація</a>
                    @endauth
                </div>

                <button data-mobile-menu-button aria-expanded="false" aria-label="Відкрити меню" class="inline-flex rounded-lg border border-line p-2 text-zinc-200 hover:bg-white/5 lg:hidden">
                    <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 7h16M4 12h16M4 17h16"/></svg>
                </button>
            </div>

            <div data-mobile-menu class="hidden border-t border-line/70 py-4 lg:hidden">
                <div class="grid gap-1">
                    @foreach([
                        ['route' => 'home', 'label' => 'Головна'],
                        ['route' => 'news', 'label' => 'Новини'],
                        ['route' => 'tanks', 'label' => 'Техніка'],
                        ['route' => 'maps', 'label' => 'Карти'],
                        ['route' => 'modes', 'label' => 'Режими'],
                        ['route' => 'clans', 'label' => 'Клани'],
                        ['route' => 'tech-tree', 'label' => 'Дослідження'],
                        ['route' => 'events', 'label' => 'Івенти'],
                        ['route' => 'events.winter', 'label' => 'Новорічний наступ'],
                    ] as $item)
                        <a href="{{ route($item['route']) }}" class="nav-link {{ request()->routeIs($item['route']) ? 'nav-link-active' : '' }}">{{ $item['label'] }}</a>
                    @endforeach
                </div>

                <div class="mt-3 grid gap-1 border-t border-line/70 pt-3">
                    <button type="button" data-theme-toggle class="nav-link flex w-full items-center gap-3 text-left">
                        <span class="inline-flex h-8 w-8 items-center justify-center rounded-md border border-line/70">
                            <svg class="theme-icon-light h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4V2m0 20v-2m8-8h2M2 12h2m13.657-5.657 1.414-1.414M4.929 19.071l1.414-1.414m12.728 0 1.414 1.414M4.929 4.929 6.343 6.343M12 8a4 4 0 100 8 4 4 0 000-8z"/></svg>
                            <svg class="theme-icon-dark h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 12.79A9 9 0 1111.21 3 7 7 0 0021 12.79z"/></svg>
                        </span>
                        <span data-theme-label>Світла тема</span>
                    </button>
                    @auth
                        @if(auth()->user()->isAdmin())
                            <a href="{{ route('admin.dashboard') }}" class="nav-link {{ request()->routeIs('admin.*') ? 'nav-link-active' : '' }}">Панель керування</a>
                        @endif
                        <div class="px-3 py-2 text-xs uppercase tracking-wider text-zinc-500">Акаунт: {{ auth()->user()->name }}</div>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="nav-link w-full text-left">Вийти</button>
                        </form>
                    @else
                        <a href="{{ route('login') }}" class="nav-link {{ request()->routeIs('login') ? 'nav-link-active' : '' }}">Увійти</a>
                        <a href="{{ route('register') }}" class="nav-link {{ request()->routeIs('register') ? 'nav-link-active' : '' }}">Реєстрація</a>
                    @endauth
                </div>
            </div>
        </div>
    </header>

    @if (session('status'))
        <div class="border-b border-emerald-500/20 bg-emerald-500/10">
            <div class="container-page py-3 text-sm text-emerald-200">{{ session('status') }}</div>
        </div>
    @endif

    @if (session('error'))
        <div class="border-b border-rose-500/20 bg-rose-500/10">
            <div class="container-page py-3 text-sm text-rose-200">{{ session('error') }}</div>
        </div>
    @endif

    <main>@yield('content')</main>

    <footer class="mt-20 border-t border-line/70 bg-black/30">
        <div class="container-page grid gap-10 py-12 md:grid-cols-2 xl:grid-cols-4">
            <div>
                <div class="font-display text-2xl uppercase text-white">WOT FAN HUB</div>
                <p class="mt-3 text-sm leading-6 text-zinc-400">Фанатський інформаційний портал про World of Tanks: техніка, карти, режими, клани, івенти та поради для взводів.</p>
            </div>
            <div>
                <div class="text-sm font-semibold uppercase tracking-wider text-zinc-200">Розділи</div>
                <div class="mt-3 grid gap-2 text-sm text-zinc-400">
                    <a href="{{ route('news') }}" class="hover:text-orange-300">Новини</a>
                    <a href="{{ route('tanks') }}" class="hover:text-orange-300">Техніка</a>
                    <a href="{{ route('maps') }}" class="hover:text-orange-300">Карти</a>
                    <a href="{{ route('modes') }}" class="hover:text-orange-300">Режими бою</a>
                    <a href="{{ route('tech-tree') }}" class="hover:text-orange-300">Дерево дослідження</a>
                </div>
            </div>
            <div>
                <div class="text-sm font-semibold uppercase tracking-wider text-zinc-200">Спільнота</div>
                <div class="mt-3 grid gap-2 text-sm text-zinc-400">
                    <a href="{{ route('clans') }}" class="hover:text-orange-300">Клани</a>
                    <a href="{{ route('events') }}" class="hover:text-orange-300">Івенти</a>
                    <a href="{{ route('events.winter') }}" class="hover:text-cyan-200">Новорічний наступ</a>
                </div>
            </div>
            <div class="panel-soft p-5">
                <div class="text-sm font-semibold uppercase tracking-wider text-orange-300">Боєготовність</div>
                <p class="mt-2 text-sm text-zinc-400">Обирай техніку, збирай взвод, досліджуй карти та не пропусти зимові коробки.</p>
                <a href="{{ route('tanks') }}" class="btn-primary mt-4 w-full">До ангару</a>
            </div>
        </div>
        <div class="border-t border-line/60 py-4 text-center text-xs text-zinc-500">
            © {{ date('Y') }} WOT Fan Hub. World of Tanks є торговою маркою Wargaming.net. Сайт створено як фан-проєкт.
        </div>
    </footer>
</body>
</html>