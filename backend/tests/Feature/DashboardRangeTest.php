<?php

use App\Models\User;
use Livewire\Livewire;

it('renders the dashboard and toggles the revenue range', function () {
    $owner = User::factory()->owner()->create();

    $component = Livewire::actingAs($owner)
        ->test('pages::dashboard')
        ->assertSet('range', '6M')
        ->assertSee('Selamat datang')
        ->assertSee('Aksi Cepat');

    $component->call('setRange', '14D')->assertSet('range', '14D');
    $component->call('setRange', 'BOGUS')->assertSet('range', '6M'); // invalid falls back
});
