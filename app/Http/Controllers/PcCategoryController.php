<?php

namespace App\Http\Controllers;

use App\Http\Requests\StorePcCategoryRequest;
use App\Http\Requests\UpdatePcCategoryRequest;
use App\Models\PcCategory;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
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
        $validated = $request->validated();

        DB::transaction(function () use ($validated, $pcCategory) {
            $lockedCategory = PcCategory::query()
                ->whereKey($pcCategory->getKey())
                ->lockForUpdate()
                ->firstOrFail();

            $regularRateChanged = (int) $validated['hourly_rate'] !== (int) $lockedCategory->hourly_rate;
            $memberRateProvided = array_key_exists('member_hourly_rate', $validated);
            $newMemberRate = $memberRateProvided
                ? (int) $validated['member_hourly_rate']
                : null;
            $currentMemberRate = $lockedCategory->member_hourly_rate === null
                ? null
                : (int) $lockedCategory->member_hourly_rate;
            $memberRateChanged = $memberRateProvided && $newMemberRate !== $currentMemberRate;

            if (
                ($regularRateChanged || $memberRateChanged)
                && $lockedCategory->computers()->whereHas('activeSession')->exists()
            ) {
                $errors = [];

                if ($regularRateChanged) {
                    $errors['hourly_rate'] = 'Tarif tidak dapat diubah selama kategori ini masih memiliki sesi aktif.';
                }

                if ($memberRateChanged) {
                    $errors['member_hourly_rate'] = 'Tarif tidak dapat diubah selama kategori ini masih memiliki sesi aktif.';
                }

                throw ValidationException::withMessages($errors);
            }

            $lockedCategory->update($validated);
        });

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
