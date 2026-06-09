<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfileUpdateRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class ProfileController extends Controller
{
    // mostra el perfil
    public function edit(Request $request): View
    {
        return view('profile.edit', [
            'user' => $request->user(),
        ]);
    }

    // actualitza les dades del perfil
    public function update(ProfileUpdateRequest $request): RedirectResponse
    {
        $data = $request->validated();

        // guarda la imatge nova si nhi ha
        if ($request->hasFile('image')) {
            // esborra la vella si existeix
            if ($request->user()->image) {
                Storage::disk('public')->delete($request->user()->image);
            }

            // guarda la nova imatge
            $data['image'] = $request->file('image')->store('avatars', 'public');
        }

        // omple les dades noves
        $request->user()->fill($data);

        // si canvia el correu el desverifica
        if ($request->user()->isDirty('email')) {
            $request->user()->email_verified_at = null;
        }

        // guarda els canvis
        $request->user()->save();

        // torna al perfil
        return Redirect::route('profile.edit')->with('status', 'profile-updated');
    }

    // elimina el compte
    public function destroy(Request $request): RedirectResponse
    {
        // valida la contrasenya
        $request->validateWithBag('userDeletion', [
            'password' => ['required', 'current_password'],
        ]);

        $user = $request->user();

        // tanca la sessio
        Auth::logout();

        // elimina lusuari
        $user->delete();

        // reinicia la sessio
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        // torna a linici
        return Redirect::to('/');
    }
}
