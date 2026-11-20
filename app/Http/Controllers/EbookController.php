<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreEbookRequest;
use App\Http\Requests\UpdateEbookRequest;
use App\Models\Ebook;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class EbookController extends Controller
{
    public function index(Request $request): Response
    {
        return $this->renderIndex($request);
    }

    private function renderIndex(Request $request, ?Ebook $selectedItem = null): Response
    {
        $filters = $request->validate(['search' => ['nullable', 'string', 'max:100'], 'sort' => ['nullable', 'in:title,created_at,updated_at'], 'direction' => ['nullable', 'in:asc,desc']]);
        $items = $request->user()->ebooks()
            ->when($filters['search'] ?? null, fn ($query, $search) => $query->where(fn ($query) => $query->where('title', 'like', "%{$search}%")->orWhere('description', 'like', "%{$search}%")->orWhere('category', 'like', "%{$search}%")))
            ->orderBy($filters['sort'] ?? 'created_at', $filters['direction'] ?? 'desc')->paginate(10)->withQueryString();

        return Inertia::render('Library/Index', [
            'module' => 'ebooks',
            'title' => 'Ebook',
            'items' => $items,
            'filters' => ['search' => $filters['search'] ?? '', 'sort' => $filters['sort'] ?? 'created_at', 'direction' => $filters['direction'] ?? 'desc'],
            'selectedItem' => $selectedItem,
        ]);
    }

    public function show(Request $request, int $ebook): Response
    {
        $selectedItem = $request->user()->ebooks()->findOrFail($ebook);

        return $this->renderIndex($request, $selectedItem);
    }

    public function store(StoreEbookRequest $request): RedirectResponse
    {
        $request->user()->ebooks()->create($request->validated());

        return redirect()->route('ebooks.index')->with('success', 'Ebook berhasil ditambahkan.');
    }

    public function update(UpdateEbookRequest $request, int $ebook): RedirectResponse
    {
        $request->user()->ebooks()->findOrFail($ebook)->update($request->validated());

        return redirect()->route('ebooks.index')->with('success', 'Ebook berhasil diperbarui.');
    }

    public function destroy(Request $request, int $ebook): RedirectResponse
    {
        $request->user()->ebooks()->findOrFail($ebook)->delete();

        return redirect()->route('ebooks.index')->with('success', 'Ebook berhasil dihapus.');
    }
}
