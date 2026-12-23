<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\AuditLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class UserController extends Controller
{
    public function index(Request $request): View
    {
        $search = $request->input('search');
        $role = $request->input('role');

        $users = User::query()
            ->when($search, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%");
                });
            })
            ->when(in_array($role, ['admin', 'customer', 'seller']), function ($query) use ($role) {
                $query->where('role', $role);
            })
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('admin.users.index', compact('users'));
    }

    public function show(User $user): View
    {
        return view('admin.users.show', compact('user'));
    }

    public function update(Request $request, User $user, AuditLogger $auditLogger): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users')->ignore($user->id)],
            'role' => ['required', Rule::in(['admin', 'customer', 'seller'])],
        ]);

        if ($validated['role'] === 'seller' && ! $user->store()->where('status', 'verified')->exists()) {
            return back()->withErrors([
                'role' => 'Pengguna hanya dapat menjadi seller setelah tokonya diverifikasi.',
            ]);
        }

        if ($request->user()->is($user) && $validated['role'] !== 'admin') {
            return back()->withErrors([
                'role' => 'Anda tidak dapat mengubah peran akun admin yang sedang digunakan.',
            ]);
        }

        if ($user->role === 'seller' && $validated['role'] !== 'seller') {
            $user->store()->where('status', 'verified')->update([
                'status' => 'suspended',
                'verified_by' => null,
                'verified_at' => null,
            ]);
        }

        if (
            $user->role === 'admin'
            && $validated['role'] !== 'admin'
            && User::where('role', 'admin')->count() <= 1
        ) {
            return back()->withErrors([
                'role' => 'Admin terakhir tidak dapat diubah menjadi customer.',
            ]);
        }

        $previousRole = $user->role;
        $user->update($validated);
        $auditLogger->record($request, 'user.updated', $user, [
            'previous_role' => $previousRole,
            'role' => $user->role,
        ]);

        return redirect()
            ->route('admin.users.show', $user)
            ->with('success', 'Data pengguna diperbarui.');
    }

    public function destroy(Request $request, User $user, AuditLogger $auditLogger): RedirectResponse
    {
        if ($request->user()->is($user)) {
            return back()->withErrors([
                'user' => 'Anda tidak dapat menghapus akun yang sedang digunakan.',
            ]);
        }

        if ($user->role === 'admin' && User::where('role', 'admin')->count() <= 1) {
            return back()->withErrors([
                'user' => 'Admin terakhir tidak dapat dihapus.',
            ]);
        }

        $auditLogger->record($request, 'user.deleted', $user, [
            'role' => $user->role,
        ]);
        $user->delete();

        return redirect()
            ->route('admin.users.index')
            ->with('success', 'Pengguna dihapus.');
    }
}
