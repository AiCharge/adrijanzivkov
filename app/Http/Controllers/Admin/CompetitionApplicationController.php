<?php

namespace App\Http\Controllers\Admin;

use App\Enums\CompetitionApplicationStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UpdateCompetitionApplicationRequest;
use App\Models\CompetitionApplication;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class CompetitionApplicationController extends Controller
{
    public function index(Request $request): Response
    {
        $search = $request->string('search')->trim()->value();
        $status = $request->enum('status', CompetitionApplicationStatus::class);

        $competitionApplications = CompetitionApplication::query()
            ->when($search !== '', fn (Builder $query) => $query->whereLike('team_name', "%{$search}%"))
            ->when($status, fn (Builder $query) => $query->where('status', $status))
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return Inertia::render('Admin/CompetitionApplications/Index', [
            'competitionApplications' => $competitionApplications,
            'statuses' => CompetitionApplicationStatus::options(),
            'counts' => [
                'all' => CompetitionApplication::count(),
                ...collect(CompetitionApplicationStatus::cases())->mapWithKeys(fn (CompetitionApplicationStatus $status): array => [
                    $status->value => CompetitionApplication::query()->where('status', $status)->count(),
                ]),
            ],
            'filters' => [
                'search' => $search,
                'status' => $status?->value ?? '',
            ],
        ]);
    }

    public function edit(CompetitionApplication $competitionApplication): Response
    {
        return Inertia::render('Admin/CompetitionApplications/Edit', [
            'competitionApplication' => $competitionApplication,
            'statuses' => CompetitionApplicationStatus::options(),
        ]);
    }

    public function update(UpdateCompetitionApplicationRequest $request, CompetitionApplication $competitionApplication): RedirectResponse
    {
        $competitionApplication->update($request->validated());

        return redirect()->route('admin.competition-applications.edit', $competitionApplication)
            ->with('success', 'Пријавата е зачувана.');
    }
}
