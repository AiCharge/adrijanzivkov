<?php

namespace App\Http\Controllers;

use App\Models\News;
use Inertia\Inertia;
use Inertia\Response;

class AboutController extends Controller
{
    public function __invoke(): Response
    {
        return Inertia::render('About', [
            'actions' => News::latest()->take(5)->get(['id', 'title', 'slug', 'main_image', 'created_at']),
        ]);
    }
}
