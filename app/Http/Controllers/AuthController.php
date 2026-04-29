<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function showRegisterForm(): View
    {
        return view('auth.register');
    }

    public function register(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8'],
        ]);

        User::query()->create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
        ]);

        return redirect()
            ->route('login')
            ->with('status', 'Your account was created. You can log in now.');
    }

    public function showLoginForm(): View
    {
        return view('auth.login');
    }

    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();
            
            // generates a new session ID while keeping the existing session data intact.

            // This is a security measure against session fixation attacks — where an attacker obtains a user's session ID before login and then hijacks the session after the user authenticates. By regenerating the ID on login, any previously known session ID becomes invalid.
            
            // $request->session()->regenerate();

            // redirect()->intended('/') redirects the user to the URL they originally tried to visit before being redirected to the login page.

            // Laravel stores the "intended" URL in the session when a guest tries to access a protected route. After a successful login, this call retrieves that URL and redirects there. If no intended URL was stored (e.g., the user went directly to /login), it falls back to '/' as the default destination.

            return redirect()->intended('/');
        }

        // return back runs when Auth::attempt() fails (wrong email/password). It:

        // back() — redirects the user back to the login form
        // withErrors([...]) — flashes a validation error to the session, accessible in the view via $errors->get('email') or @error('email')
        // onlyInput('email') — flashes only the email field back to the session (not the password), so the email input is repopulated in the form. The password is intentionally excluded for security reasons.
        
        return back()
            ->withErrors([
                'email' => 'The provided credentials do not match our records.',
            ])
            ->onlyInput('email');
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }
}