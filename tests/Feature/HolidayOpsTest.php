<?php

use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('renders the holiday ops 2027 event with boxes, chances and purchase form', function () {
    $this->get('/events/winter')
        ->assertOk()
        ->assertSee('Новорічний наступ 2027')
        ->assertSee('Holiday Ops 2027')
        ->assertSee('Великі коробки')
        ->assertSee('FV4602 Victorious')
        ->assertSee('Ziqiang')
        ->assertSee('1 з 50')
        ->assertSee('Оформити демо-замовлення')
        ->assertSee('data-order-dialog', false);
});

it('shows the renamed winter event on the events index and homepage', function () {
    $this->get('/events')
        ->assertOk()
        ->assertSee('Новорічний наступ 2027')
        ->assertSee('Відкрити Новорічний наступ');

    $this->get('/')
        ->assertOk()
        ->assertSee('Новорічний наступ 2027')
        ->assertSee('data-theme="dark"', false);
});

it('accepts a valid demo box order and flashes a confirmation', function () {
    $response = $this->post('/events/winter/order', [
        'box_type' => 'all-four',
        'quantity' => 28,
        'nickname' => 'SteelWolf',
        'email' => 'steelwolf@example.com',
        'gift' => '1',
        'terms' => '1',
    ]);

    $response
        ->assertRedirect(route('events.winter').'#boxes')
        ->assertSessionHas('status');

    $this->followRedirects($response)
        ->assertOk()
        ->assertSee('Демо-замовлення прийнято')
        ->assertSee('28 коробок')
        ->assertSee('SteelWolf')
        ->assertSee('позначено як подарунок');
});

it('rejects bundle sizes that are not sold for the selected box type', function () {
    $this->from('/events/winter')
        ->post('/events/winter/order', [
            'box_type' => 'new-year',
            'quantity' => 12,
            'nickname' => 'SteelWolf',
            'email' => 'steelwolf@example.com',
            'terms' => '1',
        ])
        ->assertRedirect('/events/winter')
        ->assertSessionHasErrors('quantity');
});

it('validates the demo order fields', function () {
    $this->from('/events/winter')
        ->post('/events/winter/order', [
            'box_type' => 'unknown',
            'quantity' => 999,
            'nickname' => '',
            'email' => 'not-an-email',
        ])
        ->assertRedirect('/events/winter')
        ->assertSessionHasErrors(['box_type', 'quantity', 'nickname', 'email', 'terms']);
});
