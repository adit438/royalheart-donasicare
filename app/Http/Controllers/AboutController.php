<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\WebsiteSetting;
use App\Models\Campaign;
use App\Models\Donation;

class AboutController extends Controller
{
    public function index()
    {
        $aboutTitle = WebsiteSetting::get('about_title', 'Membangun Harapan Melalui Kebaikan Nyata');
        $aboutDescription = WebsiteSetting::get('about_description', 'DonasiCare adalah platform filantropi digital modern yang menghubungkan jutaan orang baik dengan mereka yang membutuhkan.');
        $vision = WebsiteSetting::get('vision', 'Menjadi lembaga filantropi terpercaya di Indonesia.');
        $mission = WebsiteSetting::get('mission', 'Menyalurkan bantuan kemanusiaan secara amanah.');

        $totalDonations = Donation::where('status', 'verified')->sum('amount');
        $totalCampaigns = Campaign::where('status', 'active')->count();
        $totalBeneficiaries = 12500;

        return view('landing.about', compact(
            'aboutTitle',
            'aboutDescription',
            'vision',
            'mission',
            'totalDonations',
            'totalCampaigns',
            'totalBeneficiaries'
        ));
    }
}
