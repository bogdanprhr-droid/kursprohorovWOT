<?php

namespace App\Http\Controllers;

use App\Data\GameData;
use App\Support\ContentStore;
use Illuminate\View\View;

class PageController extends Controller
{
    public function __construct(private readonly ContentStore $content) {}

    public function home(): View
    {
        $featured = ['IS-7', 'Maus', 'M48A5 Patton', 'Strv 103B'];

        return view('pages.home', [
            'stats' => GameData::stats(),
            'featuredTanks' => array_values(array_filter(
                $this->content->tanks(),
                fn (array $tank) => in_array($tank['name'], $featured, true)
            )),
            'modes' => GameData::modes(),
            'events' => $this->content->events(),
            'winterEvent' => GameData::winterEvent(),
            'latestNews' => array_slice(GameData::news(), 0, 3),
        ]);
    }

    public function tanks(): View
    {
        return view('pages.tanks', [
            'tanks' => $this->content->tanks(),
            'nations' => GameData::nations(),
            'classes' => GameData::tankClasses(),
        ]);
    }

    public function maps(): View
    {
        return view('pages.maps', [
            'maps' => $this->content->maps(),
        ]);
    }

    public function modes(): View
    {
        return view('pages.modes', [
            'modes' => GameData::modes(),
        ]);
    }

    public function clans(): View
    {
        return view('pages.clans', [
            'clans' => GameData::clans(),
            'platoonTips' => GameData::platoonTips(),
        ]);
    }

    public function techTree(): View
    {
        return view('pages.tech-tree', [
            'trees' => GameData::techTree(),
            'classes' => GameData::tankClasses(),
            'tierEleven' => GameData::tierEleven(),
        ]);
    }

    public function news(): View
    {
        return view('pages.news', [
            'news' => GameData::news(),
            'categories' => GameData::newsCategories(),
        ]);
    }

    public function events(): View
    {
        return view('pages.events', [
            'events' => $this->content->events(),
            'winterEvent' => GameData::winterEvent(),
        ]);
    }

    public function winterEvent(): View
    {
        return view('pages.winter-event', [
            'event' => GameData::winterEvent(),
        ]);
    }
}
