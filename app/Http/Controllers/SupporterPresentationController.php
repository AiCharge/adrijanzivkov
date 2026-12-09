<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class SupporterPresentationController extends Controller
{
    /**
     * The presentation for supporters, at the address already sent in emails.
     *
     * The CDN stretches any public cache time to four hours, so after an update people kept seeing the old file.
     * It is sent as private and no-cache instead, so the browser asks every time and gets a short 304 while
     * the file is the same. The ETag comes from the file contents. There is no Last-Modified, because every
     * deploy stamps the same date on all files, and an old copy would then look current.
     */
    public function __invoke(Request $request): BinaryFileResponse
    {
        $response = new BinaryFileResponse(
            resource_path('documents/vo-cest-na-adrijan.pdf'),
            headers: [
                'Content-Type' => 'application/pdf',
                'Content-Disposition' => 'inline; filename="Vo cest na Adrijan.pdf"',
                'Cache-Control' => 'no-cache, private',
            ],
            public: false,
            autoEtag: true,
            autoLastModified: false,
        );

        $response->isNotModified($request);

        return $response;
    }
}
