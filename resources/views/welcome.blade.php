@extends('layouts.app')

@section('title', 'Auth Wizards')

@section('content')
    <section class="grid gap-6 lg:grid-cols-[1.35fr_0.85fr]">
        <div class="rounded-3xl border border-slate-200 bg-white p-8 shadow-sm">
            <p class="text-sm font-semibold uppercase tracking-[0.3em] text-emerald-600">Course Build</p>
            <h1 class="mt-4 text-4xl font-semibold tracking-tight text-slate-900">Laravel authentication without a starter kit.</h1>
            <p class="mt-4 max-w-2xl text-base leading-7 text-slate-600">
                This build follows the course material: login, logout, route protection with <code class="rounded bg-slate-100 px-1 py-0.5 text-sm">auth</code> middleware,
                and navigation that changes based on the authenticated user.
            </p>

            @if (Auth::check())
                <div class="mt-8 rounded-2xl border border-emerald-200 bg-emerald-50 p-5 text-emerald-900">
                    <p class="text-sm font-medium">You are logged in as {{ Auth::user()->name }}.</p>
                    <p class="mt-2 text-sm text-emerald-800">Use the protected cities page to see the middleware result in action.</p>
                    <div class="mt-4 flex flex-wrap gap-3">
                        <a href="{{ route('cities.index') }}" class="inline-flex items-center rounded-full bg-emerald-600 px-4 py-2 text-sm font-semibold text-white transition hover:bg-emerald-500">
                            View Cities
                        </a>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="inline-flex items-center rounded-full border border-emerald-300 px-4 py-2 text-sm font-semibold text-emerald-900 transition hover:border-emerald-400 hover:bg-white">
                                Log Out
                            </button>
                        </form>
                    </div>
                </div>
            @else
                <div class="mt-8 rounded-2xl border border-amber-200 bg-amber-50 p-5 text-amber-950">
                    <p class="text-sm font-medium">Log in to open the protected <code class="rounded bg-amber-100 px-1 py-0.5 text-sm">/cities</code> route.</p>
                    <div class="mt-4 flex flex-wrap gap-3">
                        <a href="{{ route('login') }}" class="inline-flex items-center rounded-full bg-slate-900 px-4 py-2 text-sm font-semibold text-white transition hover:bg-slate-700">
                            Log In
                        </a>
                        <a href="{{ route('register') }}" class="inline-flex items-center rounded-full border border-slate-300 px-4 py-2 text-sm font-semibold text-slate-900 transition hover:border-slate-400 hover:bg-slate-50">
                            Register
                        </a>
                    </div>
                </div>
            @endif
        </div>

        <aside class="rounded-3xl border border-slate-200 bg-slate-950 p-8 text-slate-50 shadow-sm">
            <h2 class="text-lg font-semibold tracking-tight">Demo account</h2>
            <dl class="mt-5 space-y-4 text-sm">
                <div>
                    <dt class="text-slate-400">Email</dt>
                    <dd class="mt-1 font-medium">test@example.com</dd>
                </div>
                <div>
                    <dt class="text-slate-400">Password</dt>
                    <dd class="mt-1 font-medium">password</dd>
                </div>
            </dl>
            <p class="mt-6 text-sm leading-6 text-slate-300">
                The seeded user and cities make the course flow visible immediately after running the database migration and seeder.
            </p>
        </aside>
    </section>
@endsection