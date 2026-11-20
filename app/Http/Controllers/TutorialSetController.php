<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreTutorialSetRequest;
use App\Http\Requests\UpdateTutorialSetRequest;
use App\Models\TutorialSet;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class TutorialSetController extends Controller
{
    public function index(Request $request): Response
    {
        return $this->renderIndex($request);
    }

    private function renderIndex(Request $request, ?TutorialSet $selectedItem = null): Response
    {
        $filters = $request->validate(['search' => ['nullable', 'string', 'max:100'], 'sort' => ['nullable', 'in:title,created_at,updated_at'], 'direction' => ['nullable', 'in:asc,desc']]);
        $items = $request->user()->tutorialSets()
            ->when($filters['search'] ?? null, fn ($query, $search) => $query->where(fn ($query) => $query->where('title', 'like', "%{$search}%")->orWhere('description', 'like', "%{$search}%")->orWhere('category', 'like', "%{$search}%")))
            ->orderBy($filters['sort'] ?? 'created_at', $filters['direction'] ?? 'desc')->paginate(10)->withQueryString();

        return Inertia::render('Library/Index', [
            'module' => 'tutorial-sets',
            'title' => 'Tutorial Set',
            'items' => $items,
            'filters' => ['search' => $filters['search'] ?? '', 'sort' => $filters['sort'] ?? 'created_at', 'direction' => $filters['direction'] ?? 'desc'],
            'selectedItem' => $selectedItem,
        ]);
    }

    public function show(Request $request, int $tutorial_set): Response
    {
        $selectedItem = $request->user()->tutorialSets()->findOrFail($tutorial_set);

        return $this->renderIndex($request, $selectedItem);
    }

    public function store(StoreTutorialSetRequest $request): RedirectResponse
    {
        $request->user()->tutorialSets()->create($request->validated());

        return redirect()->route('tutorial-sets.index')->with('success', 'Tutorial berhasil ditambahkan.');
    }

    public function update(UpdateTutorialSetRequest $request, int $tutorial_set): RedirectResponse
    {
        $request->user()->tutorialSets()->findOrFail($tutorial_set)->update($request->validated());

        return redirect()->route('tutorial-sets.index')->with('success', 'Tutorial berhasil diperbarui.');
    }

    public function destroy(Request $request, int $tutorial_set): RedirectResponse
    {
        $request->user()->tutorialSets()->findOrFail($tutorial_set)->delete();

        return redirect()->route('tutorial-sets.index')->with('success', 'Tutorial berhasil dihapus.');
    }
}
