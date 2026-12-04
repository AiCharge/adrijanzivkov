<?php

it('serves the presentation at the address sent in emails, cached only briefly so updates show', function () {
    $response = $this->get('/vo-cest-na-adrijan.pdf');

    $response->assertSuccessful()
        ->assertHeader('Content-Type', 'application/pdf');

    expect($response->headers->get('Cache-Control'))->toContain('max-age=300')
        ->and($response->headers->get('Cache-Control'))->not->toContain('immutable')
        ->and($response->baseResponse->getFile()->getPathname())->toBe(resource_path('documents/vo-cest-na-adrijan.pdf'));
});
