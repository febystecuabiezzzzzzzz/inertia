<?php

namespace App\Http\Controllers;

use App\Http\Requests\StorePostRequest;
use App\Http\Requests\UpdatePostRequest;
use App\Models\Post;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class PostController extends Controller
{
    public function index(Request $request): Response
    {
        return $this->renderIndex($request);
    }

    private function renderIndex(Request $request, ?Post $selectedPost = null): Response
    {
        $filters = $request->validate([
            'search' => ['nullable', 'string', 'max:100'],
            'sort' => ['nullable', 'in:title,created_at,updated_at'],
            'direction' => ['nullable', 'in:asc,desc'],
        ]);

        $posts = $request->user()->posts()
            ->when($filters['search'] ?? null, fn ($query, $search) => $query->where(
                fn ($query) => $query->where('title', 'like', "%{$search}%")->orWhere('content', 'like', "%{$search}%")
            ))
            ->orderBy($filters['sort'] ?? 'created_at', $filters['direction'] ?? 'desc')
            ->paginate(10)
            ->withQueryString();

        return Inertia::render('Posts/Index', [
            'posts' => $posts,
            'filters' => ['search' => $filters['search'] ?? '', 'sort' => $filters['sort'] ?? 'created_at', 'direction' => $filters['direction'] ?? 'desc'],
            'selectedPost' => $selectedPost,
        ]);
    }

    public function show(Request $request, int $post): Response
    {
        $selectedPost = $request->user()->posts()->findOrFail($post);

        return $this->renderIndex($request, $selectedPost);
    }

    public function store(StorePostRequest $request): RedirectResponse
    {
        $request->user()->posts()->create($request->validated());

        return redirect()->route('posts.index')->with('success', 'Post berhasil ditambahkan.');
    }

    public function update(UpdatePostRequest $request, int $post): RedirectResponse
    {
        $request->user()->posts()->findOrFail($post)->update($request->validated());

        return redirect()->route('posts.index')->with('success', 'Post berhasil diperbarui.');
    }

    public function destroy(Request $request, int $post): RedirectResponse
    {
        $request->user()->posts()->findOrFail($post)->delete();

        return redirect()->route('posts.index')->with('success', 'Post berhasil dihapus.');
    }
}
