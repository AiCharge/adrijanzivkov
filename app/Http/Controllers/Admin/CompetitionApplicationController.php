<?php

namespace App\Http\Controllers\Admin;

use App\Enums\CompetitionApplicationStatus;
use App\Enums\CompetitionCallStatus;
use App\Enums\TshirtSize;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UpdateCompetitionApplicationRequest;
use App\Models\CompetitionApplication;
use App\Models\CompetitionParticipant;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Date;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;
use Inertia\Response;

class CompetitionApplicationController extends Controller
{
    public function index(Request $request): Response
    {
        $search = $request->string('search')->trim()->value();
        $status = $request->enum('status', CompetitionApplicationStatus::class);

        $competitionApplications = CompetitionApplication::query()
            ->withCount(['participants', 'participants as attending_count' => fn (Builder $query) => $query->where('is_attending', true)])
            ->when($search !== '', fn (Builder $query) => $query->whereLike('team_name', "%{$search}%"))
            ->when($status, fn (Builder $query) => $query->where('status', $status))
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return Inertia::render('Admin/CompetitionApplications/Index', [
            'competitionApplications' => $competitionApplications,
            'statuses' => CompetitionApplicationStatus::options(),
            'callStatuses' => CompetitionCallStatus::options(),
            'counts' => [
                'all' => CompetitionApplication::count(),
                ...collect(CompetitionApplicationStatus::cases())->mapWithKeys(fn (CompetitionApplicationStatus $status): array => [
                    $status->value => CompetitionApplication::query()->where('status', $status)->count(),
                ]),
            ],
            'calls' => $this->callSummary(),
            'filters' => [
                'search' => $search,
                'status' => $status?->value ?? '',
            ],
        ]);
    }

    public function edit(CompetitionApplication $competitionApplication): Response
    {
        $minorFromYear = Date::parse(config('competition.ends_at'), config('competition.timezone'))->year - 17;

        return Inertia::render('Admin/CompetitionApplications/Edit', [
            'competitionApplication' => $competitionApplication->load('participants'),
            'statuses' => CompetitionApplicationStatus::options(),
            'callStatuses' => CompetitionCallStatus::options(),
            'tshirtSizes' => TshirtSize::values(),
            'minorFromYear' => $minorFromYear,
            'nextToCall' => CompetitionApplication::query()
                ->where('status', CompetitionApplicationStatus::Accepted)
                ->where('call_status', CompetitionCallStatus::NotCalled)
                ->whereKeyNot($competitionApplication->getKey())
                ->orderBy('id')
                ->value('id'),
        ]);
    }

    public function update(UpdateCompetitionApplicationRequest $request, CompetitionApplication $competitionApplication): RedirectResponse
    {
        DB::transaction(function () use ($request, $competitionApplication): void {
            $competitionApplication->fill($request->safe()->except('participants'));

            if ($competitionApplication->isDirty('call_status') && $competitionApplication->call_status !== CompetitionCallStatus::NotCalled) {
                $competitionApplication->called_at = Date::now();
            }

            $competitionApplication->save();

            if ($request->has('participants')) {
                $this->syncParticipants($competitionApplication, $request->validated('participants'));
            }
        });

        return redirect()->route('admin.competition-applications.edit', $competitionApplication)
            ->with('success', 'Пријавата е зачувана.');
    }

    /**
     * Saves the members in the order they were listed: changed rows are updated, new rows added and rows left out removed.
     *
     * @param  list<array{id?: int|null, name: string, email?: string|null, birth_year?: int|null, is_minor?: bool|null, is_attending?: bool|null, tshirt_size?: string|null}>  $participants
     */
    private function syncParticipants(CompetitionApplication $competitionApplication, array $participants): void
    {
        $keptIds = collect($participants)->values()->map(function (array $participant, int $index) use ($competitionApplication): int {
            $attributes = [
                'position' => $index + 1,
                'name' => $participant['name'],
                'email' => $participant['email'] ?? null,
                'birth_year' => $participant['birth_year'] ?? null,
                'is_minor' => $participant['is_minor'] ?? null,
                'is_attending' => $participant['is_attending'] ?? null,
                'tshirt_size' => $participant['tshirt_size'] ?? null,
            ];

            if (isset($participant['id'])) {
                $competitionApplication->participants()->findOrFail($participant['id'])->update($attributes);

                return $participant['id'];
            }

            return $competitionApplication->participants()->create($attributes)->id;
        });

        $competitionApplication->participants()->reorder()->whereKeyNot($keptIds->all())->delete();
    }

    /**
     * How the calls to the accepted teams are going, for the numbers above the list.
     *
     * Members who said they won't come are left out of the minors and the t-shirts; members not asked yet still count.
     * Teams that don't answer include the ones we already sent a message to, since we haven't reached them either.
     *
     * @return array{teams: int, called: int, confirmed: int, noAnswer: int, messageSent: int, declined: int, attending: int, minors: int, laptops: int, withoutLaptop: int, tshirts: array<string, int>}
     */
    private function callSummary(): array
    {
        $accepted = CompetitionApplication::query()->where('status', CompetitionApplicationStatus::Accepted);
        $acceptedParticipants = CompetitionParticipant::query()
            ->whereHas('competitionApplication', fn (Builder $query) => $query->where('status', CompetitionApplicationStatus::Accepted));
        $comingParticipants = (clone $acceptedParticipants)->where(fn (Builder $query) => $query->whereNull('is_attending')->orWhere('is_attending', true));

        return [
            'teams' => (clone $accepted)->count(),
            'called' => (clone $accepted)->where('call_status', '!=', CompetitionCallStatus::NotCalled)->count(),
            'confirmed' => (clone $accepted)->where('call_status', CompetitionCallStatus::Confirmed)->count(),
            'noAnswer' => (clone $accepted)->whereIn('call_status', [CompetitionCallStatus::NoAnswer, CompetitionCallStatus::MessageSent])->count(),
            'messageSent' => (clone $accepted)->where('call_status', CompetitionCallStatus::MessageSent)->count(),
            'declined' => (clone $accepted)->where('call_status', CompetitionCallStatus::Declined)->count(),
            'attending' => (clone $acceptedParticipants)->where('is_attending', true)->count(),
            'minors' => (clone $comingParticipants)->where('is_minor', true)->count(),
            'laptops' => (clone $accepted)->where('brings_laptop', true)->count(),
            'withoutLaptop' => (clone $accepted)->where('brings_laptop', false)->count(),
            'tshirts' => collect(TshirtSize::values())->mapWithKeys(fn (string $size): array => [
                $size => (clone $comingParticipants)->where('tshirt_size', $size)->count(),
            ])->all(),
        ];
    }
}
