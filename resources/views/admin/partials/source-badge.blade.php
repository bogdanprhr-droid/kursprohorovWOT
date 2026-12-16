@php
    $badges = [
        'default' => ['label' => 'Базова', 'class' => 'border-zinc-500/40 bg-black/30 text-zinc-300'],
        'override' => ['label' => 'Змінена', 'class' => 'border-amber-400/40 bg-amber-400/10 text-amber-200'],
        'custom' => ['label' => 'Додана', 'class' => 'border-emerald-400/40 bg-emerald-400/10 text-emerald-200'],
    ];
    $badge = $badges[$source ?? 'default'] ?? $badges['default'];
@endphp

<span class="inline-flex rounded-full border px-2.5 py-1 text-[11px] font-semibold uppercase tracking-wider {{ $badge['class'] }}">{{ $badge['label'] }}</span>
