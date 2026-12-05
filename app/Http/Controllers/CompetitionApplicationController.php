<?php

namespace App\Http\Controllers;

use App\Enums\CompetitionApplicationStatus;
use App\Http\Requests\StoreCompetitionApplicationRequest;
use App\Models\CompetitionApplication;
use Illuminate\Http\RedirectResponse;
use Inertia\Inertia;
use Inertia\Response;

class CompetitionApplicationController extends Controller
{
    public function create(): Response
    {
        return Inertia::render('Competition', [
            'isOpen' => CompetitionApplication::isOpen(),
            'closesAt' => CompetitionApplication::closesAt()->toIso8601String(),
            'minMembers' => config('competition.min_members'),
            'maxMembers' => config('competition.max_members'),
            'teams' => CompetitionApplication::query()->whereNot('status', CompetitionApplicationStatus::Rejected)->count(),
        ])->withViewData([
            'meta' => [
                'title' => 'Сподели идеја, изгради бизнис',
                'description' => 'За младите од цела Македонија до 24 години: еден ден во Кочани со ментори, сцена за твојата идеја и 5.000 евра награди. Бесплатно, 22 декември. Пријави се до 17 декември.',
                'image' => url('/images/meta/natprevar.jpg'),
            ],
        ]);
    }

    public function store(StoreCompetitionApplicationRequest $request): RedirectResponse
    {
        CompetitionApplication::create([
            ...$request->safe()->except(['within_age', 'agreed']),
            'idea' => $request->validated('idea') ?? '',
        ]);

        return redirect()->route('competition-applications.create')
            ->with('success', 'Пријавата е примена.');
    }
}
