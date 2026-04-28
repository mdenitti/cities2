🌶️🌶️🌶️

<img src="https://asset.brandfetch.io/idsugAxRdV/idpV0xslA2.png" width="200" height="100"> 

# 🔐 Auth Wizards 🧙‍♂️ - Laravel's authentication session

![Fantasy night landscape with magical power, ancient stones with magical  power and light, runes. Passage to another world, magic door, light, neon.  AI Generative 30605983 Stock Photo at Vecteezy](https://static.vecteezy.com/system/resources/previews/030/605/983/large_2x/fantasy-night-landscape-with-magical-power-ancient-stones-with-magical-power-and-light-runes-passage-to-another-world-magic-door-light-neon-ai-generative-free-photo.jpg)

## Welcome to "how to not get locked out of your own app"!

Hello future Laravel wizards! Today we're diving into the magical world of Laravel authentication - where we transform anonymous internet wanderers into recognized users with just a few lines of code. Let's build a simple but effective authentication system without needing starter kits!

## What we'll cover

- ✅ Setting up authentication from scratch (no starter kits!)
- ✅ Building login/logout functionality
- ✅ Protecting routes with middleware
- ✅ Displaying different nav elements based on auth status

## The problem statement

![The Art of Fantasy Worldbuilding: How to Create a Fully-Realized Fantasy  Realm | by LuxeScriptorium | Medium](https://miro.medium.com/v2/resize:fit:1200/1*-caTvYYX-kvTXhUK2VU1Lw.jpeg)

Imagine this: You've built a beautiful Laravel application showcasing cities around the world, but you want to protect certain routes (like `/cities`) so only registered users can access them. You also want to show different navigation options based on whether a user is logged in or not.

## Solution: Laravel's built-in authentication

![Poster Mystical ancient wizard conjuring blue magical energy from an arcane  tome in a dark design, gothic cathedral setting design, embodying fantasy  and sorcery design, Enchanted Wizard Reading a Magical – Väggbild |](https://as1.ftcdn.net/v2/jpg/10/13/58/60/1000_F_1013586011_7ybYcfQRQ28PHUyiJiip2ag5sUoj4hQC.jpg)

Laravel comes with a robust authentication system out of the box. Here's how we implemented it:

### Step 1: The AuthController

First, we extended an existing `AuthController` that had registration functionality to include login and logout methods:

```php
<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    // ...existing registration code...

    // Login page
    public function showLoginForm()
    {
        return view('auth.login');
    }

    // Handle login
    public function login(Request $request)
    {
        // Validate the form data
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        // Attempt to log the user in
        if (Auth::attempt(['email' => $request->email, 'password' => $request->password], $request->filled('remember'))) {
            // Regenerate session
            $request->session()->regenerate();
            
            // Redirect to intended location or homepage;  
            // so 👉 “Redirect the user **to the page they originally 
            // wanted to visit**,  _or_  (if that’s not available) **fallback to / (the homepage)**.”
            return redirect()->intended('/');
        }

        // Authentication failed
        return back()->withErrors([
            'email' => 'The provided credentials do not match our records.',
        ]);
        
		// Show the error in the blade!
		// @if ($errors->has('email'))
		//    <div class="alert alert-danger">
		//        {{ $errors->first('email') }}
		//    </div>
		// @endif
    }

    // Handle logout
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }
}
```

🔐 **Authentication attempt**:

-   Auth::attempt()  tries to log the user in using the email and password.
-   If the checkbox  remember  is filled, it enables  **“Remember Me”**  (persistent login cookie).
-   Returns  true  if successful, otherwise  false.

🎟️ **Security measure**:

-   Regenerates the session ID to prevent  **session fixation attacks**  (a security best practice after login - prevent hijacking sessions).

### Step 2: Login View

Created a login form similar to the existing registration form:

```html
@extends('template')
@section('title', 'Login op onze themasite')
@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">Login</div>

                @if(session('status'))
                    <div class="alert alert-success">
                        {{ session('status') }}
                    </div>
                @endif

                <div class="card-body">
                    <form method="POST" action="{{ url('/login') }}">
                        @csrf <!-- This is the CSRF token -->

                        <div class="mb-3">
                            <label for="email" class="form-label">Email Address</label>
                            <input id="email" type="email" class="form-control @error('email') is-invalid @enderror" name="email" value="{{ old('email') }}">
                            @error('email')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="password" class="form-label">Password</label>
                            <input id="password" type="password" class="form-control @error('password') is-invalid @enderror" name="password">
                            @error('password')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="remember" id="remember">
                                <label class="form-check-label" for="remember">
                                    Remember Me
                                </label>
                            </div>
                        </div>

                        <div class="mb-3">
                            <button type="submit" class="btn btn-primary">
                                Login
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
```

### Step 3: Route configuration

Updated the routes in `web.php`:

```php
// Content routes
// Protected cities route with auth middleware
Route::get('/cities', [CityController::class, 'index'])->middleware('auth');

// Authentication Routes
Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register');
Route::post('/register', [AuthController::class, 'register']);

// Login Routes
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
```

![Create ai concept art for your dnd settings by The_aiwizard | Fiverr](https://fiverr-res.cloudinary.com/images/q_auto,f_auto/gigs/331448077/original/96d012196e06b5e81cbe994fa15ccd1582d8f794/create-ai-art-for-your-dungeons-and-dragons-settings.png)

### 🔐 What does `->middleware('auth')` do?

When you attach:

```php
Route::get('/cities', [CityController::class, 'index'])->middleware('auth');
```

You are telling Laravel:

> "Only allow this route if the user is authenticated (logged in)."

If the user is **not logged in**, Laravel will automatically **redirect them to the login page**.


### 📁 What does `Authenticate.php` do?

Create the file:

```bash
app/Http/Middleware/Authenticate.php
```

Typical implementation:

```php
<?php
namespace App\Http\Middleware;
use Closure;
use Illuminate\Support\Facades\Auth;

class Authenticate
{
    public function handle($request, Closure $next, ...$guards)
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }
        return $next($request);
    }
}
```

It checks if the user is authenticated using `Auth::check()`. If not, it redirects to the login route.

### Default 'auth' middleware in laravel 13

locate the file `bootstrap\app.php` and update only IF you implement new custom middleware! De default 'auth' middleware is still managed by the core kernel.php, even if we don't see it anymore. take a peek in: `vendor/laravel/framework/src/Illuminate/Auth/Middleware/Authenticate.php`

### 🧙‍♂️ Let's summerizzze

-   `->middleware('auth')` = protects the route from unauthenticated users
-   `'auth'` maps to `Authenticate::class` 
-   Uses `Auth::check()` under the hood
-   Redirects to `route('login')` if not authenticated

### Step 4: Dynamic navigation

Updated the header to show different options based on authentication status:

```html
@if(Auth::check())
    <span id="userGreeting" class="ek pk xl">Hallo, {{ Auth::user()->name }}</span>
    <form method="POST" action="{{ route('logout') }}" class="d-inline">
        @csrf
        <button id="logoutBtn" type="submit" class="lk gh dk rg tc wf xf _l gi hi">Log Out</button>
    </form>
@else
    <a href="{{ route('login') }}" id="signInLink" class="ek pk xl">Sign In</a>
    <a href="{{ route('register') }}" id="signUpLink" class="lk gh dk rg tc wf xf _l gi hi">Sign Up</a>
@endif
```

### Step 5: Welcome page with auth awareness

Updated the welcome page to show different content based on login status:

```html
<div class="container">
    <div class="row mt-4">
        <div class="col-md-12">
            <h1>Welkom bij Unieke Steden</h1>
            
            @if(Auth::check())
                <div class="alert alert-success">
                    Je bent ingelogd als {{ Auth::user()->name }}!
                    <form method="POST" action="{{ route('logout') }}" class="d-inline">
                        @csrf
                        <button type="submit" class="btn btn-sm btn-outline-secondary">Uitloggen</button>
                    </form>
                </div>
                <p>
                    <a href="{{ url('/cities') }}" class="btn btn-primary">Bekijk Steden</a>
                </p>
            @else
                <p>Log in om toegang te krijgen tot onze lijst met unieke steden.</p>
                <p>
                    <a href="{{ route('login') }}" class="btn btn-primary">Inloggen</a>
                    <a href="{{ route('register') }}" class="btn btn-outline-primary">Registreren</a>
                </p>
            @endif
        </div>
    </div>
</div>
```

## Laravel authentication do's and don'ts

### Do's ✅

1. **DO** use Laravel's built-in `Auth` facade for authentication tasks
2. **DO** regenerate the session after login (`$request->session()->regenerate()`)
3. **DO** properly invalidate sessions on logout
4. **DO** use the `intended()` redirect method to send users back to their originally requested page after login
5. **DO** use named routes for authentication (`route('login')`, `route('logout')`)
6. **DO** validate all input with proper validation rules
7. **DO** use CSRF protection on forms (`@csrf` directive)
8. **DO** implement proper error handling for failed authentication attempts

### Don'ts ❌

1. **DON'T** store passwords in plaintext (Laravel hashes them for you with `Hash::make()`)
2. **DON'T** hard-code redirect paths in controller methods without a fallback
3. **DON'T** forget to protect sensitive routes with middleware
4. **DON'T** create your own authentication system when Laravel's is already robust
5. **DON'T** forget to clear sessions and regenerate tokens on logout
6. **DON'T** use GET requests for logout (always use POST with CSRF protection)
7. **DON'T** expose sensitive user information in your views
8. **DON'T** reinvent the wheel - Laravel has solved most auth problems

## Laravel authentication do's ✅

| ✅ What to Do | Code Snippet |
|--------------|--------------|
| Use `Auth` facade | `Auth::check()`, `Auth::user()`, `Auth::login($user)` |
| Regenerate session on login | `$request->session()->regenerate();` |
| Invalidate session on logout | `Auth::logout();`<br>`$request->session()->invalidate();`<br>`$request->session()->regenerateToken();` |
| Redirect to intended page | `return redirect()->intended('dashboard');` |
| Use named routes | `route('login')`, `route('logout')` |
| Validate input | `$request->validate(['email' => 'required|email', 'password' => 'required']);` |
| Use CSRF protection | `@csrf` in forms or `csrf_token()` manually |
| Handle login errors | `return back()->withErrors(['email' => 'Invalid credentials'])->withInput();` |



## Laravel authentication don'ts ❌

| ❌ What NOT to Do | Reason |
|------------------|--------|
| Store passwords in plain text | Use `Hash::make()` instead |
| Hard-code redirects | Breaks flexibility & maintainability |
| Forget route protection | Use middleware like `auth` |
| Build your own auth logic | Laravel offers robust solutions (Breeze, Jetstream, Fortify) |
| Skip session/token clearing on logout | Vulnerable to session hijacking |
| Use GET for logout | Must use POST with `@csrf` |
| Leak sensitive info in views | Never expose passwords or tokens |
| Reinvent the wheel | Use Laravel’s built-in tools |

## Laravel authentication wisdom 🧙‍♂️

1. **The Auth Facade is your friend**: Laravel's Auth facade gives you simple methods like `Auth::check()`, `Auth::user()`, and `Auth::attempt()` that handle complex authentication logic behind the scenes.

2. **Session regeneration is security**: Always regenerate sessions after login to prevent session fixation attacks.

3. **Route naming matters**: Using named routes like `route('login')` makes your code more maintainable - if you change the URL structure, you only need to update it in one place.

4. **Middleware is magic**: The `auth` middleware gives you powerful protection with minimal code. Use route groups with middleware for protecting multiple routes at once:
   ```php
   Route::middleware('auth')->group(function () {
       Route::get('/cities', [CityController::class, 'index']);
       Route::get('/profile', [ProfileController::class, 'show']);
   });
   ```

5. **Authentication ≠ Authorization**: Authentication verifies who the user is, while authorization (via Gates and Policies) determines what they can do. Don't confuse these concepts!

6. **Starter Kits vs. DIY**: While Laravel offers authentication starter kits (New in Laravel12), but understanding how to build auth from scratch gives you more flexibility and deeper knowledge.

7. **Security is not a feature, it's a requirement**: Never rush authentication implementation. Take time to understand each component to build a secure system.

## Let's recap!

![100 Slightly-Mad Wizard Traits - Dndspeak](https://www.dndspeak.com/wp-content/uploads/2023/02/artwork-fantasy-art-wizard-books-skull-hd-wallpaper-preview.jpg)



Authentication in Laravel doesn't have to be wizardly complicated. By leveraging Laravel's built-in auth features, we can create a secure, user-friendly authentication system without relying on starter kits. **This approach gives you more control and a deeper understanding of how authentication works in your application.**

Remember, with great authentication comes great responsibility! 🕸️

Happy coding, My Laravel artisans! 🚀

```javascript
(C) private SyntraPXL = (2026) => "De Nittis Massimo"
```
