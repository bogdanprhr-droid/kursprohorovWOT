<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ContentItem;
use App\Models\User;
use App\Support\ContentStore;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(ContentStore $store): View
    {
        return view('admin.dashboard', [
            'stats' => [
                ['label' => 'Техніка', 'value' => count($store->tanks()), 'route' => route('admin.tanks.index')],
                ['label' => 'Карти', 'value' => count($store->maps()), 'route' => route('admin.maps.index')],
                ['label' => 'Івенти', 'value' => count($store->events()), 'route' => route('admin.events.index')],
                ['label' => 'Користувачі', 'value' => User::count(), 'route' => route('admin.users.index')],
            ],
            'admins' => User::where('is_admin', true)->count(),
            'changes' => ContentItem::count(),
            'latestUsers' => User::latest()->take(6)->get(),
        ]);
    }
}
