<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreFnbItemRequest;
use App\Http\Requests\UpdateFnbItemRequest;
use App\Models\FnbItem;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class FnbItemController extends Controller
{
    public function index(Request $request): View
    {
        $query = FnbItem::query();

        if ($request->filled('search')) {
            $query->where('name', 'like', '%' . $request->input('search') . '%');
        }

        if ($request->filled('category')) {
            $query->where('category', $request->input('category'));
        }

        if ($request->boolean('low_stock')) {
            $query->where('stock', '<=', 5);
        }

        $items = $query
            ->orderBy('category', 'asc')
            ->orderBy('name', 'asc')
            ->paginate(10)
            ->withQueryString();

        $lowStockCount = FnbItem::where('stock', '<=', 5)->count();

        return view('fnb-items.index', compact('items', 'lowStockCount'));
    }

    public function create(): View
    {
        return view('fnb-items.create');
    }

    public function store(StoreFnbItemRequest $request): RedirectResponse
    {
        FnbItem::create($request->validated());

        return redirect()
            ->route('fnb-items.index')
            ->with('success', 'Menu F&B berhasil ditambahkan.');
    }

    public function edit(FnbItem $fnbItem): View
    {
        return view('fnb-items.edit', compact('fnbItem'));
    }

    public function update(UpdateFnbItemRequest $request, FnbItem $fnbItem): RedirectResponse
    {
        $fnbItem->update($request->validated());

        return redirect()
            ->route('fnb-items.index')
            ->with('success', 'Menu F&B berhasil diperbarui.');
    }

    public function destroy(FnbItem $fnbItem): RedirectResponse
    {
        if ($fnbItem->sessionFnbOrders()->exists()) {
            return redirect()
                ->route('fnb-items.index')
                ->with('error', 'Menu F&B tidak dapat dihapus karena sudah tercatat dalam riwayat transaksi pesanan.');
        }

        $fnbItem->delete();

        return redirect()
            ->route('fnb-items.index')
            ->with('success', 'Menu F&B berhasil dihapus.');
    }
}
