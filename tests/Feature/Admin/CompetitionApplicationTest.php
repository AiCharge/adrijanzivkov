<?php

use App\Enums\CompetitionApplicationStatus;
use App\Models\CompetitionApplication;
use App\Models\User;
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
