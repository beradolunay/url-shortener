<?php

namespace App\Http\Controllers;

use App\Models\Url;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class UrlController extends Controller
{
    public function shorten(Request $request)
    {
        $request->validate([
            'url' => 'required|url|max:2048',
        ]);

        $url = Url::create([
            'user_id' => Auth::id(),
            'original_url' => $request->url,
            'short_code' => Url::generateShortCode(),
        ]);

        $shortUrl = url('/' . $url->short_code);

        if ($request->expectsJson()) {
            return response()->json([
                'short_url' => $shortUrl,
                'short_code' => $url->short_code,
            ]);
        }

        return redirect()->route('home')->with([
            'short_url' => $shortUrl,
        ]);
    }

    public function redirect(string $code)
    {
        $url = Url::where('short_code', $code)->firstOrFail();
        $url->increment('clicks');

        return redirect()->away($url->original_url);
    }

    public function index()
    {
        $urls = Auth::check()
            ? Url::where('user_id', Auth::id())->latest()->paginate(5)
            : Url::whereNull('id')->paginate(5);

        return view('links', compact('urls'));
    }

    public function destroy(Url $url)
    {
        if ($url->user_id !== Auth::id()) {
            abort(403);
        }

        $url->delete();

        return redirect()->route('links')->with('success', 'Link başarıyla silindi.');
    }
}
