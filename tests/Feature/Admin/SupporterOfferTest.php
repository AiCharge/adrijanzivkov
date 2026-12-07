<?php

use App\Enums\SupporterOfferStatus;
use App\Models\SupporterOffer;
use App\Models\User;
use Inertia\Testing\AssertableInertia as Assert;

it('sends guests to the login page', function () {
    $this->get(route('admin.supporter-offers.index'))->assertRedirect(route('admin.login'));
});

it('lists offers with the status options', function () {
    SupporterOffer::factory()->create(['name' => 'Амор']);

    $this->actingAs(User::factory()->create())
        ->get(route('admin.supporter-offers.index'))
        ->assertSuccessful()
        ->assertInertia(fn (Assert $page) => $page
            ->component('Admin/SupporterOffers/Index')
            ->has('supporterOffers.data', 1)
            ->where('supporterOffers.data.0.name', 'Амор')
            ->has('statuses', 4));
});

it('filters offers by status', function () {
    SupporterOffer::factory()->create();
    SupporterOffer::factory()->create(['status' => SupporterOfferStatus::Confirmed]);

    $this->actingAs(User::factory()->create())
        ->get(route('admin.supporter-offers.index', ['status' => 'confirmed']))
        ->assertInertia(fn (Assert $page) => $page
            ->has('supporterOffers.data', 1)
            ->where('counts', ['all' => 2, 'new' => 1, 'talking' => 0, 'confirmed' => 1, 'declined' => 0]));
});

it('searches offers by name', function () {
    SupporterOffer::factory()->create(['name' => 'Амор']);
    SupporterOffer::factory()->create(['name' => 'AutoWelt']);

    $this->actingAs(User::factory()->create())
        ->get(route('admin.supporter-offers.index', ['search' => 'Ам']))
        ->assertInertia(fn (Assert $page) => $page->has('supporterOffers.data', 1));
});

it('shows an offer', function () {
    $offer = SupporterOffer::factory()->create(['message' => 'Можеме вода.']);

    $this->actingAs(User::factory()->create())
        ->get(route('admin.supporter-offers.edit', $offer))
        ->assertInertia(fn (Assert $page) => $page
            ->component('Admin/SupporterOffers/Edit')
            ->where('supporterOffer.message', 'Можеме вода.'));
});

it('updates only the status and notes', function () {
    $offer = SupporterOffer::factory()->create(['name' => 'Амор']);

    $this->actingAs(User::factory()->create())
        ->put(route('admin.supporter-offers.update', $offer), [
            'status' => 'talking',
            'notes' => 'Се јавивме.',
            'name' => 'Променето',
        ])
        ->assertRedirect(route('admin.supporter-offers.edit', $offer))
        ->assertSessionHas('success');

    expect($offer->fresh())
        ->status->toBe(SupporterOfferStatus::Talking)
        ->notes->toBe('Се јавивме.')
        ->name->toBe('Амор');
});

it('rejects an invalid status', function () {
    $offer = SupporterOffer::factory()->create();

    $this->actingAs(User::factory()->create())
        ->put(route('admin.supporter-offers.update', $offer), ['status' => 'bogus'])
        ->assertSessionHasErrors('status');

    expect($offer->fresh()->status)->toBe(SupporterOfferStatus::New);
});
