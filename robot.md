# Robot Notes

## Scope of the course material

- Build authentication without a starter kit.
- Add login and logout functionality.
- Protect routes with the `auth` middleware.
- Show different navigation and welcome-page content based on authentication status.

## Core concepts

### `Auth::attempt()`

- `Auth::attempt()` tries to authenticate a user with the provided email and password.
- The second argument enables the "Remember Me" cookie when the checkbox is filled.
- A successful login returns `true`; a failed login returns `false`.

### Session security after login

- Regenerate the session after login with `$request->session()->regenerate()`.
- The course frames this as protection against session fixation attacks.

### Logout flow

- Call `Auth::logout()`.
- Invalidate the session.
- Regenerate the CSRF token.
- Use a `POST` request for logout, not `GET`.

### Route protection

- Add `->middleware('auth')` to routes that require a logged-in user.
- The protected example in the course is the `/cities` route.
- The purpose is simple: unauthenticated users should be sent to the login page.

### Authentication-aware UI

- Use `Auth::check()` to decide what the visitor should see.
- Use `Auth::user()` to show the logged-in user's name.
- Show sign-in and sign-up links for guests.
- Show a greeting and logout action for authenticated users.

## Laravel 13 note from the course

- The default `auth` middleware is still provided by Laravel itself.
- The course points students to `vendor/laravel/framework/src/Illuminate/Auth/Middleware/Authenticate.php` for the underlying behavior.
- The course does not teach creating a new custom authentication system.

## Do

- Use Laravel's built-in `Auth` facade.
- Validate login input.
- Use `redirect()->intended(...)` so the user returns to the page they originally wanted.
- Use named routes such as `route('login')` and `route('logout')`.
- Use `@csrf` in forms.
- Show authentication errors in the Blade view.

## Do not

- Store passwords in plain text.
- Forget route protection on sensitive pages.
- Hard-code redirects without a fallback.
- Skip session invalidation and token regeneration on logout.
- Use `GET` for logout.
- Expose sensitive information in views.
- Reinvent authentication when Laravel already provides the needed tools.

## Important distinction

- Authentication answers who the user is.
- Authorization answers what the user can do.
- The course explicitly warns students not to confuse the two.