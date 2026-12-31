<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Role;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class UserController extends Controller
{
    /**
     * Liste des utilisateurs.
     */
    public function index(Request $request): View
    {
        $query = User::query()
            ->with('role')
            ->withCount(['articles', 'communityPosts']);

        if ($request->filled('search')) {
            $search = trim($request->input('search'));

            $query->where(function ($builder) use ($search) {
                $builder->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%");
            });
        }

        if ($request->filled('role')) {
            $query->whereHas('role', function ($builder) use ($request) {
                $builder->where('slug', $request->input('role'));
            });
        }

        if ($request->filled('status')) {
            $query->where(
                'is_active',
                $request->input('status') === 'active'
            );
        }

        $users = $query
            ->latest()
            ->paginate(15)
            ->withQueryString();

        $roles = Role::orderBy('name')->get();

        $totalUsers = User::count();
        $activeUsers = User::where('is_active', true)->count();
        $inactiveUsers = User::where('is_active', false)->count();
        $adminUsers = User::whereHas('role', function ($builder) {
            $builder->where('slug', 'admin');
        })->count();

        return view('admin.users.index', compact(
            'users',
            'roles',
            'totalUsers',
            'activeUsers',
            'inactiveUsers',
            'adminUsers'
        ));
    }

    /**
     * Formulaire de modification.
     */
    public function edit(User $user): View
    {
        $user->load('role');

        $roles = Role::orderBy('name')->get();

        return view('admin.users.edit', compact(
            'user',
            'roles'
        ));
    }

    /**
     * Enregistrement des modifications.
     */
    public function update(Request $request, User $user): RedirectResponse
    {
        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'max:255',
            ],
            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($user->id),
            ],
            'role_id' => [
                'required',
                'exists:roles,id',
            ],
        ]);

        // Un administrateur ne peut pas modifier son propre rôle.
        if (
            $request->user()->id === $user->id &&
            (int) $validated['role_id'] !== (int) $user->role_id
        ) {
            return back()
                ->withInput()
                ->with('error', 'Tu ne peux pas modifier ton propre rôle.');
        }

        $newRole = Role::findOrFail($validated['role_id']);

        // Protection du dernier administrateur actif.
        if (
            $user->is_active &&
            $user->hasRole('admin') &&
            $newRole->slug !== 'admin' &&
            $this->isLastActiveAdmin($user)
        ) {
            return back()
                ->withInput()
                ->with('error', 'Impossible de retirer le rôle du dernier administrateur actif.');
        }

        $user->update([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'role_id' => $validated['role_id'],
        ]);

        return redirect()
            ->route('admin.users.index')
            ->with('success', 'Le compte utilisateur a été mis à jour.');
    }

    /**
     * Activer ou désactiver un compte.
     */
    public function toggleStatus(Request $request, User $user): RedirectResponse
    {
        // Protection contre la désactivation de son propre compte.
        if ($request->user()->id === $user->id) {
            return back()->with(
                'error',
                'Tu ne peux pas désactiver ton propre compte.'
            );
        }

        // Protection du dernier administrateur actif.
        if (
            $user->is_active &&
            $user->hasRole('admin') &&
            $this->isLastActiveAdmin($user)
        ) {
            return back()->with(
                'error',
                'Impossible de désactiver le dernier administrateur actif.'
            );
        }

        $user->update([
            'is_active' => !$user->is_active,
        ]);

        $message = $user->is_active
            ? 'Le compte utilisateur a été activé.'
            : 'Le compte utilisateur a été désactivé.';

        return back()->with('success', $message);
    }

    /**
     * Vérifie si l'utilisateur est le dernier administrateur actif.
     */
    private function isLastActiveAdmin(User $user): bool
    {
        return User::where('is_active', true)
            ->whereHas('role', function ($query) {
                $query->where('slug', 'admin');
            })
            ->count() <= 1;
    }
}
