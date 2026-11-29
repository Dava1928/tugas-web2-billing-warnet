<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class OperatorController extends Controller
{
    /**
     * Menampilkan daftar akun operator dengan fitur pencarian dan jumlah sesi ditangani.
     */
    public function index(Request $request): View
    {
        $search = trim((string) $request->input('search', ''));

        $operators = User::query()
            ->where('role', 'operator')
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%")
                        ->orWhere('phone', 'like', "%{$search}%");
                });
            })
            ->withCount('operatedSessions')
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('operators.index', compact('operators', 'search'));
    }

    /**
     * Menampilkan formulir tambah akun operator baru.
     */
    public function create(): View
    {
        return view('operators.create');
    }

    /**
     * Menyimpan akun operator baru ke database.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate(
            [
                'name' => ['required', 'string', 'max:100'],
                'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
                'phone' => ['nullable', 'string', 'max:20'],
                'password' => ['required', 'string', 'min:8', 'confirmed'],
            ],
            [
                'name.required' => 'Nama lengkap operator wajib diisi.',
                'name.string' => 'Nama lengkap operator harus berupa teks.',
                'name.max' => 'Nama lengkap operator maksimal 100 karakter.',
                'email.required' => 'Alamat email wajib diisi.',
                'email.email' => 'Format alamat email tidak valid.',
                'email.max' => 'Alamat email maksimal 255 karakter.',
                'email.unique' => 'Alamat email sudah terdaftar oleh pengguna lain.',
                'phone.string' => 'Nomor telepon harus berupa teks.',
                'phone.max' => 'Nomor telepon maksimal 20 karakter.',
                'password.required' => 'Password wajib diisi.',
                'password.min' => 'Password minimal terdiri dari 8 karakter.',
                'password.confirmed' => 'Konfirmasi password tidak cocok.',
            ]
        );

        User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'] ?? null,
            'password' => Hash::make($validated['password']),
            'role' => 'operator',
        ]);

        return redirect()
            ->route('operators.index')
            ->with('success', 'Akun operator berhasil ditambahkan.');
    }

    /**
     * Menampilkan formulir edit akun operator.
     */
    public function edit(User $operator): View
    {
        abort_if($operator->role !== 'operator', 404);

        return view('operators.edit', compact('operator'));
    }

    /**
     * Memperbarui data akun operator.
     */
    public function update(Request $request, User $operator): RedirectResponse
    {
        abort_if($operator->role !== 'operator', 404);

        $validated = $request->validate(
            [
                'name' => ['required', 'string', 'max:100'],
                'email' => [
                    'required',
                    'string',
                    'email',
                    'max:255',
                    Rule::unique('users', 'email')->ignore($operator->id),
                ],
                'phone' => ['nullable', 'string', 'max:20'],
                'password' => ['nullable', 'string', 'min:8', 'confirmed'],
            ],
            [
                'name.required' => 'Nama lengkap operator wajib diisi.',
                'name.string' => 'Nama lengkap operator harus berupa teks.',
                'name.max' => 'Nama lengkap operator maksimal 100 karakter.',
                'email.required' => 'Alamat email wajib diisi.',
                'email.email' => 'Format alamat email tidak valid.',
                'email.max' => 'Alamat email maksimal 255 karakter.',
                'email.unique' => 'Alamat email sudah digunakan oleh pengguna lain.',
                'phone.string' => 'Nomor telepon harus berupa teks.',
                'phone.max' => 'Nomor telepon maksimal 20 karakter.',
                'password.min' => 'Password baru minimal terdiri dari 8 karakter.',
                'password.confirmed' => 'Konfirmasi password baru tidak cocok.',
            ]
        );

        $data = [
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'] ?? null,
        ];

        if ($request->filled('password')) {
            $data['password'] = Hash::make($validated['password']);
        }

        $operator->update($data);

        return redirect()
            ->route('operators.index')
            ->with('success', 'Data akun operator berhasil diperbarui.');
    }

    /**
     * Menghapus akun operator dengan proteksi ganda terhadap akun sendiri dan riwayat transaksi.
     */
    public function destroy(User $operator): RedirectResponse
    {
        if ($operator->role !== 'operator') {
            return redirect()
                ->route('operators.index')
                ->with('error', 'Penghapusan ditolak. Akun yang dipilih bukan merupakan akun operator.');
        }

        if ($operator->id === auth()->id()) {
            return redirect()
                ->route('operators.index')
                ->with('error', 'Anda tidak dapat menghapus akun Anda sendiri.');
        }

        if ($operator->operatedSessions()->exists()) {
            return redirect()
                ->route('operators.index')
                ->with('error', 'Akun operator tidak dapat dihapus karena sudah tercatat dalam riwayat transaksi billing.');
        }

        $operator->delete();

        return redirect()
            ->route('operators.index')
            ->with('success', 'Akun operator berhasil dihapus.');
    }
}
