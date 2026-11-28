<?php

namespace App\Http\Controllers;

use App\Http\Requests\StorePcCategoryRequest;
use App\Http\Requests\UpdatePcCategoryRequest;
use App\Models\PcCategory;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class PcCategoryController extends Controller
{
    public function index(): View
    {
        $categories = PcCategory::withCount(['computers', 'billingPackages'])
            ->latest()
            ->paginate(10);

        return view('pc-categories.index', compact('categories'));
    }

    public function create(): View
    {
        return view('pc-categories.create');
    }

    public function store(StorePcCategoryRequest $request): RedirectResponse
    {
        PcCategory::create($request->validated());

        return redirect()
            ->route('pc-categories.index')
            ->with('success', 'Kategori PC berhasil ditambahkan.');
    }

    public function edit(PcCategory $pcCategory): View
    {
        return view('pc-categories.edit', compact('pcCategory'));
    }

    public function update(UpdatePcCategoryRequest $request, PcCategory $pcCategory): RedirectResponse
    {
        $pcCategory->update($request->validated());

        return redirect()
            ->route('pc-categories.index')
            ->with('success', 'Kategori PC berhasil diperbarui.');
    }

    public function destroy(PcCategory $pcCategory): RedirectResponse
    {
        if ($pcCategory->computers()->exists() || $pcCategory->billingPackages()->exists()) {
            return redirect()
                ->route('pc-categories.index')
                ->with('error', 'Kategori tidak dapat dihapus karena masih digunakan oleh Unit PC atau Paket Billing.');
        }

        $pcCategory->delete();

        return redirect()
            ->route('pc-categories.index')
            ->with('success', 'Kategori PC berhasil dihapus.');
    }
}
