<?php

namespace App\Http\Controllers;

use App\Enums\CompetitionApplicationStatus;
use App\Models\CompetitionApplication;
use App\Models\DonationNeed;
use App\Models\News;
use Inertia\Inertia;
use Inertia\Response;

class HomeController extends Controller
{
    public function __invoke(): Response
    {
        return Inertia::render('Home', [
            'latestNews' => News::latest()->take(3)->get(),
            'actions' => [
                'count' => News::count(),
                'since' => News::oldest()->value('created_at'),
            ],
            'competition' => CompetitionApplication::hasEnded() ? null : [
                'isOpen' => CompetitionApplication::isOpen(),
                'closesAt' => CompetitionApplication::closesAt()->toIso8601String(),
                'teams' => CompetitionApplication::query()->whereNot('status', CompetitionApplicationStatus::Rejected)->count(),
            ],
            'donationNeeds' => DonationNeed::notArchived()->latest()->take(6)->get(),
        ])->withViewData([
            'meta' => [
                'title' => 'Почетна',
                'description' => 'Пријатели и семејство на Адријан Живков, во негова чест: помош за луѓе и семејства во потреба и натпревар за идеи на младите.',
                'image' => url('/images/meta/default.jpg'),
            ],
        ]);
    }
}
