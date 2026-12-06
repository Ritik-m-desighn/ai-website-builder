<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Website - AI Builder</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-50 min-h-screen text-slate-900">

<div class="max-w-3xl mx-auto px-6 py-12">

    <a href="/" class="text-indigo-600 text-sm font-semibold">&larr; Back to Dashboard</a>

    <h1 class="text-3xl font-bold mt-8">Let's build your website</h1>
    <p class="text-slate-500 mt-2">Tell us about your business. We'll use this information to create your website.</p>

    <form action="{{ route('websites.store') }}" method="POST" enctype="multipart/form-data"
        class="bg-white rounded-2xl border border-slate-200 p-8 mt-8 space-y-6">

        @csrf

        @if ($errors->any())
            <div class="bg-red-50 text-red-700 p-4 rounded-xl">
                Please correct the errors below.
                <ul class="list-disc pl-5 mt-2">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div>
            <h2 class="font-bold text-lg">Business Information</h2>
            <p class="text-sm text-slate-500 mt-1">Start with the basics.</p>
        </div>

        <div>
            <label class="block text-sm font-semibold mb-2">Business Name *</label>
            <input type="text" name="business_name" value="{{ old('business_name') }}"
                placeholder="e.g. Sharma Restaurant"
                class="w-full border border-slate-300 rounded-xl p-3" required>
        </div>

        <div>
            <label class="block text-sm font-semibold mb-2">Business City *</label>
            <input type="text" name="city" value="{{ old('city') }}"
                placeholder="e.g. Mumbai"
                class="w-full border border-slate-300 rounded-xl p-3" required>
        </div>

        <div>
            <label class="block text-sm font-semibold mb-2">Business Description</label>
            <textarea name="description" rows="4"
                placeholder="Tell us what your business does..."
                class="w-full border border-slate-300 rounded-xl p-3">{{ old('description') }}</textarea>
        </div>

        <hr>

        <div>
            <h2 class="font-bold text-lg">Online Presence</h2>
            <p class="text-sm text-slate-500 mt-1">Share any links you have. All fields are optional.</p>
        </div>

        @foreach ([
            'website_url' => 'Website URL',
            'instagram_url' => 'Instagram URL',
            'facebook_url' => 'Facebook URL',
            'google_business_url' => 'Google Business Listing URL'
        ] as $field => $label)

            <div>
                <label class="block text-sm font-semibold mb-2">{{ $label }}</label>
                <input type="url" name="{{ $field }}" value="{{ old($field) }}"
                    placeholder="https://example.com"
                    class="w-full border border-slate-300 rounded-xl p-3">
            </div>

        @endforeach

        <div>
            <label class="block text-sm font-semibold mb-2">Upload Business Files</label>
            <input type="file" name="files[]" multiple
                accept=".pdf,.jpg,.jpeg,.png,.webp,.csv,.xlsx"
                class="w-full border border-slate-300 rounded-xl p-3">
            <p class="text-xs text-slate-400 mt-2">PDFs, price lists and business photos. File uploads will be connected in a later step.</p>
        </div>

        <button type="submit"
            class="w-full bg-indigo-600 hover:bg-indigo-700 text-white font-semibold p-4 rounded-xl">
            Continue
        </button>

    </form>
</div>
</body>
</html>

