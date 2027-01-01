<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class MemberController extends Controller
{
    public function index(Request $request)
    {
        $query = User::with(['role', 'memberProfile'])
            ->whereHas('role', function ($query) {
                $query->where('slug', 'member');
            });

        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhereHas('memberProfile', function ($profile) use ($search) {
                        $profile->where('username', 'like', "%{$search}%");
                    });
            });
        }

        if ($request->filled('status')) {
            $query->where('approval_status', $request->status);
        }

        $members = $query
            ->latest()
            ->paginate(20)
            ->withQueryString();

        $stats = [
            'total' => User::whereHas('role', fn($q) => $q->where('slug', 'member'))->count(),
            'pending' => User::where('approval_status', 'pending')
                ->whereHas('role', fn($q) => $q->where('slug', 'member'))->count(),
            'approved' => User::where('approval_status', 'approved')
                ->whereHas('role', fn($q) => $q->where('slug', 'member'))->count(),
            'rejected' => User::where('approval_status', 'rejected')
                ->whereHas('role', fn($q) => $q->where('slug', 'member'))->count(),
            'suspended' => User::where('is_active', false)
                ->whereHas('role', fn($q) => $q->where('slug', 'member'))->count(),
        ];

        return view('admin.members.index', compact('members', 'stats'));
    }

    public function show(User $user)
    {
        $member = $user->load([
            'role',
            'memberProfile',
            'memberStatusHistories.administrator',
        ]);

        return view('admin.members.show', compact('member'));
    }

    public function edit(User $user)
    {
        $member = $user->load([
            'role',
            'memberProfile',
        ]);

        return view('admin.members.edit', compact('member'));
    }

    public function update(Request $request, User $user)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users')->ignore($user->id)],
            'display_name' => ['nullable', 'string', 'max:255'],
            'username' => [
                'required',
                'string',
                'max:50',
                'alpha_dash',
                Rule::unique('member_profiles', 'username')->ignore(
                    $user->memberProfile?->id
                ),
            ],
            'biography' => ['nullable', 'string', 'max:3000'],
            'website' => ['nullable', 'url', 'max:255'],
            'social_links' => ['nullable', 'string'],
            'is_public' => ['required', 'boolean'],
            'approval_status' => ['required', Rule::in(['pending', 'approved', 'rejected'])],
            'is_active' => ['required', 'boolean'],
            'approval_note' => ['nullable', 'string', 'max:3000'],
        ]);

        $rawSocialLinks = trim($validated['social_links'] ?? '');

        $socialLinks = [];


        DB::transaction(function () use ($validated, $socialLinks, $user) {

            $previousStatus = $user->approval_status;

            $user->update([
                'name' => $validated['name'],
                'email' => $validated['email'],
                'approval_status' => $validated['approval_status'],
                'is_active' => $validated['is_active'],
                'approval_note' => $validated['approval_note'] ?? null,
                'approved_at' => $validated['approval_status'] === 'approved'
                    ? ($user->approved_at ?? now())
                    : null,
            ]);

            $user->memberProfile()->updateOrCreate(
                ['user_id' => $user->id],
                [
                    'username' => $validated['username'],
                    'display_name' => $validated['display_name'] ?? null,
                    'biography' => $validated['biography'] ?? null,
                    'website' => $validated['website'] ?? null,
                    'social_links' => $socialLinks,
                    'is_public' => $validated['is_public'],
                ]
            );

            if ($previousStatus !== $validated['approval_status']) {
                $user->memberStatusHistories()->create([
                    'previous_status' => $previousStatus,
                    'new_status' => $validated['approval_status'],
                    'changed_by' => auth()->id(),
                    'note' => 'Statut modifié depuis la gestion des profils membres.',
                ]);
            }
        });

        return redirect()
            ->route('admin.members.show', $user)
            ->with('success', 'Le dossier du membre a été mis à jour.');
    }
}
