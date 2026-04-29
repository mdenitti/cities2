@extends('layouts.app')

@section('title', 'Cities')

@section('content')
    <section class="overflow-hidden rounded-3xl border border-slate-200 bg-white shadow-sm">
        <div class="border-b border-slate-200 px-6 py-5">
            <p class="text-sm font-semibold uppercase tracking-[0.3em] text-emerald-600">Protected Route</p>
            <h1 class="mt-2 text-2xl font-semibold tracking-tight text-slate-950">Cities</h1>
            <p class="mt-1 text-sm text-slate-500">This page is available only for authenticated users.</p>
        </div>

        <div class="divide-y divide-slate-200">
            @forelse ($cities as $city)
                <div class="px-6 py-4">
                    <p class="font-medium text-slate-800">{{ $city->name }}</p>
                </div>
            @empty
                <div class="px-6 py-8 text-sm text-slate-500">No cities found.</div>
            @endforelse
        </div>

        <div class="border-t border-slate-200 px-6 py-4">
            {{ $cities->links() }}
        </div>
    </section>
@endsection