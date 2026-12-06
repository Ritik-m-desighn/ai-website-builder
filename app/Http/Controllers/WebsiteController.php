<?php

namespace App\Http\Controllers;

use App\Models\Business;
use App\Services\PdfTextExtractor;
use App\Services\CsvTextExtractor;
use App\Services\XlsxTextExtractor;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class WebsiteController extends Controller
{
    public function create()
    {
        return view('websites.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'business_name' => 'required|string|max:255',
            'city' => 'required|string|max:255',
            'description' => 'nullable|string',
            'website_url' => 'nullable|url|max:255',
            'instagram_url' => 'nullable|url|max:255',
            'facebook_url' => 'nullable|url|max:255',
            'google_business_url' => 'nullable|url|max:255',
            'files' => 'nullable|array',
            'files.*' => 'file|mimes:pdf,jpg,jpeg,png,webp,csv,xlsx|max:10240',
        ]);

        $business = Business::create(
            collect($validated)->except('files')->all()
        );

        if ($request->hasFile('files')) {
            foreach ($request->file('files') as $file) {
                $path = $file->store(
                    'business-files/' . $business->id,
                    'public'
                );

                $businessFile = $business->files()->create([
                    'original_name' => $file->getClientOriginalName(),
                    'file_path' => $path,
                    'mime_type' => $file->getMimeType(),
                    'size_bytes' => $file->getSize(),
                    'extraction_status' => 'not_applicable',
                ]);

                try {
                    $extension = strtolower($file->getClientOriginalExtension());
                    $fullPath = Storage::disk('public')->path($path);

                    $text = match ($extension) {
                        'pdf' => app(PdfTextExtractor::class)->extract($fullPath),
                        'csv' => app(CsvTextExtractor::class)->extract($fullPath),
                        'xlsx' => app(XlsxTextExtractor::class)->extract($fullPath),
                        default => null,
                    };

                    if ($text !== null) {
                        $businessFile->update([
                            'extracted_text' => $text,
                            'extraction_status' => 'completed',
                            'extraction_error' => null,
                        ]);
                    }
                } catch (\Throwable $e) {
                    $businessFile->update([
                        'extraction_status' => 'failed',
                        'extraction_error' => $e->getMessage(),
                    ]);
                }
            }
        }

        return redirect()->route('websites.builder', $business)
            ->with('success', 'Business details and files saved successfully!');
    }
}