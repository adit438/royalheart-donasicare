<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Campaign;
use App\Models\Event;
use App\Models\Donation;
use App\Models\WebsiteSetting;

class HomeController extends Controller
{
    public function index()
    {
        $featuredCampaigns = Campaign::with('category')
            ->where('status', 'active')
            ->latest()
            ->take(6)
            ->get();

        $upcomingEvents = Event::where('status', 'upcoming')
            ->latest()
            ->take(4)
            ->get();

        $totalCollected = Donation::where('status', 'verified')->sum('amount');
        $totalDonors = Donation::where('status', 'verified')->count();
        $totalCampaigns = Campaign::where('status', 'active')->count();

        $recentDonations = Donation::with('campaign')
            ->where('status', 'verified')
            ->latest()
            ->take(5)
            ->get();

        return view('landing.home', compact(
            'featuredCampaigns',
            'upcomingEvents',
            'totalCollected',
            'totalDonors',
            'totalCampaigns',
            'recentDonations'
        ));
    }
}
