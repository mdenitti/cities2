# Laravel Middleware Notes

## How `'auth'` is resolved

The string `'auth'` is a **middleware alias** built into Laravel. It maps to `Illuminate\Auth\Middleware\Authenticate`. Laravel pre-registers many aliases — you don't define `'auth'` yourself, it just exists.

In `bootstrap/app.php`, `redirectGuestsTo(...)` only **configures the behavior** of the existing `auth` middleware (where to redirect), it doesn't register the alias.

---

## Using other middlewares

You can pass any registered alias or a fully-qualified class name:

```php
// Multiple middlewares (chained or as array)
Route::get('/cities', [CityController::class, 'index'])
    ->middleware(['auth', 'verified'])  // user must be logged in AND email-verified
    ->name('cities.index');

// Throttle (rate limiting)
Route::post('/login', [AuthController::class, 'login'])
    ->middleware('throttle:5,1');  // max 5 requests per minute

// Custom middleware class directly
Route::get('/admin', [AdminController::class, 'index'])
    ->middleware(\App\Http\Middleware\EnsureIsAdmin::class);
```

---

## Registering your own alias

In `bootstrap/app.php`:

```php
->withMiddleware(function (Middleware $middleware): void {
    $middleware->redirectGuestsTo(fn (Request $request) => route('login'));

    // Register a custom alias
    $middleware->alias([
        'admin' => \App\Http\Middleware\EnsureIsAdmin::class,
    ]);
})
```

## Example `EnsureIsAdmin` middleware class

```php
<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnsureIsAdmin
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Not logged in, or logged in but not admin
        if (!Auth::check() || !Auth::user()->is_admin || Auth::user()->credits < 100) {

            abort(403, 'Unauthorized.');
        }

        return $next($request);
    }
}
```

If `is_admin` is stored differently (e.g., `role === 'admin'`), swap the condition accordingly.

Then use it like `->middleware('admin')` in routes.

---

## Other common middleware scenarios

| Alias | Purpose |
|---|---|
| `'auth'` | Must be logged in |
| `'guest'` | Must be a guest (redirects logged-in users away from `/login`) |
| `'verified'` | Must have a verified email |
| `'throttle:60,1'` | Rate limit (60 req/min) |
| `'signed'` | URL must have a valid signature (e.g. email links) |

---

## Admin-only route access

`bootstrap/app.php` is not the right place for this — it only configures global middleware behavior. For admin-only routes you have two main options:

### Option 1: Custom Middleware (most common)

Create a middleware that checks the user's role:

```php
// app/Http/Middleware/EnsureIsAdmin.php
public function handle(Request $request, Closure $next)
{
    if (!Auth::check() || !Auth::user()->is_admin) {
        abort(403);
    }
    return $next($request);
}
```

Register the alias in `bootstrap/app.php`:
```php
$middleware->alias(['admin' => \App\Http\Middleware\EnsureIsAdmin::class]);
```

Then use it in routes:
```php
Route::get('/admin', [AdminController::class, 'index'])->middleware(['auth', 'admin']);
```

### Option 2: Gates / Policies (Laravel's authorization system)

More suited for fine-grained per-model permissions rather than blanket route protection:

```php
// In a controller
public function index()
{
    Gate::authorize('admin'); // throws 403 if not authorized
}
```

### Which to use?

| Scenario | Use |
|---|---|
| Block entire routes/sections for non-admins | Custom middleware |
| "Can this user edit **this specific** city?" | Gates / Policies |

For simple admin route protection, **custom middleware is the standard approach**.
