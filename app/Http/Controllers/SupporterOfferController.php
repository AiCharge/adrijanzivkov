<?php

namespace App\Http\Controllers;

use App\Enums\SupporterOfferInterest;
use App\Http\Requests\StoreSupporterOfferRequest;
use App\Models\SupporterOffer;
use Illuminate\Http\RedirectResponse;
use Inertia\Inertia;
use Inertia\Response;

class SupporterOfferController extends Controller
{
    public function create(): Response
    {
        return Inertia::render('SupporterOffer', [
            'interests' => SupporterOfferInterest::options(),
        ])->withViewData([
            'meta' => [
                'title' => 'Стани поддржувач',
                'description' => 'Поддржете го натпреварот за млади „Сподели идеја, изгради бизнис“ и пакетчињата за децата, во чест на Адријан Живков. Плаќате директно на фирмата или на победниците.',
                'image' => url('/images/meta/natprevar.jpg'),
            ],
        ]);
    }

    public function store(StoreSupporterOfferRequest $request): RedirectResponse
    {
        SupporterOffer::create($request->safe()->except(['agreed']));

        return redirect()->route('supporter-offers.create')
            ->with('success', 'Ви благодариме. Ќе Ве контактираме наскоро.');
    }
}
