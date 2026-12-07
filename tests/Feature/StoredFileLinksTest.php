<?php

use App\Models\DonationNeed;
use App\Models\News;
use App\Models\User;
use Inertia\Testing\AssertableInertia as Assert;

beforeEach(function () {
    config([
        'filesystems.default' => 'files',
        'filesystems.disks.files' => ['driver' => 'local', 'root' => storage_path('framework/testing/files'), 'url' => 'https://files.example.com'],
    ]);
});

it('shows photos that still link to the old storage folder from where they are kept now', function () {
    $news = News::factory()->create([
        'content' => '<p>Текст за /storage/ во реченица.</p>'
            .'<img src="http://adrijanzivkov.org/storage/first.jpg">'
            .'<img src="https://adrijanzivkov.org/storage/second.jpg">'
            .'<img src="/storage/rich-content/third.jpg">'
            .'<img src="https://example.com/storage/other.jpg">',
    ]);

    $this->get(route('news.show', $news))
        ->assertSuccessful()
        ->assertInertia(fn (Assert $page) => $page->where('news.content',
            '<p>Текст за /storage/ во реченица.</p>'
            .'<img src="https://files.example.com/first.jpg">'
            .'<img src="https://files.example.com/second.jpg">'
            .'<img src="https://files.example.com/rich-content/third.jpg">'
            .'<img src="https://example.com/storage/other.jpg">'));
});

it('gives the admin editor the working links, so saving the post stores them', function () {
    $this->actingAs(User::factory()->create());
    $news = News::factory()->create(['content' => '<img src="http://adrijanzivkov.org/storage/first.jpg">']);

    $this->get(route('admin.news.edit', $news))
        ->assertInertia(fn (Assert $page) => $page->where('news.content', '<img src="https://files.example.com/first.jpg">'));
});

it('fixes old photo links in donation needs too', function () {
    $donationNeed = DonationNeed::factory()->create([
        'description' => '<img src="http://adrijanzivkov.org/storage/first.jpg">',
        'sticky_content' => '<img src="http://adrijanzivkov.org/storage/second.jpg">',
    ]);

    expect($donationNeed->fresh())
        ->description->toBe('<img src="https://files.example.com/first.jpg">')
        ->sticky_content->toBe('<img src="https://files.example.com/second.jpg">');
});
