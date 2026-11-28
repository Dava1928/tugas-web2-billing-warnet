<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreBillingPackageRequest;
use App\Http\Requests\UpdateBillingPackageRequest;
use App\Models\BillingPackage;
use App\Models\PcCategory;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BillingPackageController extends Controller
{
    public function index(Request $request): View
    {
        $query = BillingPackage::with('category');

        if ($request->filled('category')) {
            $query->where('pc_category_id', $request->input('category'));
        }

        if ($request->filled('status')) {
            if ($request->input('status') === 'active') {
                $query->where('is_active', 1);
            } elseif ($request->input('status') === 'inactive') {
                $query->where('is_active', 0);
            }
        }

        $packages = $query
            ->orderBy('pc_category_id', 'asc')
            ->orderBy('duration_minutes', 'asc')
            ->paginate(10)
            ->withQueryString();

        $categories = PcCategory::orderBy('name')->get();

        return view('billing-packages.index', compact('packages', 'categories'));
    }

    public function create(): View
    {
        $categories = PcCategory::orderBy('name')->get();

        return view('billing-packages.create', compact('categories'));
    }

    public function store(StoreBillingPackageRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['is_active'] = $request->boolean('is_active');

        BillingPackage::create($data);

        return redirect()
            ->route('billing-packages.index')
            ->with('success', 'Paket billing berhasil ditambahkan.');
    }

    public function edit(BillingPackage $billingPackage): View
    {
        $categories = PcCategory::orderBy('name')->get();

        return view('billing-packages.edit', compact('billingPackage', 'categories'));
    }

    public function update(UpdateBillingPackageRequest $request, BillingPackage $billingPackage): RedirectResponse
    {
        $data = $request->validated();
        $data['is_active'] = $request->boolean('is_active');

        $billingPackage->update($data);

        return redirect()
            ->route('billing-packages.index')
            ->with('success', 'Paket billing berhasil diperbarui.');
    }

    public function toggleStatus(BillingPackage $billingPackage): RedirectResponse
    {
        $billingPackage->is_active = ! $billingPackage->is_active;
        $billingPackage->save();

        return redirect()
            ->route('billing-packages.index')
            ->with('success', 'Status paket billing berhasil diperbarui.');
    }

    public function destroy(BillingPackage $billingPackage): RedirectResponse
    {
        if ($billingPackage->billingSessions()->exists()) {
            return redirect()
                ->route('billing-packages.index')
                ->with('error', 'Paket billing tidak dapat dihapus karena sudah tercatat dalam riwayat transaksi. Nonaktifkan paket jika tidak lagi ditawarkan.');
        }

        $billingPackage->delete();

        return redirect()
            ->route('billing-packages.index')
            ->with('success', 'Paket billing berhasil dihapus.');
    }
}
