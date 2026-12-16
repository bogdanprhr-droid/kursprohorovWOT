@extends('admin.layout')

@section('title', 'Користувачі — адмінка')
@section('admin_title', 'Користувачі та ролі')
@section('admin_subtitle', 'Призначайте права адміністратора зареєстрованим гравцям. Власну роль змінити не можна.')

@section('admin_content')
<div class="mt-6 flex flex-wrap items-center justify-between gap-3">
    <p class="text-sm text-zinc-400">Усього користувачів: <span class="font-semibold text-orange-300">{{ $users->total() }}</span></p>
</div>

<div class="panel mt-4 overflow-hidden">
    <div class="overflow-x-auto">
        <table class="table-dark min-w-full">
            <thead>
                <tr>
                    <th>Гравець</th>
                    <th>Роль</th>
                    <th>Реєстрація</th>
                    <th class="text-right">Дії</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($users as $user)
                    <tr>
                        <td>
                            <div class="font-semibold text-white">{{ $user->name }} @if (auth()->user()->is($user))<span class="ml-1 text-xs font-normal text-zinc-500">(ви)</span>@endif</div>
                            <div class="text-xs text-zinc-500">{{ $user->email }}</div>
                        </td>
                        <td>
                            @if ($user->isAdmin())
                                <span class="tag border-orange-400/50 bg-orange-500/10 text-orange-200">Адміністратор</span>
                            @else
                                <span class="inline-flex rounded-full border border-line bg-white/5 px-2.5 py-1 text-[11px] font-semibold uppercase tracking-wider text-zinc-300">Гравець</span>
                            @endif
                        </td>
                        <td class="text-zinc-400">{{ $user->created_at?->format('d.m.Y H:i') ?? '—' }}</td>
                        <td>
                            <div class="flex justify-end">
                                @if (auth()->user()->is($user))
                                    <span class="text-xs text-zinc-500">Поточна сесія</span>
                                @else
                                    <form method="POST" action="{{ route('admin.users.role', $user) }}" onsubmit="return confirm('{{ $user->isAdmin() ? 'Зняти права адміністратора?' : 'Призначити адміністратором?' }}')">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="rounded-md border px-3 py-1.5 text-xs font-semibold transition {{ $user->isAdmin() ? 'border-rose-500/40 text-rose-300 hover:bg-rose-500/10' : 'border-emerald-500/40 text-emerald-300 hover:bg-emerald-500/10' }}">
                                            {{ $user->isAdmin() ? 'Зняти права' : 'Зробити адміном' }}
                                        </button>
                                    </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

<div class="mt-4">
    {{ $users->links() }}
</div>
@endsection
