<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Inertia\Inertia;
use Inertia\Response;

class DatabaseController extends Controller
{
    public function __invoke(Request $request): Response
    {
        $connection = DB::connection();
        $connection->getPdo();
        $user = $request->user();
        $tables = [
            ['name' => 'posts', 'label' => 'Posts', 'count' => $user->posts()->count()],
            ['name' => 'ebooks', 'label' => 'Ebook', 'count' => $user->ebooks()->count()],
            ['name' => 'tutorial_sets', 'label' => 'Tutorial Set', 'count' => $user->tutorialSets()->count()],
        ];

        return Inertia::render('Database/Index', [
            'driver' => $connection->getDriverName(),
            'tables' => array_map(fn (array $table) => [
                ...$table,
                'available' => Schema::hasTable($table['name']),
            ], $tables),
        ]);
    }
}
