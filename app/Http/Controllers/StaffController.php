<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Services\ActivityLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

/** Kelola Akun Staf (Admin & Operator). Khusus Admin, dibatasi di route. */
class StaffController extends Controller
{
    public function index(Request $request)
    {
        $search = trim((string) $request->query('q'));

        $staff = User::query()
            ->whereIn('role', [User::ROLE_ADMIN, User::ROLE_OPERATOR])
            ->when($search !== '', fn ($q) => $q->where(fn ($w) => $w
                ->where('name', 'like', "%{$search}%")
                ->orWhere('email', 'like', "%{$search}%")
                ->orWhere('username', 'like', "%{$search}%")))
            ->orderBy('role')
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString();

        return view('staff.index', compact('staff', 'search'));
    }

    public function create()
    {
        return view('staff.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate($this->rules());

        $user = User::create($data);

        ActivityLogger::log('CREATE', 'Akun Staf', $user->id,
            "Menambahkan akun staf {$user->name} ({$user->roleLabel()}).");

        return to_route('staff.index')->with('success', 'Akun staf berhasil ditambahkan.');
    }

    public function edit(User $user)
    {
        return view('staff.edit', ['staff' => $user]);
    }

    public function update(Request $request, User $user): RedirectResponse
    {
        $data = $request->validate($this->rules($user));

        // Admin tidak boleh menurunkan role akunnya sendiri (mencegah terkunci).
        if ($user->is($request->user())) {
            $data['role'] = $user->role;
        }

        if (blank($data['password'] ?? null)) {
            unset($data['password']);
        }

        $user->update($data);

        ActivityLogger::log('UPDATE', 'Akun Staf', $user->id,
            "Memperbarui akun staf {$user->name} ({$user->roleLabel()}).");

        return to_route('staff.index')->with('success', 'Akun staf berhasil diperbarui.');
    }

    public function destroy(Request $request, User $user): RedirectResponse
    {
        if ($user->is($request->user())) {
            return back()->with('error', 'Akun yang sedang dipakai login tidak bisa dihapus.');
        }

        $label = "{$user->name} ({$user->roleLabel()})";
        $id = $user->id;

        $user->delete();

        ActivityLogger::log('DELETE', 'Akun Staf', $id, "Menghapus akun staf {$label}.");

        return to_route('staff.index')->with('success', 'Akun staf berhasil dihapus.');
    }

    private function rules(?User $user = null): array
    {
        return [
            'name' => ['required', 'string', 'max:100'],
            'username' => ['required', 'string', 'max:50', 'alpha_dash', Rule::unique('users', 'username')->ignore($user)],
            'email' => ['required', 'email', 'max:150', Rule::unique('users', 'email')->ignore($user)],
            'role' => ['required', Rule::in([User::ROLE_ADMIN, User::ROLE_OPERATOR])],
            'password' => [$user ? 'nullable' : 'required', 'confirmed', Password::min(8)],
        ];
    }
}
