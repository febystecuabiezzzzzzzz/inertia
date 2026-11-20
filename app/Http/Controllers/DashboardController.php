<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class DashboardController extends Controller
{
    public function __invoke(Request $request): Response
    {
        $user = $request->user();

        return Inertia::render('Dashboard', [
            'stats' => [
                'posts' => $user->posts()->count(),
                'ebooks' => $user->ebooks()->count(),
                'tutorials' => $user->tutorialSets()->count(),
            ],
            'recentPosts' => $user->posts()->latest()->limit(5)->get(['id', 'title', 'created_at']),
        ]);
    }
}
