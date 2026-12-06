<?php

namespace App\Http\Controllers;

use App\Models\Business;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;

class WebsiteEditorController extends Controller
{
    public function edit(Business $business)
    {
        $website = $business->website;

        if (!$website) {
            return redirect()->route('websites.builder', $business)
                ->with('error', 'Generate your website first.');
        }

        return view('websites.edit', compact('business', 'website'));
    }

    public function update(Request $request, Business $business)
    {
        $website = $business->website;

        if (!$website) {
            return redirect()->route('websites.builder', $business)
                ->with('error', 'Generate your website first.');
        }

        $validated = $request->validate([
            'headline' => 'required|string|max:255',
            'subheadline' => 'nullable|string|max:1000',
            'about_title' => 'required|string|max:255',
            'about_content' => 'nullable|string|max:5000',
            'services_json' => 'required|json',
            'footer_text' => 'nullable|string|max:1000',
        ]);

        $services = json_decode($validated['services_json'], true);

        if (!is_array($services) || !array_is_list($services)) {
            throw ValidationException::withMessages([
                'services_json' => 'Services must be a JSON array.',
            ]);
        }

        Validator::make(
            ['services' => $services],
            [
                'services' => 'array',
                'services.*' => 'array',
                'services.*.name' => 'required|string|max:255',
                'services.*.description' => 'nullable|string|max:2000',
            ]
        )->validate();

        $data = $website->site_data ?? [];

        $data['hero'] = array_merge($data['hero'] ?? [], [
            'headline' => $validated['headline'],
            'subheadline' => $validated['subheadline'] ?? null,
        ]);

        $data['about'] = array_merge($data['about'] ?? [], [
            'title' => $validated['about_title'],
            'content' => $validated['about_content'] ?? null,
        ]);

        $data['services'] = $services;

        $data['footer'] = array_merge($data['footer'] ?? [], [
            'text' => $validated['footer_text'] ?? '',
        ]);

        $website->update(['site_data' => $data]);

        return redirect()->route('websites.preview', $business)
            ->with('success', 'Website changes saved successfully!');
    }

    public function regenerate(Business $business, string $section, \App\Services\GeminiService $gemini)
    {
        if (!in_array($section, ['hero', 'about', 'services'], true)) {
            abort(404);
        }

        $website = $business->website;

        if (!$website) {
            return redirect()->route('websites.builder', $business)
                ->with('error', 'Generate your website first.');
        }

        $data = $website->site_data ?? [];
        $existing = $data[$section] ?? [];

        $businessFacts = [
            'business_name' => $business->business_name,
            'city' => $business->city,
            'description' => $business->description,
            'website_url' => $business->website_url,
            'instagram_url' => $business->instagram_url,
            'facebook_url' => $business->facebook_url,
            'google_business_url' => $business->google_business_url,
        ];

        $sourceText = $business->files()
            ->where('extraction_status', 'completed')
            ->whereNotNull('extracted_text')
            ->where('extracted_text', '!=', '')
            ->pluck('extracted_text')
            ->implode("\n\n");

        $sourceText = mb_substr($sourceText, 0, 12000);

        $schemas = [
            'hero' => '{"headline":"...","subheadline":"..."}',
            'about' => '{"title":"...","content":"..."}',
            'services' => '[{"name":"...","description":"..."}]',
        ];

        $prompt = "You are editing one section of a business website.\n"
            . "Return valid JSON only. Do not use Markdown fences.\n"
            . "Never invent facts, services, addresses, contact details, awards, or claims.\n"
            . "Use only the supplied business information, uploaded source text, and existing section.\n"
            . "Rewrite the existing content clearly without adding unsupported facts.\n"
            . "If information is insufficient, preserve the existing factual content rather than guessing.\n"
            . "Do not modify or generate other website sections.\n\n"
            . "SECTION: " . $section . "\n"
            . "REQUIRED JSON SHAPE: " . $schemas[$section] . "\n\n"
            . "BUSINESS INFORMATION:\n"
            . json_encode($businessFacts, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) . "\n\n"
            . "UPLOADED SOURCE TEXT:\n" . $sourceText . "\n\n"
            . "EXISTING SECTION:\n"
            . json_encode($existing, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);

        try {
            $raw = $gemini->generateText($prompt);
            $clean = trim($raw);
            $clean = preg_replace('/^\s*```(?:json)?\s*|\s*```\s*$/i', '', $clean);

            $generated = json_decode($clean, true);

            if (!is_array($generated) || json_last_error() !== JSON_ERROR_NONE) {
                return back()->with('error', 'AI returned invalid JSON. Please try again.');
            }

            if ($section === 'hero') {
                if (
                    !isset($generated['headline']) ||
                    !is_string($generated['headline']) ||
                    trim($generated['headline']) === '' ||
                    !isset($generated['subheadline']) ||
                    !is_string($generated['subheadline'])
                ) {
                    return back()->with('error', 'AI returned an invalid Hero section. Please try again.');
                }
            }

            if ($section === 'about') {
                if (
                    !isset($generated['title']) ||
                    !is_string($generated['title']) ||
                    trim($generated['title']) === '' ||
                    !isset($generated['content']) ||
                    !is_string($generated['content'])
                ) {
                    return back()->with('error', 'AI returned an invalid About section. Please try again.');
                }
            }

            if ($section === 'services') {
                if (!array_is_list($generated)) {
                    return back()->with('error', 'AI returned an invalid Services list. Please try again.');
                }

                foreach ($generated as $service) {
                    if (
                        !is_array($service) ||
                        !isset($service['name']) ||
                        !is_string($service['name']) ||
                        trim($service['name']) === '' ||
                        !isset($service['description']) ||
                        !is_string($service['description'])
                    ) {
                        return back()->with('error', 'AI returned invalid service details. Please try again.');
                    }
                }
            }

            $data[$section] = $generated;
            $website->update(['site_data' => $data]);

            return redirect()->route('websites.edit', $business)
                ->with('success', ucfirst($section) . ' section regenerated successfully!');
        } catch (\Throwable $e) {
            \Illuminate\Support\Facades\Log::error('Website section regeneration failed', [
                'business_id' => $business->id,
                'section' => $section,
                'error' => $e->getMessage(),
            ]);

            return back()->with('error', 'AI regeneration failed. Check your Gemini configuration and try again.');
        }
    }
}