<?php

use App\Enums\SupporterOfferStatus;
use App\Models\SupporterOffer;
use Inertia\Testing\AssertableInertia as Assert;

function validSupporterOffer(array $attributes = []): array
{
    return [
        'name' => 'Амор',
        'contact_person' => 'Марија Петрова',
        'phone' => '070 000 000',
        'email' => '',
        'interests' => ['food', 'water'],
        'message' => '',
        'agreed' => true,
        ...$attributes,
    ];
}

it('shows the supporter page with what can be covered', function () {
    $this->get('/poddrska')
        ->assertSuccessful()
        ->assertInertia(fn (Assert $page) => $page
            ->component('SupporterOffer')
            ->has('interests', 7)
            ->where('interests.0', ['value' => 'packages', 'label' => 'Пакетчиња за деца']));
});

it('stores an offer as new', function () {
    $this->post(route('supporter-offers.store'), validSupporterOffer())
        ->assertRedirect(route('supporter-offers.create'))
        ->assertSessionHas('success');

    expect(SupporterOffer::sole())
        ->name->toBe('Амор')
        ->contact_person->toBe('Марија Петрова')
        ->interests->toBe(['food', 'water'])
        ->email->toBeNull()
        ->status->toBe(SupporterOfferStatus::New);
});

it('lets someone offer help without choosing anything yet', function () {
    $this->post(route('supporter-offers.store'), validSupporterOffer(['interests' => [], 'message' => 'Да се чуеме.']))
        ->assertSessionHasNoErrors();

    expect(SupporterOffer::sole()->interests)->toBe([]);
});

it('does not let the form set the status or the notes', function () {
    $this->post(route('supporter-offers.store'), validSupporterOffer(['status' => 'confirmed', 'notes' => 'Напишано']));

    expect(SupporterOffer::sole())
        ->status->toBe(SupporterOfferStatus::New)
        ->notes->toBeNull();
});

it('requires a name, a phone and the agreement', function () {
    $this->post(route('supporter-offers.store'), ['interests' => []])
        ->assertSessionHasErrors([
            'name' => 'Напишете го името на фирмата или Вашето име.',
            'phone' => 'Оставете телефонски број за да Ве добиеме.',
            'agreed' => 'Мора да се согласите со Условите на користење и Политиката за приватност.',
        ]);

    expect(SupporterOffer::count())->toBe(0);
});

it('refuses an invalid field', function (array $attributes, array $errors) {
    $this->post(route('supporter-offers.store'), validSupporterOffer($attributes))
        ->assertSessionHasErrors($errors);

    expect(SupporterOffer::count())->toBe(0);
})->with([
    'an unknown option' => [['interests' => ['money']], ['interests.0' => 'Изберете од понудените можности.']],
    'the same option twice' => [['interests' => ['food', 'food']], ['interests.0' => 'Изберете од понудените можности.']],
    'a wrong email' => [['email' => 'lose'], ['email' => 'Проверете ја е-поштата.']],
    'a message that is too long' => [['message' => str_repeat('а', 2001)], ['message' => 'Пораката може да содржи најмногу 2000 знаци.']],
]);
