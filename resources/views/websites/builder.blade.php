<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AI Website Builder</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-50 min-h-screen text-slate-900">
    <div class="max-w-4xl mx-auto px-6 py-12">
        <a href="/" class="text-indigo-600 text-sm font-semibold">&larr; Dashboard</a>

        <div class="mt-8 bg-white border border-slate-200 rounded-2xl p-8">
            <p class="text-sm font-semibold text-indigo-600">AI WEBSITE BUILDER</p>
            <h1 class="text-3xl font-bold mt-3">{{ $business->business_name }}</h1>
            <p class="text-slate-500 mt-2">{{ $business->city }}</p>

            @if (session('error'))
                <div class="mt-4 rounded-lg bg-red-50 border border-red-200 p-4 text-sm text-red-700">
                    {{ session('error') }}
                </div>
            @endif

            @if (session('success'))
                <div class="mt-4 rounded-lg bg-green-50 border border-green-200 p-4 text-sm text-green-700">
                    {{ session('success') }}
                </div>
            @endif

            <div class="mt-8">
                <h2 class="text-lg font-bold">Business information saved</h2>
                <p class="text-sm text-slate-500 mt-2">
                    Your uploaded documents and business details are ready for AI generation.
                </p>
            </div>

            <div class="mt-6 bg-slate-50 rounded-xl p-5">
                <h3 class="font-semibold">Uploaded files</h3>
                @forelse ($business->files as $file)
                    <div class="flex justify-between gap-4 text-sm py-2 border-b border-slate-200">
                        <span>{{ $file->original_name }}</span>
                        <span class="text-slate-500">{{ $file->extraction_status }}</span>
                    </div>
                @empty
                    <p class="text-sm text-slate-500 mt-2">No files uploaded.</p>
                @endforelse
            </div>

            <form action="{{ route('websites.generate', $business) }}" method="POST" class="mt-8">
                @csrf
                <button type="submit"
                    class="w-full bg-indigo-600 hover:bg-indigo-700 text-white font-semibold p-4 rounded-xl">
                    Generate My Website with AI
                </button>
            </form>
        </div>
    </div>
</body>
</html>
