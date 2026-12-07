<?php

namespace App\Http\Controllers\Admin;

use App\Enums\SupporterOfferInterest;
use App\Enums\SupporterOfferStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UpdateSupporterOfferRequest;
use App\Models\SupporterOffer;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class SupporterOfferController extends Controller
{
    public function index(Request $request): Response
    {
        $search = $request->string('search')->trim()->value();
        $status = $request->enum('status', SupporterOfferStatus::class);

        $supporterOffers = SupporterOffer::query()
            ->when($search !== '', fn (Builder $query) => $query->whereLike('name', "%{$search}%"))
            ->when($status, fn (Builder $query) => $query->where('status', $status))
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return Inertia::render('Admin/SupporterOffers/Index', [
            'supporterOffers' => $supporterOffers,
            'statuses' => SupporterOfferStatus::options(),
            'interests' => SupporterOfferInterest::options(),
            'counts' => [
                'all' => SupporterOffer::count(),
                ...collect(SupporterOfferStatus::cases())->mapWithKeys(fn (SupporterOfferStatus $status): array => [
                    $status->value => SupporterOffer::query()->where('status', $status)->count(),
                ]),
            ],
            'filters' => [
                'search' => $search,
                'status' => $status?->value ?? '',
            ],
        ]);
    }

    public function edit(SupporterOffer $supporterOffer): Response
    {
        return Inertia::render('Admin/SupporterOffers/Edit', [
            'supporterOffer' => $supporterOffer,
            'statuses' => SupporterOfferStatus::options(),
            'interests' => SupporterOfferInterest::options(),
        ]);
    }

    public function update(UpdateSupporterOfferRequest $request, SupporterOffer $supporterOffer): RedirectResponse
    {
        $supporterOffer->update($request->validated());

        return redirect()->route('admin.supporter-offers.edit', $supporterOffer)
            ->with('success', 'Понудата е зачувана.');
    }
}
