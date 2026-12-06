<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AI Builds My Website</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-50 text-slate-900">

<div class="min-h-screen flex">

    <aside class="w-64 bg-white border-r border-slate-200 p-6 hidden md:block">
        <h1 class="text-xl font-bold text-indigo-600 mb-10">AI Builder</h1>

        <nav class="space-y-3 text-sm">
            <a href="/" class="block bg-indigo-50 text-indigo-700 p-3 rounded-xl font-semibold">Dashboard</a>
            <a href="#" class="block p-3 text-slate-500 hover:bg-slate-50 rounded-xl">My Websites</a>
            <a href="#" class="block p-3 text-slate-500 hover:bg-slate-50 rounded-xl">Settings</a>
        </nav>

        <div class="mt-20 p-4 bg-indigo-50 rounded-xl">
            <p class="font-semibold text-sm">Build with AI</p>
            <p class="text-xs text-slate-500 mt-2">Turn your business information into a beautiful website.</p>
        </div>
    </aside>

    <main class="flex-1 p-6 md:p-10 max-w-7xl mx-auto">

        <header class="flex justify-between items-center mb-10">
            <div>
                <p class="text-sm text-slate-500">Workspace / Dashboard</p>
                <h2 class="text-2xl font-bold mt-1">Dashboard</h2>
            </div>
            <div class="w-10 h-10 rounded-full bg-indigo-100 text-indigo-700 flex items-center justify-center font-bold">
                U
            </div>
        </header>

        @if (session('success'))
            <div class="bg-green-50 border border-green-200 text-green-700 p-4 rounded-xl mb-6">
                {{ session('success') }}
            </div>
        @endif

        <section class="bg-gradient-to-r from-indigo-600 to-violet-600 rounded-3xl p-8 md:p-12 text-white mb-10">
            <p class="text-indigo-100 text-sm font-medium mb-3">YOUR AI WEBSITE ASSISTANT</p>
            <h1 class="text-3xl md:text-4xl font-bold max-w-xl">
                Turn your business into a website with AI.
            </h1>
            <p class="text-indigo-100 mt-4 max-w-lg">
                Share your business details, upload your files, and let AI build your website.
            </p>
            <a href="/websites/create" class="inline-block mt-8 bg-white text-indigo-700 px-6 py-3 rounded-xl font-semibold hover:bg-indigo-50">
                + Create New Website
            </a>
        </section>

        <section class="mb-8">
            <div class="flex justify-between items-center mb-5">
                <h3 class="text-xl font-bold">Your Websites</h3>
                <span class="text-sm text-slate-500">{{ $businesses->count() }} projects</span>
            </div>

            @forelse ($businesses as $business)
                <div class="bg-white border border-slate-200 rounded-2xl p-6 mb-4 flex flex-col md:flex-row md:items-center justify-between gap-4">

                    <div>
                        <h4 class="text-lg font-bold">{{ $business->business_name }}</h4>
                        <p class="text-sm text-slate-500 mt-1">{{ $business->city }}</p>
                        <p class="text-xs text-slate-400 mt-2">
                            Created {{ $business->created_at->format('d M Y') }}
                        </p>
                    </div>

                    @if ($business->website)
                        <div class="flex flex-wrap items-center gap-3">
                            <span class="inline-block bg-green-50 text-green-700 text-xs font-semibold px-3 py-2 rounded-lg">
                                Website generated
                            </span>
                            <a href="{{ route('websites.preview', $business) }}"
                               class="text-sm font-semibold text-indigo-600 hover:text-indigo-800">
                                View Website →
                            </a>
                            <a href="{{ route('websites.edit', $business) }}"
                               class="text-sm font-semibold text-slate-600 hover:text-slate-900">
                                Edit
                            </a>
                        </div>
                    @else
                        <span class="inline-block bg-amber-50 text-amber-700 text-xs font-semibold px-3 py-2 rounded-lg">
                            Website not generated
                        </span>
                    @endif

                </div>
            @empty
                <div class="bg-white border border-slate-200 rounded-2xl p-12 text-center">
                    <div class="text-5xl mb-5">+</div>
                    <h4 class="text-lg font-bold">No websites yet</h4>
                    <p class="text-slate-500 text-sm mt-2">
                        Your created websites will appear here.
                    </p>
                    <a href="/websites/create" class="inline-block mt-6 bg-indigo-600 text-white px-5 py-3 rounded-xl text-sm font-semibold">
                        Create your first website
                    </a>
                </div>
            @endforelse

        </section>

    </main>
</div>

</body>
</html>
