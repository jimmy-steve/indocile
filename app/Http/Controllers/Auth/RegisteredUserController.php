<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    /**
     * Afficher le formulaire d'inscription.
     */
    public function create(): View
    {
        return view('auth.register');
    }

    /**
     * Enregistrer une nouvelle demande d'adhésion.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
        ]);

        $user = DB::transaction(function () use ($validated) {

            $user = User::create([
                'name' => $validated['name'],
                'email' => $validated['email'],
                'password' => $validated['password'],
                'approval_status' => 'pending',
                'approved_at' => null,
                'is_active' => true,
            ]);

            // Générer un pseudonyme unique.
            $baseUsername = Str::slug($user->name);

            if ($baseUsername === '') {
                $baseUsername = 'membre';
            }

            $username = $baseUsername;
            $counter = 1;

            while (\App\Models\MemberProfile::where('username', $username)->exists()) {
                $username = $baseUsername . '-' . $counter;
                $counter++;
            }

            // Créer le profil du membre.
            $user->memberProfile()->create([
                'username' => $username,
                'display_name' => $user->name,
                'is_public' => true,
            ]);

            // Enregistrer la demande initiale.
            $user->memberStatusHistories()->create([
                'previous_status' => null,
                'new_status' => 'pending',
                'note' => 'Demande d’inscription créée.',
                'changed_by' => null,
            ]);

            return $user;
        });

        event(new Registered($user));

        return redirect()
            ->route('login')
            ->with('status', 'Votre demande d’inscription a été envoyée. Votre compte sera accessible après approbation par notre équipe.');
    }
}
