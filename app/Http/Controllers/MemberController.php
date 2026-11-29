<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class MemberController extends Controller
{
    /**
     * Menampilkan daftar member dengan fitur pencarian dan jumlah sesi bermain.
     */
    public function index(Request $request): View
    {
        $search = trim((string) $request->input('search', ''));

        $members = User::query()
            ->where('role', 'member')
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%")
                        ->orWhere('phone', 'like', "%{$search}%");
                });
            })
            ->withCount('memberSessions')
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('members.index', compact('members', 'search'));
    }

    /**
     * Menampilkan formulir pendaftaran member baru oleh Admin/Operator.
     */
    public function create(): View
    {
        return view('members.create');
    }

    /**
     * Menyimpan data member baru ke database.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate(
            [
                'name' => ['required', 'string', 'max:100'],
                'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
                'phone' => ['required', 'string', 'max:20', 'unique:users,phone'],
                'password' => ['required', 'string', 'min:8', 'confirmed'],
            ],
            [
                'name.required' => 'Nama lengkap member wajib diisi.',
                'name.string' => 'Nama lengkap member harus berupa teks.',
                'name.max' => 'Nama lengkap member maksimal 100 karakter.',
                'email.required' => 'Alamat email wajib diisi.',
                'email.email' => 'Format alamat email tidak valid.',
                'email.max' => 'Alamat email maksimal 255 karakter.',
                'email.unique' => 'Alamat email sudah terdaftar.',
                'phone.required' => 'Nomor telepon/WhatsApp wajib diisi.',
                'phone.string' => 'Nomor telepon harus berupa teks.',
                'phone.max' => 'Nomor telepon maksimal 20 karakter.',
                'phone.unique' => 'Nomor telepon sudah digunakan oleh akun lain.',
                'password.required' => 'Password wajib diisi.',
                'password.min' => 'Password minimal terdiri dari 8 karakter.',
                'password.confirmed' => 'Konfirmasi password tidak cocok.',
            ]
        );

        User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'],
            'password' => Hash::make($validated['password']),
            'role' => 'member',
        ]);

        return redirect()
            ->route('members.index')
            ->with('success', 'Akun member baru berhasil didaftarkan.');
    }

    /**
     * Menampilkan formulir edit data member.
     */
    public function edit(User $member): View
    {
        abort_if($member->role !== 'member', 404);

        return view('members.edit', compact('member'));
    }

    /**
     * Memperbarui data member.
     */
    public function update(Request $request, User $member): RedirectResponse
    {
        abort_if($member->role !== 'member', 404);

        $validated = $request->validate(
            [
                'name' => ['required', 'string', 'max:100'],
                'email' => [
                    'required',
                    'string',
                    'email',
                    'max:255',
                    Rule::unique('users', 'email')->ignore($member->id),
                ],
                'phone' => [
                    'required',
                    'string',
                    'max:20',
                    Rule::unique('users', 'phone')->ignore($member->id),
                ],
                'password' => ['nullable', 'string', 'min:8', 'confirmed'],
            ],
            [
                'name.required' => 'Nama lengkap member wajib diisi.',
                'name.string' => 'Nama lengkap member harus berupa teks.',
                'name.max' => 'Nama lengkap member maksimal 100 karakter.',
                'email.required' => 'Alamat email wajib diisi.',
                'email.email' => 'Format alamat email tidak valid.',
                'email.max' => 'Alamat email maksimal 255 karakter.',
                'email.unique' => 'Alamat email sudah digunakan oleh akun lain.',
                'phone.required' => 'Nomor telepon/WhatsApp wajib diisi.',
                'phone.string' => 'Nomor telepon harus berupa teks.',
                'phone.max' => 'Nomor telepon maksimal 20 karakter.',
                'phone.unique' => 'Nomor telepon sudah digunakan oleh akun lain.',
                'password.min' => 'Password baru minimal terdiri dari 8 karakter.',
                'password.confirmed' => 'Konfirmasi password baru tidak cocok.',
            ]
        );

        $data = [
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'],
        ];

        if ($request->filled('password')) {
            $data['password'] = Hash::make($validated['password']);
        }

        $member->update($data);

        return redirect()
            ->route('members.index')
            ->with('success', 'Data member berhasil diperbarui.');
    }

    /**
     * Menghapus akun member (khusus Admin) dengan proteksi riwayat transaksi.
     */
    public function destroy(User $member): RedirectResponse
    {
        abort_if(auth()->user()->role !== 'admin', 403);
        abort_if($member->role !== 'member', 404);

        if ($member->memberSessions()->exists()) {
            return redirect()
                ->route('members.index')
                ->with('error', 'Akun member tidak dapat dihapus karena sudah tercatat dalam riwayat transaksi billing.');
        }

        $member->delete();

        return redirect()
            ->route('members.index')
            ->with('success', 'Akun member berhasil dihapus.');
    }
}
