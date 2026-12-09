<?php

it('serves the presentation at an address without .pdf, never cached without asking', function () {
    $response = $this->get('/vo-cest-na-adrijan');

    $response->assertSuccessful()
        ->assertHeader('Content-Type', 'application/pdf')
        ->assertHeaderMissing('Last-Modified');

    expect($response->headers->get('Cache-Control'))->toContain('no-cache')
        ->and($response->headers->get('Cache-Control'))->toContain('private')
        ->and($response->headers->get('Cache-Control'))->not->toContain('max-age')
        ->and($response->headers->get('ETag'))->not->toBeNull()
        ->and($response->baseResponse->getFile()->getPathname())->toBe(resource_path('documents/vo-cest-na-adrijan.pdf'));
});

it('forwards the .pdf address sent in emails to the presentation', function () {
    $this->get('/vo-cest-na-adrijan.pdf')->assertRedirect('/vo-cest-na-adrijan');
});

it('answers not modified when the browser already has this version', function () {
    $etag = $this->get('/vo-cest-na-adrijan')->headers->get('ETag');

    $this->get('/vo-cest-na-adrijan', ['If-None-Match' => $etag])->assertStatus(304);
});

it('sends the whole file again when the browser has an older version', function () {
    $this->get('/vo-cest-na-adrijan', [
        'If-None-Match' => '"an-older-version"',
        'If-Modified-Since' => 'Tue, 01 Jan 1980 00:00:01 GMT',
    ])->assertOk();
});
