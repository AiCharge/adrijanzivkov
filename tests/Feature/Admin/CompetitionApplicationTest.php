<?php

use App\Enums\CompetitionApplicationStatus;
use App\Enums\CompetitionCallStatus;
use App\Enums\TshirtSize;
use App\Models\CompetitionApplication;
use App\Models\CompetitionParticipant;
use App\Models\User;
use Illuminate\Support\Facades\Date;
use Inertia\Testing\AssertableInertia as Assert;

it('sends guests to the login page', function () {
    $this->get(route('admin.competition-applications.index'))->assertRedirect(route('admin.login'));
});

it('lists applications with the status options', function () {
    CompetitionApplication::factory()->create(['team_name' => 'Осогово']);

    $this->actingAs(User::factory()->create())
        ->get(route('admin.competition-applications.index'))
        ->assertSuccessful()
        ->assertInertia(fn (Assert $page) => $page
            ->component('Admin/CompetitionApplications/Index')
            ->has('competitionApplications.data', 1)
            ->where('competitionApplications.data.0.team_name', 'Осогово')
            ->has('statuses', 4));
});

it('filters applications by status', function () {
    CompetitionApplication::factory()->create();
    CompetitionApplication::factory()->create(['status' => CompetitionApplicationStatus::Accepted]);

    $this->actingAs(User::factory()->create())
        ->get(route('admin.competition-applications.index', ['status' => 'accepted']))
        ->assertInertia(fn (Assert $page) => $page
            ->has('competitionApplications.data', 1)
            ->where('counts', ['all' => 2, 'new' => 1, 'accepted' => 1, 'reserve' => 0, 'rejected' => 0]));
});

it('searches applications by team', function () {
    CompetitionApplication::factory()->create(['team_name' => 'Осогово']);
    CompetitionApplication::factory()->create(['team_name' => 'Брегалница']);

    $this->actingAs(User::factory()->create())
        ->get(route('admin.competition-applications.index', ['search' => 'Осог']))
        ->assertInertia(fn (Assert $page) => $page->has('competitionApplications.data', 1));
});

it('shows an application', function () {
    $application = CompetitionApplication::factory()->create(['idea' => 'Нова идеја']);

    $this->actingAs(User::factory()->create())
        ->get(route('admin.competition-applications.edit', $application))
        ->assertInertia(fn (Assert $page) => $page
            ->component('Admin/CompetitionApplications/Edit')
            ->where('competitionApplication.idea', 'Нова идеја'));
});

it('updates only the status and notes', function () {
    $application = CompetitionApplication::factory()->create(['team_name' => 'Осогово']);

    $this->actingAs(User::factory()->create())
        ->put(route('admin.competition-applications.update', $application), [
            'status' => 'reserve',
            'notes' => 'Контактирано.',
            'team_name' => 'Променето',
        ])
        ->assertRedirect(route('admin.competition-applications.edit', $application))
        ->assertSessionHas('success');

    expect($application->fresh())
        ->status->toBe(CompetitionApplicationStatus::Reserve)
        ->notes->toBe('Контактирано.')
        ->team_name->toBe('Осогово');
});

it('rejects an invalid status', function () {
    $application = CompetitionApplication::factory()->create();

    $this->actingAs(User::factory()->create())
        ->put(route('admin.competition-applications.update', $application), ['status' => 'bogus'])
        ->assertSessionHasErrors('status');

    expect($application->fresh()->status)->toBe(CompetitionApplicationStatus::New);
});

it('saves the call: names, e-mails, years, answers, sizes, the laptop and who is left out', function () {
    Date::setTestNow('2026-12-18 10:00:00');
    $application = CompetitionApplication::factory()->create(['status' => CompetitionApplicationStatus::Accepted, 'email' => null]);
    [$ana, $marko, $vera] = CompetitionParticipant::factory()->for($application)
        ->sequence(['position' => 1, 'name' => 'Ana Petrova'], ['position' => 2, 'name' => 'Марко Марковски'], ['position' => 3, 'name' => 'Вера Илиева'])
        ->count(3)
        ->create();

    $this->actingAs(User::factory()->create())
        ->put(route('admin.competition-applications.update', $application), [
            'status' => 'accepted',
            'call_status' => 'confirmed',
            'brings_laptop' => true,
            'email' => 'tim@primer.com',
            'participants' => [
                ['id' => $marko->id, 'name' => 'Марко Марковски', 'email' => 'marko@primer.com', 'birth_year' => 2009, 'is_minor' => true, 'is_attending' => true, 'tshirt_size' => 'M'],
                ['id' => $ana->id, 'name' => 'Ана Петрова', 'email' => null, 'birth_year' => 2005, 'is_minor' => false, 'is_attending' => true, 'tshirt_size' => 'XS'],
                ['id' => null, 'name' => 'Нов Член', 'email' => 'nov@primer.com', 'birth_year' => null, 'is_minor' => null, 'is_attending' => null, 'tshirt_size' => null],
            ],
        ])
        ->assertRedirect(route('admin.competition-applications.edit', $application))
        ->assertSessionHasNoErrors();

    expect($application->fresh())
        ->call_status->toBe(CompetitionCallStatus::Confirmed)
        ->called_at->toDateTimeString()->toBe('2026-12-18 10:00:00')
        ->email->toBe('tim@primer.com')
        ->brings_laptop->toBeTrue()
        ->and($application->participants()->get()->map->only(['position', 'name', 'email', 'birth_year', 'is_minor', 'is_attending', 'tshirt_size'])->all())
        ->toBe([
            ['position' => 1, 'name' => 'Марко Марковски', 'email' => 'marko@primer.com', 'birth_year' => 2009, 'is_minor' => true, 'is_attending' => true, 'tshirt_size' => TshirtSize::M],
            ['position' => 2, 'name' => 'Ана Петрова', 'email' => null, 'birth_year' => 2005, 'is_minor' => false, 'is_attending' => true, 'tshirt_size' => TshirtSize::Xs],
            ['position' => 3, 'name' => 'Нов Член', 'email' => 'nov@primer.com', 'birth_year' => null, 'is_minor' => null, 'is_attending' => null, 'tshirt_size' => null],
        ]);

    $this->assertModelMissing($vera);
    expect($marko->fresh()->position)->toBe(1)->and($ana->fresh()->name)->toBe('Ана Петрова');
});

it('keeps the first call time when the call is saved again', function () {
    $application = CompetitionApplication::factory()->create([
        'call_status' => CompetitionCallStatus::NoAnswer,
        'called_at' => Date::parse('2026-12-18 09:00:00'),
    ]);

    $this->actingAs(User::factory()->create())
        ->put(route('admin.competition-applications.update', $application), ['status' => 'new', 'call_status' => 'no_answer', 'notes' => 'Пак']);

    expect($application->fresh()->called_at->toDateTimeString())->toBe('2026-12-18 09:00:00');
});

it('leaves the members alone when only the status and notes are saved', function () {
    $application = CompetitionApplication::factory()->create();
    $participant = CompetitionParticipant::factory()->for($application)->create(['name' => 'Ана Петрова']);

    $this->actingAs(User::factory()->create())
        ->put(route('admin.competition-applications.update', $application), ['status' => 'accepted', 'notes' => 'Јавено.'])
        ->assertSessionHasNoErrors();

    expect($application->participants()->sole())->id->toBe($participant->id)->name->toBe('Ана Петрова');
});

it('refuses a member of another team', function () {
    $application = CompetitionApplication::factory()->create();
    $own = CompetitionParticipant::factory()->for($application)->create(['name' => 'Ана Петрова']);
    $other = CompetitionParticipant::factory()->create(['name' => 'Туѓ Член']);

    $this->actingAs(User::factory()->create())
        ->put(route('admin.competition-applications.update', $application), [
            'status' => 'new',
            'participants' => [['id' => $other->id, 'name' => 'Променето']],
        ])
        ->assertSessionHasErrors(['participants.0.id' => 'Овој член не е од овој тим.']);

    expect($own->fresh()->name)->toBe('Ана Петрова')
        ->and($other->fresh()->name)->toBe('Туѓ Член');
});

it('asks for a name, a real e-mail, a real year of birth and a size from the list', function () {
    $application = CompetitionApplication::factory()->create();

    $this->actingAs(User::factory()->create())
        ->put(route('admin.competition-applications.update', $application), [
            'status' => 'new',
            'participants' => [['name' => '', 'email' => 'not-an-email', 'birth_year' => 1985, 'tshirt_size' => 'XXXL']],
        ])
        ->assertSessionHasErrors([
            'participants.0.name' => 'Напишете име и презиме.',
            'participants.0.email' => 'Проверете ја е-поштата.',
            'participants.0.birth_year' => 'Годиштето треба да е меѓу 1990 и 2020.',
            'participants.0.tshirt_size' => 'Изберете големина од листата.',
        ]);
});

it('shows how the calls to the accepted teams are going', function () {
    $called = CompetitionApplication::factory()->create([
        'team_name' => 'Осогово',
        'status' => CompetitionApplicationStatus::Accepted,
        'call_status' => CompetitionCallStatus::Confirmed,
        'brings_laptop' => true,
    ]);
    CompetitionParticipant::factory()->for($called)->count(3)->sequence(
        ['is_attending' => true, 'is_minor' => true, 'tshirt_size' => 'M'],
        ['is_attending' => false, 'is_minor' => true, 'tshirt_size' => 'L'],
        ['is_attending' => null, 'tshirt_size' => 'M'],
    )->create();
    CompetitionApplication::factory()->create(['status' => CompetitionApplicationStatus::Accepted, 'brings_laptop' => false]);
    CompetitionApplication::factory()->create(['status' => CompetitionApplicationStatus::Accepted, 'call_status' => CompetitionCallStatus::NoAnswer]);
    CompetitionApplication::factory()->create(['status' => CompetitionApplicationStatus::Accepted, 'call_status' => CompetitionCallStatus::MessageSent]);
    CompetitionApplication::factory()->create(['status' => CompetitionApplicationStatus::Accepted, 'call_status' => CompetitionCallStatus::Declined]);
    CompetitionApplication::factory()->create(['status' => CompetitionApplicationStatus::Rejected, 'call_status' => CompetitionCallStatus::Declined]);
    $rejected = CompetitionApplication::factory()->create([
        'status' => CompetitionApplicationStatus::Rejected,
        'call_status' => CompetitionCallStatus::Confirmed,
        'brings_laptop' => true,
    ]);
    CompetitionParticipant::factory()->for($rejected)->create(['is_attending' => true, 'tshirt_size' => 'S']);

    $this->actingAs(User::factory()->create())
        ->get(route('admin.competition-applications.index', ['search' => 'Осогово']))
        ->assertInertia(fn (Assert $page) => $page
            ->where('calls', [
                'teams' => 5,
                'called' => 4,
                'confirmed' => 1,
                'noAnswer' => 2,
                'messageSent' => 1,
                'declined' => 1,
                'attending' => 1,
                'minors' => 1,
                'laptops' => 1,
                'withoutLaptop' => 1,
                'tshirts' => ['XS' => 0, 'S' => 0, 'M' => 2, 'L' => 0, 'XL' => 0, 'XXL' => 0],
            ])
            ->has('callStatuses', 5)
            ->where('competitionApplications.data.0.participants_count', 3)
            ->where('competitionApplications.data.0.attending_count', 1));
});

it('points to the next accepted team still to call', function () {
    $current = CompetitionApplication::factory()->create(['status' => CompetitionApplicationStatus::Accepted]);
    CompetitionApplication::factory()->create(['status' => CompetitionApplicationStatus::Accepted, 'call_status' => CompetitionCallStatus::Confirmed]);
    CompetitionApplication::factory()->create(['status' => CompetitionApplicationStatus::Rejected]);
    $next = CompetitionApplication::factory()->create(['status' => CompetitionApplicationStatus::Accepted]);

    $this->actingAs(User::factory()->create())
        ->get(route('admin.competition-applications.edit', $current))
        ->assertInertia(fn (Assert $page) => $page
            ->where('nextToCall', $next->id)
            ->where('tshirtSizes', ['XS', 'S', 'M', 'L', 'XL', 'XXL'])
            ->where('minorFromYear', 2009));
});
