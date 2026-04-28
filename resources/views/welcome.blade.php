<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Cities</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen bg-slate-100 text-slate-900">
    <main class="mx-auto max-w-4xl px-4 py-10 sm:px-6 lg:px-8">
        <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
            <div class="border-b border-slate-200 px-6 py-5">
                <h1 class="text-2xl font-semibold tracking-tight">Cities</h1>
                <p class="mt-1 text-sm text-slate-500">Paginated with Laravel and styled with Tailwind via CDN.</p>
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
        </div>
    </main>
</body>
</html>