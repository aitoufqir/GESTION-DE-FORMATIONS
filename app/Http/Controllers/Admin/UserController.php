<?php

namespace App\Http\Controllers\Admin;

use App\Enums\UserStatus;
use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;
use Spatie\Permission\Models\Role;

class UserController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:view users')->only(['index']);
        $this->middleware('permission:create users')->only(['create', 'store']);
        $this->middleware('permission:edit users')->only(['edit', 'update']);
        $this->middleware('permission:delete users')->only(['destroy']);
    }

    public function index(): View
    {
        $users = User::query()
            ->with('roles')
            ->orderBy('name')
            ->paginate(15);

        return view('admin.users.index', compact('users'));
    }

    public function create(): View
    {
        $roles = Role::query()->orderBy('name')->get();
        $statuses = UserStatus::cases();

        return view('admin.users.create', compact('roles', 'statuses'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'phone' => ['nullable', 'string', 'max:30'],
            'language' => ['required', 'in:fr,en'],
            'status' => ['required', 'in:active,inactive'],
            'password' => ['required', 'confirmed', 'min:8'],
            'roles' => ['required', 'array'],
            'roles.*' => ['exists:roles,name'],
        ]);

        $user = User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'phone' => $data['phone'] ?? null,
            'language' => $data['language'],
            'status' => $data['status'],
            'password' => Hash::make($data['password']),
        ]);

        $user->syncRoles($data['roles']);

        return redirect()
            ->route('admin.users.index', ['locale' => app()->getLocale()])
            ->with('status', 'Utilisateur créé avec succès.');
    }

    public function edit(User $user): View
    {
        $roles = Role::query()->orderBy('name')->get();
        $statuses = UserStatus::cases();
        $userRoles = $user->roles->pluck('name')->all();

        return view('admin.users.edit', compact('user', 'roles', 'statuses', 'userRoles'));
    }

    public function update(Request $request, User $user): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email,' . $user->id],
            'phone' => ['nullable', 'string', 'max:30'],
            'language' => ['required', 'in:fr,en'],
            'status' => ['required', 'in:active,inactive'],
            'password' => ['nullable', 'confirmed', 'min:8'],
            'roles' => ['required', 'array'],
            'roles.*' => ['exists:roles,name'],
        ]);

        $user->update([
            'name' => $data['name'],
            'email' => $data['email'],
            'phone' => $data['phone'] ?? null,
            'language' => $data['language'],
            'status' => $data['status'],
            'password' => $data['password'] ? Hash::make($data['password']) : $user->password,
        ]);

        $user->syncRoles($data['roles']);

        return redirect()
            ->route('admin.users.index', ['locale' => app()->getLocale()])
            ->with('status', 'Utilisateur mis à jour.');
    }

    public function destroy(User $user): RedirectResponse
    {
        if ($user->hasRole('Super Admin')) {
            return redirect()
                ->route('admin.users.index', ['locale' => app()->getLocale()])
                ->with('status', 'Impossible de supprimer un Super Admin.');
        }

        $user->delete();

        return redirect()
            ->route('admin.users.index', ['locale' => app()->getLocale()])
            ->with('status', 'Utilisateur supprimé.');
    }
}
