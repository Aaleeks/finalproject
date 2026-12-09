<?php

namespace App\Http\Controllers;

use App\Models\TournamentMatch;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class ProfileController extends Controller
{
    public function edit(): View
    {
        return view('profile.edit', [
            'user' => Auth::user(),
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $user = Auth::user();

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:50', 'unique:users,name,'.$user->id],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email,'.$user->id],
            'bio' => ['nullable', 'string', 'max:500'],
            'riot_id' => ['nullable', 'string', 'max:50'],
            'steam_id' => ['nullable', 'string', 'max:50'],
            'discord_tag' => ['nullable', 'string', 'max:50'],
            'avatar_url' => ['nullable', 'url', 'max:255'],
            'avatar_file' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp,svg', 'max:2048'],
        ]);

        if ($request->hasFile('avatar_file')) {
            $path = $request->file('avatar_file')->store('avatars', 'public');
            $validated['avatar'] = $path;
        } elseif (! empty($validated['avatar_url'])) {
            $validated['avatar'] = $validated['avatar_url'];
        }

        unset($validated['avatar_file'], $validated['avatar_url']);

        $user->update($validated);

        return back()->with('success', 'Perfil de jugador actualizado correctamente.');
    }

    public function updatePassword(Request $request): RedirectResponse
    {
        $request->validate([
            'current_password' => ['required', 'current_password'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ], [
            'current_password.current_password' => 'La contraseña actual no es correcta.',
            'password.confirmed' => 'La nueva contraseña y su confirmación no coinciden.',
        ]);

        Auth::user()->update([
            'password' => Hash::make($request->password),
        ]);

        return back()->with('success', 'Contraseña actualizada correctamente.');
    }

    public function destroy(Request $request): RedirectResponse
    {
        $request->validate([
            'password' => ['required', 'current_password'],
        ], [
            'password.current_password' => 'La contraseña ingresada no es válida para autorizar el borrado de la cuenta.',
        ]);

        $user = Auth::user();

        Auth::logout();

        // Delete user's avatar from storage if local
        if ($user->avatar && ! str_starts_with($user->avatar, 'http')) {
            Storage::disk('public')->delete($user->avatar);
        }

        $user->delete();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home')->with('info', 'Tu cuenta y todos tus datos personales asociados han sido eliminados de acuerdo con la normativa RGPD.');
    }

    public function show(string $name): View
    {
        $user = User::where('name', $name)->firstOrFail();

        $participations = $user->tournamentParticipations()->with('tournament')->latest()->take(5)->get();
        $recentMatches = TournamentMatch::where(function ($query) use ($user) {
            $query->where('player1_id', $user->id)->orWhere('player2_id', $user->id);
        })->with(['tournament', 'player1', 'player2', 'winner'])->latest()->take(5)->get();

        return view('profile.show', [
            'user' => $user,
            'participations' => $participations,
            'recentMatches' => $recentMatches,
        ]);
    }
}
