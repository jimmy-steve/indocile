<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Role;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $statistics = [
            'users' => User::count(),

            'active_users' => User::where('is_active', true)->count(),

            'admins' => User::whereHas('role', function ($query) {
                $query->where('slug', 'admin');
            })->count(),

            'editors' => User::whereHas('role', function ($query) {
                $query->where('slug', 'editor');
            })->count(),

            'members' => User::whereHas('role', function ($query) {
                $query->where('slug', 'member');
            })->count(),
        ];

        $recentUsers = User::with('role')
            ->latest()
            ->take(8)
            ->get();

        $roles = Role::withCount('users')->get();

        return view('admin.dashboard', compact(
            'statistics',
            'recentUsers',
            'roles'
        ));
    }
}
