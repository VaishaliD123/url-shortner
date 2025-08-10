<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Url;

class UrlController extends Controller
{
    // Show the form
    public function index()
    {
        return view('welcome');
    }

    // Handle form submission and create short URL
    public function shorten(Request $request)
    {
        $request->validate([
            'original_url' => 'required|url'
        ]);

        // Create unique 6 char code
        $shortCode = substr(md5(time()), 0, 6);

        $url = Url::create([
            'original_url' => $request->original_url,
            'short_code' => $shortCode
        ]);

        $shortUrl = url($shortCode);

        return view('welcome', compact('shortUrl'));
    }

    // Redirect short URL to original URL
    public function redirectToOriginal($shortCode)
{
    $url = Url::where('short_code', $shortCode)->first();

    if (!$url) {
        abort(404);
    }

    // Increase visits count
    $url->increment('visits');

    return redirect($url->original_url);
}

}
