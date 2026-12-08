<?php

use App\Enums\CompetitionApplicationStatus;
use App\Models\CompetitionApplication;
use App\Models\News;
use Illuminate\Support\Facades\Date;
use Inertia\Testing\AssertableInertia as Assert;

it('counts the actions from the published news', function () {
    Date::setTestNow('2026-12-10 12:00:00');
    News::factory()->create(['created_at' => '2025-12-24 10:00:00']);
    News::factory()->count(2)->create();

    $this->get('/')
        ->assertSuccessful()
        ->assertInertia(fn (Assert $page) => $page
            ->where('actions.count', 3)
            ->where('actions.since', fn (string $since) => str_starts_with($since, '2025-12-24')));
});

it('mentions the competition with the teams that were not rejected', function () {
    Date::setTestNow(Date::parse('2026-12-10 12:00:00', 'Europe/Skopje'));
    CompetitionApplication::factory()->count(2)->create();
    CompetitionApplication::factory()->create(['status' => CompetitionApplicationStatus::Rejected]);

    $this->get('/')
        ->assertInertia(fn (Assert $page) => $page
            ->where('competition.isOpen', true)
            ->where('competition.teams', 2));
});

it('keeps mentioning the competition until the day ends at 18:30', function () {
    Date::setTestNow(Date::parse('2026-12-22 18:00:00', 'Europe/Skopje'));

    $this->get('/')->assertInertia(fn (Assert $page) => $page->whereNot('competition', null));
});

it('stops mentioning the competition once it has ended', function () {
    Date::setTestNow(Date::parse('2026-12-22 18:31:00', 'Europe/Skopje'));

    $this->get('/')->assertInertia(fn (Assert $page) => $page->where('competition', null));
});

it('shows the latest actions on the about page', function () {
    News::factory()->count(6)->create();

    $this->get('/about')->assertInertia(fn (Assert $page) => $page->component('About')->has('actions', 5));
});
