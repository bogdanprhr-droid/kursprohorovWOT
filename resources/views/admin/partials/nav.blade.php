@php
    $tabs = [
        ['route' => 'admin.dashboard', 'label' => 'Огляд', 'active' => 'admin.dashboard'],
        ['route' => 'admin.tanks.index', 'label' => 'Техніка', 'active' => 'admin.tanks.*'],
        ['route' => 'admin.maps.index', 'label' => 'Карти', 'active' => 'admin.maps.*'],
        ['route' => 'admin.events.index', 'label' => 'Івенти', 'active' => 'admin.events.*'],
        ['route' => 'admin.users.index', 'label' => 'Користувачі', 'active' => 'admin.users.*'],
    ];
@endphp

<nav class="panel flex flex-wrap gap-2 p-2">
    @foreach ($tabs as $tab)
        <a href="{{ route($tab['route']) }}" class="rounded-lg px-4 py-2 text-sm font-semibold transition {{ request()->routeIs($tab['active']) ? 'bg-orange-500/20 text-orange-200' : 'text-zinc-300 hover:bg-white/5 hover:text-white' }}">
            {{ $tab['label'] }}
        </a>
    @endforeach
</nav>
