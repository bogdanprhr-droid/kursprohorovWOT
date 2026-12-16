<?php

use App\Models\User;
use App\Support\ContentStore;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('redirects guests from the admin panel to login', function () {
    $this->get('/admin')->assertRedirect('/login');
});

it('forbids regular players from the admin panel', function () {
    $player = User::factory()->create(['is_admin' => false]);

    $this->actingAs($player)->get('/admin')->assertForbidden();
    $this->actingAs($player)->get('/admin/tanks')->assertForbidden();
});

it('shows the dashboard to administrators', function () {
    $admin = User::factory()->create(['is_admin' => true]);

    $this->actingAs($admin)
        ->get('/admin')
        ->assertOk()
        ->assertSee('Огляд контенту')
        ->assertSee('Останні реєстрації');
});

it('renders every admin screen', function () {
    $admin = User::factory()->create(['is_admin' => true]);

    $this->actingAs($admin)->get('/admin/maps')->assertOk()->assertSee('Каталог карт');
    $this->actingAs($admin)->get('/admin/events')->assertOk()->assertSee('Івенти та сезони');
    $this->actingAs($admin)->get('/admin/users')->assertOk()->assertSee('Користувачі та ролі');
    $this->actingAs($admin)->get('/admin/tanks/create')->assertOk()->assertSee('Нова машина');
    $this->actingAs($admin)->get('/admin/maps/create')->assertOk()->assertSee('Нова карта');
    $this->actingAs($admin)->get('/admin/events/create')->assertOk()->assertSee('Новий івент');
});

it('creates a tank and publishes it in the public catalog', function () {
    $admin = User::factory()->create(['is_admin' => true]);

    $this->actingAs($admin)->post('/admin/tanks', [
        'name' => 'Test Tank',
        'nation_id' => 'ussr',
        'class_id' => 'heavy',
        'tier' => 8,
        'description' => 'A tank created from the admin panel.',
        'strengths' => 'Броня, Гармата',
        'image' => 'images/tanks/is-7.png',
    ])->assertRedirect('/admin/tanks');

    $this->assertDatabaseHas('content_items', [
        'type' => 'tank',
        'slug' => 'test-tank',
    ]);

    $this->get('/tanks')
        ->assertOk()
        ->assertSee('Test Tank')
        ->assertSee('Гармата');
});

it('overrides a built-in tank and can reset it to the original', function () {
    $admin = User::factory()->create(['is_admin' => true]);

    $this->actingAs($admin)->put('/admin/tanks/is-7', [
        'name' => 'IS-7 Reforged',
        'nation_id' => 'ussr',
        'class_id' => 'heavy',
        'tier' => 10,
        'description' => 'Updated from the panel.',
        'strengths' => 'Броня',
        'image' => 'images/tanks/is-7.png',
    ])->assertRedirect('/admin/tanks');

    expect(app(ContentStore::class)->find('tank', 'is-7')['source'])->toBe('override');

    $this->get('/tanks')->assertSee('IS-7 Reforged');

    $this->actingAs($admin)
        ->delete('/admin/tanks/is-7')
        ->assertRedirect('/admin/tanks');

    expect(app(ContentStore::class)->find('tank', 'is-7')['source'])->toBe('default');

    $this->get('/tanks')->assertSee('IS-7')->assertDontSee('IS-7 Reforged');
});

it('refuses to delete built-in content', function () {
    $admin = User::factory()->create(['is_admin' => true]);

    $this->actingAs($admin)
        ->delete('/admin/tanks/is-7')
        ->assertRedirect();

    expect(app(ContentStore::class)->find('tank', 'is-7'))->not->toBeNull();
});

it('publishes tier XI tanks and the news feed', function () {
    $this->get('/news')
        ->assertOk()
        ->assertSee('Новини та оновлення')
        ->assertSee('Нові машини XI рівня: перший погляд');

    $this->get('/tech-tree')
        ->assertOk()
        ->assertSee('Машини XI')
        ->assertSee('KR-1');

    $this->get('/tanks')
        ->assertOk()
        ->assertSee('Taschenratte')
        ->assertSee('Black Rock');
});

it('creates a tier XI tank from the admin panel', function () {
    $admin = User::factory()->create(['is_admin' => true]);

    $this->actingAs($admin)->post('/admin/tanks', [
        'name' => 'Prototype XI',
        'nation_id' => 'germany',
        'class_id' => 'heavy',
        'tier' => 11,
        'description' => 'A prototype tier XI vehicle.',
        'strengths' => 'Броня, Гармата',
        'image' => 'images/tanks/taschenratte.png',
    ])->assertRedirect('/admin/tanks');

    $this->assertDatabaseHas('content_items', [
        'type' => 'tank',
        'slug' => 'prototype-xi',
    ]);

    $this->get('/tanks')
        ->assertOk()
        ->assertSee('Prototype XI');
});

it('creates a map and an event', function () {
    $admin = User::factory()->create(['is_admin' => true]);

    $this->actingAs($admin)->post('/admin/maps', [
        'name' => 'Test Arena',
        'size' => '800x800',
        'mode' => 'Штурм',
        'biome' => 'Місто',
        'desc' => 'A compact test arena.',
        'image' => 'images/maps/ensk.webp',
    ])->assertRedirect('/admin/maps');

    $this->actingAs($admin)->post('/admin/events', [
        'name' => 'Test Event',
        'period' => 'Січень',
        'status' => 'Активний',
        'type' => 'season',
        'desc' => 'A test event for the catalog.',
    ])->assertRedirect('/admin/events');

    $this->get('/maps')->assertSee('Test Arena');
    $this->get('/events')->assertSee('Test Event');
});

it('allows administrators to promote and demote players', function () {
    $admin = User::factory()->create(['is_admin' => true]);
    $player = User::factory()->create(['is_admin' => false]);

    $this->actingAs($admin)
        ->patch('/admin/users/'.$player->id.'/role')
        ->assertRedirect();

    expect($player->fresh()->is_admin)->toBeTrue();

    $this->actingAs($admin)
        ->patch('/admin/users/'.$player->id.'/role')
        ->assertRedirect();

    expect($player->fresh()->is_admin)->toBeFalse();
});

it('prevents administrators from changing their own role', function () {
    $admin = User::factory()->create(['is_admin' => true]);

    $this->actingAs($admin)
        ->patch('/admin/users/'.$admin->id.'/role')
        ->assertSessionHas('error');

    expect($admin->fresh()->is_admin)->toBeTrue();
});
