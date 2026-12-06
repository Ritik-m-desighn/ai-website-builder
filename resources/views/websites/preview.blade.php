<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $business->business_name }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-100 min-h-screen text-slate-900">

@php
    $data = $website->site_data ?? [];
    $theme = $data['theme'] ?? [];
    $primary = $theme['primary_color'] ?? '#2563eb';
    $secondary = $theme['secondary_color'] ?? '#111827';
    $background = $theme['background_color'] ?? '#ffffff';
    $textColor = $theme['text_color'] ?? '#111827';
    $contact = $data['contact'] ?? [];
@endphp

<div class="max-w-5xl mx-auto px-6 py-10">
    @unless($isPublic ?? false)
        <div class="flex flex-wrap justify-between items-center gap-4 mb-8">
            <div>
                <p class="text-sm text-indigo-600 font-semibold">AI WEBSITE BUILDER</p>
                <h1 class="text-2xl font-bold mt-1">Your website preview</h1>
            </div>
            <div class="flex gap-3">
                <a href="{{ route('websites.edit', $business) }}"
                   class="bg-indigo-600 text-white rounded-lg px-4 py-2 text-sm font-semibold">
                    Edit Website
                </a>
                <a href="{{ route('websites.builder', $business) }}"
                   class="bg-white border rounded-lg px-4 py-2 text-sm font-semibold">
                    Back to Builder
                </a>
            </div>
        </div>

        @if (session('success'))
            <div class="bg-green-100 text-green-800 p-3 rounded-lg mb-4">{{ session('success') }}</div>
        @endif

        @if (session('error'))
            <div class="bg-red-100 text-red-800 p-3 rounded-lg mb-4">{{ session('error') }}</div>
        @endif

        @if ($website->status === 'published')
            <div class="bg-green-50 border border-green-200 rounded-xl p-4 mb-6">
                <p class="font-semibold text-green-800">Your website is live!</p>
                <a class="underline text-indigo-700 break-all" target="_blank" rel="noopener noreferrer"
                   href="{{ route('websites.public', $website->slug) }}">
                    {{ route('websites.public', $website->slug) }}
                </a>
                <form method="POST" action="{{ route('websites.unpublish', $business) }}" class="mt-3">
                    @csrf
                    <button type="submit" class="bg-red-600 text-white rounded-lg px-4 py-2 text-sm">
                        Unpublish Website
                    </button>
                </form>
            </div>
        @else
            <form method="POST" action="{{ route('websites.publish', $business) }}" class="mb-6">
                @csrf
                <button type="submit" class="bg-green-600 text-white rounded-lg px-5 py-3 font-semibold">
                    Publish Website
                </button>
            </form>
        @endif
    @endunless

    <main class="rounded-2xl overflow-hidden shadow-sm border"
          style="background: {{ $background }}; color: {{ $textColor }}">

        <section class="text-center px-6 py-24"
                 style="background: {{ $primary }}; color: white">
            <p class="text-sm uppercase tracking-widest opacity-80">
                {{ $business->business_name }}
            </p>
            <h1 class="text-4xl md:text-5xl font-bold mt-5">
                {{ $data['hero']['headline'] ?? $business->business_name }}
            </h1>
            @if (!empty($data['hero']['subheadline']))
                <p class="max-w-2xl mx-auto mt-5 text-lg opacity-90">
                    {{ $data['hero']['subheadline'] }}
                </p>
            @endif
            @if (!empty($data['hero']['button_text']))
                <a href="#contact"
                   class="inline-block mt-8 bg-white px-7 py-3 rounded-lg font-semibold"
                   style="color: {{ $secondary }}">
                    {{ $data['hero']['button_text'] }}
                </a>
            @endif
        </section>

        <section class="max-w-4xl mx-auto px-8 py-16">
            <h2 class="text-3xl font-bold">
                {{ $data['about']['title'] ?? 'About Us' }}
            </h2>
            <p class="mt-5 text-lg leading-8 whitespace-pre-line">
                {{ $data['about']['content'] ?? $business->description }}
            </p>
        </section>

        @if (!empty($data['services']))
            <section class="px-8 py-16" style="background: #f8fafc">
                <div class="max-w-4xl mx-auto">
                    <h2 class="text-3xl font-bold text-center mb-10"
                        style="color: {{ $secondary }}">Our Services</h2>
                    <div class="grid md:grid-cols-2 gap-6">
                        @foreach ($data['services'] as $service)
                            <div class="bg-white rounded-xl p-6 border">
                                <h3 class="font-bold text-xl">{{ $service['name'] ?? '' }}</h3>
                                <p class="text-slate-600 mt-3">{{ $service['description'] ?? '' }}</p>
                            </div>
                        @endforeach
                    </div>
                </div>
            </section>
        @endif

        <section id="contact" class="px-8 py-16 text-center">
            <h2 class="text-3xl font-bold">Get in Touch</h2>
            <p class="mt-3">{{ $business->business_name }} &middot; {{ $business->city }}</p>

            <div class="flex flex-wrap justify-center gap-5 mt-7 text-sm">
                @foreach ([
                    'website' => 'Website',
                    'instagram' => 'Instagram',
                    'facebook' => 'Facebook',
                    'google_business' => 'Google Business'
                ] as $key => $label)
                    @if (!empty($contact[$key]))
                        <a class="underline" target="_blank" rel="noopener noreferrer"
                           href="{{ $contact[$key] }}">{{ $label }}</a>
                    @endif
                @endforeach
            </div>

            <div class="mt-6 space-y-2 text-sm">
                @if (!empty($contact['phone']))
                    <p>Phone: {{ $contact['phone'] }}</p>
                @endif
                @if (!empty($contact['email']))
                    <p>Email: {{ $contact['email'] }}</p>
                @endif
                @if (!empty($contact['address']))
                    <p>Address: {{ $contact['address'] }}</p>
                @endif
            </div>
        </section>

        <footer class="text-center px-6 py-6 border-t text-sm">
            {{ $data['footer']['text'] ?? $business->business_name }}
        </footer>
    </main>
</div>
</body>
</html>