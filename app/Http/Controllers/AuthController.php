<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function showLoginForm(): View
    {
        return view('auth.login');
    }

    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        $remember = $request->boolean('remember');

        if (Auth::attempt($credentials, $remember)) {
            $user = Auth::user();

            if ($user->is_banned) {
                $reason = $user->ban_reason ?? 'Incumplimiento de las normas de la comunidad.';
                Auth::logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();

                return back()->withErrors([
                    'email' => 'Tu cuenta ha sido suspendida. Motivo: '.$reason,
                ])->onlyInput('email');
            }

            $request->session()->regenerate();

            return redirect()->intended(route('home'))->with('success', '¡Bienvenido de nuevo, '.$user->name.'!');
        }

        return back()->withErrors([
            'email' => 'Las credenciales proporcionadas no coinciden con nuestros registros.',
        ])->onlyInput('email');
    }

    public function showRegisterForm(): View
    {
        return view('auth.register');
    }

    public function register(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:50', 'unique:users,name'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'riot_id' => ['nullable', 'string', 'max:50'],
            'steam_id' => ['nullable', 'string', 'max:50'],
            'discord_tag' => ['nullable', 'string', 'max:50'],
            'gdpr_consent' => ['accepted'],
        ], [
            'name.unique' => 'Este nombre de usuario o gamer tag ya está en uso.',
            'email.unique' => 'Ya existe una cuenta con este correo electrónico.',
            'password.min' => 'La contraseña debe contener al menos 8 caracteres.',
            'password.confirmed' => 'La confirmación de la contraseña no coincide.',
            'gdpr_consent.accepted' => 'Debes aceptar las políticas de privacidad y el tratamiento de datos para crear tu cuenta.',
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'riot_id' => $validated['riot_id'] ?? null,
            'steam_id' => $validated['steam_id'] ?? null,
            'discord_tag' => $validated['discord_tag'] ?? null,
            'role' => 'user',
            'gdpr_accepted_at' => now(),
        ]);

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('home')->with('success', '¡Cuenta creada con éxito! Bienvenido al E-Sports Hub.');
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home')->with('info', 'Has cerrado sesión correctamente.');
    }

    public function showForgotForm(): View
    {
        return view('auth.forgot-password');
    }

    public function sendResetLink(Request $request): RedirectResponse
    {
        $request->validate(['email' => ['required', 'email']]);

        $user = User::where('email', $request->email)->first();

        if (! $user) {
            return back()->with('status', 'Si el correo electrónico está registrado en E-Sports Hub, recibirás las instrucciones para restablecer tu contraseña.');
        }

        $token = Str::random(60);

        DB::table('password_reset_tokens')->updateOrInsert(
            ['email' => $user->email],
            ['token' => Hash::make($token), 'created_at' => now()]
        );

        // In development / demo environment, provide direct reset link for convenience
        $resetUrl = route('password.reset', ['token' => $token, 'email' => $user->email]);

        return back()->with('status', 'Hemos generado tu enlace de recuperación. En entorno de pruebas puedes acceder directamente:')
            ->with('demo_reset_url', $resetUrl);
    }

    public function showResetForm(Request $request, string $token): View
    {
        return view('auth.reset-password', [
            'token' => $token,
            'email' => $request->query('email'),
        ]);
    }

    public function resetPassword(Request $request): RedirectResponse
    {
        $request->validate([
            'token' => ['required'],
            'email' => ['required', 'email'],
            'password' => ['required', 'min:8', 'confirmed'],
        ]);

        $record = DB::table('password_reset_tokens')->where('email', $request->email)->first();

        if (! $record || ! Hash::check($request->token, $record->token)) {
            return back()->withErrors(['email' => 'El enlace de recuperación es inválido o ha expirado.']);
        }

        $user = User::where('email', $request->email)->first();
        if ($user) {
            $user->update(['password' => Hash::make($request->password)]);
        }

        DB::table('password_reset_tokens')->where('email', $request->email)->delete();

        return redirect()->route('login')->with('success', 'Tu contraseña ha sido restablecida con éxito. Ya puedes iniciar sesión.');
    }
}
