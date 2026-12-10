<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreUserRequest;
use App\Http\Requests\UpdateUserRequest;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class UserManagementController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));
        $role = (string) $request->query('role', '');
        $status = (string) $request->query('status', '');
        $perPage = $this->resolvePerPage($request);

        $users = User::query()
            ->when($search !== '', function ($query) use ($search): void {
                $like = '%'.Str::lower($search).'%';
                $query->where(function ($nested) use ($like): void {
                    $nested->whereRaw('LOWER(name) LIKE ?', [$like])
                        ->orWhereRaw('LOWER(email) LIKE ?', [$like]);
                });
            })
            ->when(in_array($role, [User::ROLE_ADMIN_KASIR, User::ROLE_PEMILIK], true), function ($query) use ($role): void {
                $query->where('role', $role);
            })
            ->when($status === 'active', function ($query): void {
                $query->where('is_active', true);
            })
            ->when($status === 'inactive', function ($query): void {
                $query->where('is_active', false);
            })
            ->orderByDesc('is_active')
            ->orderBy('name')
            ->paginate($perPage)
            ->withQueryString();

        $activeAdminCount = User::query()
            ->where('role', User::ROLE_ADMIN_KASIR)
            ->where('is_active', true)
            ->count();

        return view('users.index', [
            'users' => $users,
            'search' => $search,
            'role' => $role,
            'status' => $status,
            'perPage' => $perPage,
            'activeAdminCount' => $activeAdminCount,
        ]);
    }

    public function create(): View
    {
        return view('users.create');
    }

    public function store(StoreUserRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        User::query()->create([
            'name' => trim($validated['name']),
            'email' => Str::lower(trim($validated['email'])),
            'role' => $validated['role'],
            'password' => $validated['password'],
            'is_active' => $request->boolean('is_active', true),
        ]);

        return redirect()
            ->route('users.index')
            ->with('success', 'Akun pengguna baru berhasil ditambahkan.');
    }

    public function edit(User $user): View
    {
        return view('users.edit', [
            'targetUser' => $user,
        ]);
    }

    public function update(UpdateUserRequest $request, User $user): RedirectResponse
    {
        $validated = $request->validated();
        $newRole = $validated['role'];
        $newIsActive = $request->boolean('is_active', false);

        if ($request->user()->is($user) && ! $newIsActive) {
            return back()
                ->withInput()
                ->with('error', 'Anda tidak dapat menonaktifkan akun yang sedang Anda gunakan sendiri.');
        }

        if ($this->wouldLeaveNoActiveAdmin($user, $newRole, $newIsActive)) {
            return back()
                ->withInput()
                ->with('error', 'Minimal satu akun Admin/Kasir harus tetap aktif.');
        }

        $payload = [
            'name' => trim($validated['name']),
            'email' => Str::lower(trim($validated['email'])),
            'role' => $newRole,
            'is_active' => $newIsActive,
        ];

        if (! empty($validated['password'])) {
            $payload['password'] = $validated['password'];
        }

        $user->update($payload);

        return redirect()
            ->route('users.index')
            ->with('success', "Data akun {$user->name} berhasil diperbarui.");
    }

    public function toggleStatus(Request $request, User $user): RedirectResponse
    {
        $nextStatus = ! $user->is_active;

        if ($request->user()->is($user) && ! $nextStatus) {
            return redirect()
                ->route('users.index')
                ->with('error', 'Anda tidak dapat menonaktifkan akun yang sedang Anda gunakan sendiri.');
        }

        if ($this->wouldLeaveNoActiveAdmin($user, $user->role, $nextStatus)) {
            return redirect()
                ->route('users.index')
                ->with('error', 'Minimal satu akun Admin/Kasir harus tetap aktif.');
        }

        $user->update(['is_active' => $nextStatus]);

        $statusText = $nextStatus ? 'diaktifkan kembali' : 'dinonaktifkan';

        return redirect()
            ->route('users.index')
            ->with('success', "Akun {$user->name} berhasil {$statusText}.");
    }

    /**
     * Ensure at least one Admin/Kasir account remains active.
     */
    private function wouldLeaveNoActiveAdmin(User $targetUser, string $newRole, bool $newIsActive): bool
    {
        $wasActiveAdmin = $targetUser->isAdminKasir() && $targetUser->is_active;
        $remainsActiveAdmin = $newRole === User::ROLE_ADMIN_KASIR && $newIsActive;

        if (! $wasActiveAdmin || $remainsActiveAdmin) {
            return false;
        }

        $otherActiveAdmins = User::query()
            ->where('role', User::ROLE_ADMIN_KASIR)
            ->where('is_active', true)
            ->whereKeyNot($targetUser->id)
            ->count();

        return $otherActiveAdmins === 0;
    }
}
