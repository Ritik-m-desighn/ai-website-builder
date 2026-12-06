<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Website - {{ $business->business_name }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-100 min-h-screen text-slate-900">

<div class="max-w-3xl mx-auto px-6 py-10">

    <a href="{{ route('websites.preview', $business) }}"
       class="text-indigo-600 font-semibold text-sm">← Back to Preview</a>

    <div class="mt-6 bg-white border rounded-2xl p-8">
        <p class="text-sm text-indigo-600 font-semibold">AI WEBSITE BUILDER</p>
        <h1 class="text-3xl font-bold mt-2">Edit your website</h1>
        <p class="text-slate-500 mt-2">{{ $business->business_name }}</p>

        @if ($errors->any())
            <div class="mt-6 bg-red-50 border border-red-200 text-red-700 p-4 rounded-lg">
                <p class="font-semibold">Please correct these errors:</p>
                <ul class="list-disc ml-5 mt-2 text-sm">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

            <div class="bg-indigo-50 border border-indigo-100 rounded-xl p-5 mb-6">
        <h2 class="font-bold text-lg mb-3">AI Section Regeneration</h2>
        <p class="text-sm text-slate-600 mb-4">Regenerate one section using your business information and successfully extracted documents.</p>

        <div class="flex flex-wrap gap-3">
            <form method="POST" action="{{ route('websites.regenerate', ['business' => $business->id, 'section' => 'hero']) }}">
                @csrf
                <button type="submit" class="bg-indigo-600 text-white px-4 py-2 rounded-lg">Regenerate Hero with AI</button>
            </form>

            <form method="POST" action="{{ route('websites.regenerate', ['business' => $business->id, 'section' => 'about']) }}">
                @csrf
                <button type="submit" class="bg-indigo-600 text-white px-4 py-2 rounded-lg">Regenerate About with AI</button>
            </form>

            <form method="POST" action="{{ route('websites.regenerate', ['business' => $business->id, 'section' => 'services']) }}">
                @csrf
                <button type="submit" class="bg-indigo-600 text-white px-4 py-2 rounded-lg">Regenerate Services with AI</button>
            </form>
        </div>
    </div>

    @if (session('success'))
        <div class="bg-green-100 text-green-800 p-3 rounded-lg mb-4">{{ session('success') }}</div>
    @endif

    @if (session('error'))
        <div class="bg-red-100 text-red-800 p-3 rounded-lg mb-4">{{ session('error') }}</div>
    @endif
<form action="{{ route('websites.update', $business) }}"
              method="POST" class="mt-8 space-y-7">
            @csrf
            @method('PUT')

            <section>
                <h2 class="text-xl font-bold mb-4">Hero Section</h2>

                <label class="block font-semibold text-sm mb-2">Headline</label>
                <input name="headline" required maxlength="255"
                    value="{{ old('headline', $website->site_data['hero']['headline'] ?? '') }}"
                    class="w-full border rounded-lg p-3">

                <label class="block font-semibold text-sm mt-4 mb-2">Subheadline</label>
                <textarea name="subheadline" rows="3"
                    class="w-full border rounded-lg p-3">{{ old('subheadline', $website->site_data['hero']['subheadline'] ?? '') }}</textarea>
            </section>

            <hr>

            <section>
                <h2 class="text-xl font-bold mb-4">About Section</h2>

                <label class="block font-semibold text-sm mb-2">Title</label>
                <input name="about_title" required maxlength="255"
                    value="{{ old('about_title', $website->site_data['about']['title'] ?? 'About Us') }}"
                    class="w-full border rounded-lg p-3">

                <label class="block font-semibold text-sm mt-4 mb-2">Content</label>
                <textarea name="about_content" rows="5"
                    class="w-full border rounded-lg p-3">{{ old('about_content', $website->site_data['about']['content'] ?? '') }}</textarea>
            </section>

            <hr>

            <section>
                <h2 class="text-xl font-bold mb-2">Services</h2>
                <p class="text-sm text-slate-500 mb-3">
                    Edit services as a JSON array. Each service needs a name and optional description.
                </p>

                <textarea name="services_json" rows="9" required
                    class="w-full border rounded-lg p-3 font-mono text-sm">{{ old('services_json', json_encode($website->site_data['services'] ?? [], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE)) }}</textarea>
            </section>

            <hr>

            <section>
                <h2 class="text-xl font-bold mb-4">Footer</h2>
                <label class="block font-semibold text-sm mb-2">Footer text</label>
                <input name="footer_text" maxlength="1000"
                    value="{{ old('footer_text', $website->site_data['footer']['text'] ?? '') }}"
                    class="w-full border rounded-lg p-3">
            </section>

            <button type="submit"
                class="w-full bg-indigo-600 hover:bg-indigo-700 text-white font-bold p-4 rounded-xl">
                Save Website Changes
            </button>
        </form>
    </div>
</div>
</body>
</html>