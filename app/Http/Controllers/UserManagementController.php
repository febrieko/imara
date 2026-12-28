<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\Masjid;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class UserManagementController extends Controller
{
    public const ROLES = [
        'takmir' => 'Takmir / Bendahara (Akses Penuh)',
        'marbot' => 'Marbot / Petugas 24 Jam (Musafir & Natura)',
        'khatib' => 'Khatib / Imam / Ustadz',
    ];

    private function currentMasjid(): Masjid
    {
        if (auth()->check() && auth()->user()->masjid_id) {
            return Masjid::findOrFail(auth()->user()->masjid_id);
        }

        return Masjid::where('slug', 'al-falah-gadang')->firstOrFail();
    }

    public function index(): View
    {
        $masjid = $this->currentMasjid();
        $users = User::where('masjid_id', $masjid->id)
            ->orderByRaw("CASE role WHEN 'takmir' THEN 1 WHEN 'marbot' THEN 2 ELSE 3 END")
            ->orderBy('name')
            ->get();

        $roles = self::ROLES;

        return view('takmir.akun', compact('masjid', 'users', 'roles'));
    }

    public function store(Request $request): RedirectResponse
    {
        $masjid = $this->currentMasjid();

        $validated = $request->validate([
            'name' => ['required', 'string', 'min:3', 'max:120'],
            'email' => ['required', 'email', 'max:150', Rule::unique('users', 'email')],
            'no_hp' => ['nullable', 'string', 'max:30'],
            'role' => ['required', 'in:' . implode(',', array_keys(self::ROLES))],
            'password' => ['required', 'string', 'min:8', 'max:100'],
        ]);

        $user = User::create([
            'masjid_id' => $masjid->id,
            'name' => trim($validated['name']),
            'email' => strtolower(trim($validated['email'])),
            'no_hp' => $validated['no_hp'] ?? null,
            'role' => $validated['role'],
            'is_active' => true,
            'password' => Hash::make($validated['password']),
        ]);

        AuditLog::create([
            'masjid_id' => $masjid->id,
            'user_id' => auth()->id(),
            'aksi' => 'tambah_akun_pengguna',
            'target_tabel' => 'users',
            'target_id' => $user->id,
            'ip_address' => $request->ip(),
            'created_at' => now(),
        ]);

        return back()->with('success', 'Akun pengguna "' . $user->name . '" (' . strtoupper($user->role) . ') berhasil dibuat.');
    }

    public function updateRole(Request $request, int $id): RedirectResponse
    {
        $masjid = $this->currentMasjid();
        $user = User::where('masjid_id', $masjid->id)->findOrFail($id);

        $validated = $request->validate([
            'role' => ['required', 'in:' . implode(',', array_keys(self::ROLES))],
        ]);

        if ($user->id === auth()->id() && $validated['role'] !== 'takmir') {
            return back()->with('error', 'Anda tidak dapat menurunkan peran akun Anda sendiri yang sedang login.');
        }

        $user->update(['role' => $validated['role']]);

        AuditLog::create([
            'masjid_id' => $masjid->id,
            'user_id' => auth()->id(),
            'aksi' => 'ubah_role_' . $validated['role'],
            'target_tabel' => 'users',
            'target_id' => $user->id,
            'ip_address' => $request->ip(),
            'created_at' => now(),
        ]);

        return back()->with('success', 'Peran akun "' . $user->name . '" diubah menjadi ' . strtoupper($validated['role']) . '.');
    }

    public function toggleActive(Request $request, int $id): RedirectResponse
    {
        $masjid = $this->currentMasjid();
        $user = User::where('masjid_id', $masjid->id)->findOrFail($id);

        if ($user->id === auth()->id()) {
            return back()->with('error', 'Anda tidak dapat menonaktifkan akun yang sedang Anda gunakan.');
        }

        $user->update(['is_active' => ! $user->is_active]);

        AuditLog::create([
            'masjid_id' => $masjid->id,
            'user_id' => auth()->id(),
            'aksi' => $user->is_active ? 'aktifkan_akun' : 'nonaktifkan_akun',
            'target_tabel' => 'users',
            'target_id' => $user->id,
            'ip_address' => $request->ip(),
            'created_at' => now(),
        ]);

        return back()->with('success', 'Akun "' . $user->name . '" berhasil ' . ($user->is_active ? 'diaktifkan.' : 'dinonaktifkan.'));
    }

    public function resetPassword(Request $request, int $id): RedirectResponse
    {
        $masjid = $this->currentMasjid();
        $user = User::where('masjid_id', $masjid->id)->findOrFail($id);

        $validated = $request->validate([
            'new_password' => ['required', 'string', 'min:8', 'max:100'],
        ]);

        $user->update(['password' => Hash::make($validated['new_password'])]);

        AuditLog::create([
            'masjid_id' => $masjid->id,
            'user_id' => auth()->id(),
            'aksi' => 'reset_password_akun',
            'target_tabel' => 'users',
            'target_id' => $user->id,
            'ip_address' => $request->ip(),
            'created_at' => now(),
        ]);

        return back()->with('success', 'Kata sandi baru untuk "' . $user->name . '" berhasil disimpan.');
    }
}

