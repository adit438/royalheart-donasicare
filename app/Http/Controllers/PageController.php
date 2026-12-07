<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Campaign;
use App\Models\Event;

class PageController extends Controller
{
    public function faq()
    {
        return view('landing.faq');
    }

    public function testimonial()
    {
        return view('landing.testimonial');
    }

    public function gallery()
    {
        return view('landing.gallery');
    }

    public function volunteer()
    {
        return view('landing.volunteer');
    }

    public function searchResult(Request $request)
    {
        $keyword = $request->input('keyword', $request->input('s', ''));
        $campaigns = collect();
        $events = collect();

        if (!empty($keyword)) {
            $campaigns = Campaign::where('title', 'like', "%{$keyword}%")
                ->orWhere('description', 'like', "%{$keyword}%")
                ->take(6)
                ->get();

            $events = Event::where('title', 'like', "%{$keyword}%")
                ->orWhere('description', 'like', "%{$keyword}%")
                ->take(4)
                ->get();
        }

        return view('landing.search-result', compact('keyword', 'campaigns', 'events'));
    }

    public function error()
    {
        return view('landing.error');
    }

    public function comingSoon()
    {
        return view('landing.coming-soon');
    }
}
