<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Role;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class RoleController extends Controller
{
    /**
     * Liste des rôles.
     */
    public function index(): View
    {
        $roles = Role::query()
            ->withCount('users')
            ->withCount([
                'users as active_users_count' => function ($query) {
                    $query->where('is_active', true);
                },
            ])
            ->orderBy('name')
            ->paginate(15);

        $totalRoles = Role::count();

        $totalUsers = Role::withCount('users')
            ->get()
            ->sum('users_count');

        return view('admin.roles.index', compact(
            'roles',
            'totalRoles',
            'totalUsers'
        ));
    }

    /**
     * Formulaire de modification d'un rôle.
     */
    public function edit(Role $role): View
    {
        $role->loadCount([
            'users',
            'users as active_users_count' => function ($query) {
                $query->where('is_active', true);
            },
        ]);

        return view('admin.roles.edit', compact('role'));
    }

    /**
     * Enregistrement des modifications d'un rôle.
     */
    public function update(Request $request, Role $role): RedirectResponse
    {
        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('roles', 'name')->ignore($role->id),
            ],

            'description' => [
                'nullable',
                'string',
                'max:1000',
            ],
        ]);

        $role->update([
            'name' => $validated['name'],
            'description' => $validated['description'] ?? null,
        ]);

        return redirect()
            ->route('admin.roles.index')
            ->with('success', 'Le rôle a été mis à jour avec succès.');
    }
}
