<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreComputerRequest;
use App\Http\Requests\UpdateComputerRequest;
use App\Models\Computer;
use App\Models\PcCategory;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ComputerController extends Controller
{
    public function index(Request $request): View
    {
        $query = Computer::with('category');

        if ($request->filled('category')) {
            $query->where('pc_category_id', $request->input('category'));
        }

        if ($request->filled('status')) {
            $query->where('status', $request->input('status'));
        }

        $computers = $query
            ->orderBy('pc_number', 'asc')
            ->paginate(10)
            ->withQueryString();

        $categories = PcCategory::orderBy('name')->get();

        return view('computers.index', compact('computers', 'categories'));
    }

    public function create(): View
    {
        $categories = PcCategory::orderBy('name')->get();

        return view('computers.create', compact('categories'));
    }

    public function store(StoreComputerRequest $request): RedirectResponse
    {
        Computer::create($request->validated());

        return redirect()
            ->route('computers.index')
            ->with('success', 'Unit PC berhasil ditambahkan.');
    }

    public function edit(Computer $computer): View
    {
        $categories = PcCategory::orderBy('name')->get();

        return view('computers.edit', compact('computer', 'categories'));
    }

    public function update(UpdateComputerRequest $request, Computer $computer): RedirectResponse
    {
        if ($computer->status === 'in_use') {
            $computer->update($request->safe()->only(['pc_number', 'specs']));
        } else {
            $data = $request->validated();

            if (empty($data['status'])) {
                unset($data['status']);
            }

            $computer->update($data);
        }

        return redirect()
            ->route('computers.index')
            ->with('success', 'Unit PC berhasil diperbarui.');
    }

    public function destroy(Computer $computer): RedirectResponse
    {
        if ($computer->status === 'in_use' || $computer->billingSessions()->exists()) {
            return redirect()
                ->route('computers.index')
                ->with('error', 'Unit PC tidak dapat dihapus karena sedang digunakan atau memiliki riwayat transaksi billing.');
        }

        $computer->delete();

        return redirect()
            ->route('computers.index')
            ->with('success', 'Unit PC berhasil dihapus.');
    }
}
