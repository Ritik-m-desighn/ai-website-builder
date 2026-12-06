<?php

namespace App\Http\Controllers;

use App\Models\Business;
use App\Models\Website;

class PublishingController extends Controller
{
    public function publish(Business $business)
    {
        $website = $business->website;

        if (!$website) {
            return redirect()->route('websites.builder', $business)
                ->with('error', 'Generate your website first.');
        }

        if (empty($website->site_data)) {
            return back()->with('error', 'Generate website content before publishing.');
        }

        $website->update([
            'status' => 'published',
            'published_at' => now(),
        ]);

        return back()->with('success', 'Website published successfully!');
    }

    public function unpublish(Business $business)
    {
        $website = $business->website;

        if (!$website) {
            return back()->with('error', 'Website not found.');
        }

        $website->update([
            'status' => 'draft',
            'published_at' => null,
        ]);

        return back()->with('success', 'Website unpublished. Its public URL is no longer available.');
    }

    public function show(string $slug)
    {
        $website = Website::where('slug', $slug)
            ->where('status', 'published')
            ->whereNotNull('published_at')
            ->with('business')
            ->firstOrFail();

        $business = $website->business;

        return view('websites.preview', [
            'business' => $business,
            'website' => $website,
            'isPublic' => true,
        ]);
    }
}