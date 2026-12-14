<?php

namespace App\Http\Controllers;

use App\Models\Campaign;
use App\Models\Donation;
use App\Models\Event;
use Illuminate\Http\Request;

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
        $keyword = trim((string) $request->input('keyword', $request->input('s', '')));
        $campaigns = collect();
        $donations = collect();
        $events = collect();

        if ($keyword !== '') {
            $campaigns = Campaign::with('category')
                ->where(function ($q) use ($keyword) {
                    $q->where('title', 'like', "%{$keyword}%")
                        ->orWhere('short_description', 'like', "%{$keyword}%")
                        ->orWhere('description', 'like', "%{$keyword}%")
                        ->orWhereHas('category', function ($cq) use ($keyword) {
                            $cq->where('name', 'like', "%{$keyword}%");
                        });
                })
                ->latest()
                ->take(9)
                ->get();

            $donations = Donation::with('campaign')
                ->where('status', 'verified')
                ->where(function ($q) use ($keyword) {
                    $q->where('donation_code', 'like', "%{$keyword}%")
                        ->orWhere('receipt_number', 'like', "%{$keyword}%")
                        ->orWhere('midtrans_order_id', 'like', "%{$keyword}%")
                        ->orWhere(function ($dq) use ($keyword) {
                            $dq->where('is_anonymous', false)
                                ->where('donor_name', 'like', "%{$keyword}%");
                        })
                        ->orWhereHas('campaign', function ($cq) use ($keyword) {
                            $cq->where('title', 'like', "%{$keyword}%");
                        });
                })
                ->latest()
                ->take(9)
                ->get();

            $events = Event::where(function ($q) use ($keyword) {
                $q->where('title', 'like', "%{$keyword}%")
                    ->orWhere('description', 'like', "%{$keyword}%")
                    ->orWhere('location', 'like', "%{$keyword}%");
            })
                ->latest()
                ->take(6)
                ->get();
        }

        return view('landing.search-result', compact('keyword', 'campaigns', 'donations', 'events'));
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
