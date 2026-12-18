<?php

use App\Enums\CompetitionApplicationStatus;
use App\Models\CompetitionApplication;
use Illuminate\Support\Facades\Date;
use Inertia\Testing\AssertableInertia as Assert;

beforeEach(function () {
    Date::setTestNow(Date::parse('2026-12-10 12:00:00', 'Europe/Skopje'));
});

function validCompetitionApplication(array $attributes = []): array
{
    return [
        'idea' => 'Апликација што ги поврзува младите со занаетчии.',
        'team_name' => 'Осогово',
        'members' => ['Ана Петрова', 'Марко Марковски', 'Вера Илиева'],
        'phone' => '070 000 000',
        'email' => 'ana@primer.com',
        'school' => '',
        'within_age' => true,
        'agreed' => true,
        ...$attributes,
    ];
}

it('shows the application page at the address printed on the flyer', function () {
    $this->get('/natprevar')
        ->assertSuccessful()
        ->assertInertia(fn (Assert $page) => $page
            ->component('Competition')
            ->where('isOpen', true)
            ->where('minMembers', 3)
            ->where('maxMembers', 5));
});

it('gives link previews the share image size and a url that changes with the image', function () {
    $version = substr(md5_file(public_path('images/meta/natprevar.jpg')), 0, 8);

    $this->get('/natprevar')
        ->assertSuccessful()
        ->assertSee('<meta property="og:image" content="'.url('/images/meta/natprevar.jpg').'?v='.$version.'" />', false)
        ->assertSee('<meta property="og:image:width" content="1200" />', false)
        ->assertSee('<meta property="og:image:height" content="630" />', false);
});

it('does not show how many teams applied', function () {
    CompetitionApplication::factory()->count(3)->create();

    $this->get(route('competition-applications.create'))
        ->assertInertia(fn (Assert $page) => $page->missing('teams'));
});

it('stores an application as new', function () {
    $this->post(route('competition-applications.store'), validCompetitionApplication())
        ->assertRedirect(route('competition-applications.create'))
        ->assertSessionHas('success');

    expect(CompetitionApplication::sole())
        ->team_name->toBe('Осогово')
        ->members->toBe(['Ана Петрова', 'Марко Марковски', 'Вера Илиева'])
        ->email->toBe('ana@primer.com')
        ->status->toBe(CompetitionApplicationStatus::New);
});

it('lists every member for the call, in the order the team wrote them', function () {
    $this->post(route('competition-applications.store'), validCompetitionApplication());

    expect(CompetitionApplication::sole()->participants->map->only(['position', 'submitted_name', 'name'])->all())->toBe([
        ['position' => 1, 'submitted_name' => 'Ана Петрова', 'name' => 'Ана Петрова'],
        ['position' => 2, 'submitted_name' => 'Марко Марковски', 'name' => 'Марко Марковски'],
        ['position' => 3, 'submitted_name' => 'Вера Илиева', 'name' => 'Вера Илиева'],
    ]);
});

it('lets a team apply without an idea, to find one at the event', function () {
    $this->post(route('competition-applications.store'), validCompetitionApplication(['idea' => '']))
        ->assertSessionHasNoErrors();

    expect(CompetitionApplication::sole()->idea)->toBe('');
});

it('does not let the form set the status or the notes', function () {
    $this->post(route('competition-applications.store'), validCompetitionApplication(['status' => 'accepted', 'notes' => 'Напишано']));

    expect(CompetitionApplication::sole())
        ->status->toBe(CompetitionApplicationStatus::New)
        ->notes->toBeNull();
});

it('requires the fields of an application', function () {
    $this->post(route('competition-applications.store'))
        ->assertSessionHasErrors([
            'team_name' => 'Дајте му име на тимот.',
            'members' => 'Тимот треба да има најмалку 3 члена.',
            'phone' => 'Остави телефонски број за да те добиеме.',
            'email' => 'Остави е-пошта за да ти ги пратиме деталите.',
            'within_age' => 'Натпреварот е за млади до 24 години.',
            'agreed' => 'Мора да се согласите со Условите на користење и Политиката за приватност.',
        ]);

    expect(CompetitionApplication::count())->toBe(0);
});

it('refuses an invalid field', function (array $attributes, array $errors) {
    $this->post(route('competition-applications.store'), validCompetitionApplication($attributes))
        ->assertSessionHasErrors($errors);

    expect(CompetitionApplication::count())->toBe(0);
})->with([
    'two members' => [['members' => ['Ана', 'Марко']], ['members' => 'Тимот треба да има најмалку 3 члена.']],
    'six members' => [['members' => ['А', 'Б', 'В', 'Г', 'Д', 'Ѓ']], ['members' => 'Тимот може да има најмногу 5 члена.']],
    'a member without a name' => [['members' => ['Ана', '', 'Вера']], ['members.1' => 'Напиши име и презиме.']],
    'a wrong email' => [['email' => 'lose'], ['email' => 'Провери ја е-поштата.']],
    'an idea that is too long' => [['idea' => str_repeat('а', 2001)], ['idea' => 'Идејата може да содржи најмногу 2000 знаци.']],
    'a team older than 24' => [['within_age' => false], ['within_age' => 'Натпреварот е за млади до 24 години.']],
]);

it('accepts five members', function () {
    $this->post(route('competition-applications.store'), validCompetitionApplication([
        'members' => ['Ана', 'Марко', 'Вера', 'Илија', 'Мила'],
    ]))->assertSessionHasNoErrors();

    expect(CompetitionApplication::sole())->members->toHaveCount(5);
});

it('takes applications until the end of 17 December in Skopje', function () {
    Date::setTestNow(Date::parse('2026-12-17 23:59:59', 'Europe/Skopje'));

    $this->post(route('competition-applications.store'), validCompetitionApplication())->assertSessionHasNoErrors();

    expect(CompetitionApplication::count())->toBe(1);
});

it('refuses applications after the deadline', function () {
    Date::setTestNow(Date::parse('2026-12-18 00:00:00', 'Europe/Skopje'));

    $this->get(route('competition-applications.create'))
        ->assertInertia(fn (Assert $page) => $page->where('isOpen', false));

    $this->post(route('competition-applications.store'), validCompetitionApplication())
        ->assertSessionHasErrors(['closed' => 'Пријавувањето е завршено.']);

    expect(CompetitionApplication::count())->toBe(0);
});
