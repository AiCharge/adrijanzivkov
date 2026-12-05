<?php

namespace App\Http\Controllers;

use Symfony\Component\HttpFoundation\BinaryFileResponse;

class SupporterPresentationController extends Controller
{
    /**
     * The presentation for supporters, at the address already sent in emails.
     *
     * It is served from here and not as a static file, because the CDN keeps static files for a year
     * and would hold on to an old version after every update. Five minutes is short enough for changes to show.
     */
    public function __invoke(): BinaryFileResponse
    {
        return response()->file(resource_path('documents/vo-cest-na-adrijan.pdf'), [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'inline; filename="Vo cest na Adrijan.pdf"',
            'Cache-Control' => 'public, max-age=300',
        ]);
    }
}
