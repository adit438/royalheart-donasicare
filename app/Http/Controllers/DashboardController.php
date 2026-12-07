<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Donation;
use App\Models\Campaign;
use App\Models\Category;
use App\Models\User;
use App\Models\AdminActivity;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $totalDonation = Donation::where('status', 'verified')->sum('amount');
        $totalDonors = Donation::where('status', 'verified')->distinct('donor_email')->count('donor_email');
        if ($totalDonors === 0) {
            $totalDonors = Donation::where('status', 'verified')->count();
        }
        $activeCampaigns = Campaign::where('status', 'active')->count();
        $successTransactions = Donation::where('status', 'verified')->count();
        $pendingTransactions = Donation::where('status', 'pending')->count();

        $recentDonations = Donation::with('campaign')->latest()->take(7)->get();

        $topCampaigns = Campaign::with('category')
            ->orderByDesc('collected_amount')
            ->take(5)
            ->get();

        $monthlyStats = Donation::select(
            DB::raw('MONTH(created_at) as month_num'),
            DB::raw('MONTHNAME(created_at) as month_name'),
            DB::raw('SUM(CASE WHEN status = "verified" THEN amount ELSE 0 END) as total_amount'),
            DB::raw('COUNT(id) as total_count')
        )
            ->whereYear('created_at', date('Y'))
            ->groupBy('month_num', 'month_name')
            ->orderBy('month_num')
            ->get();

        $chartMonths = [];
        $chartAmounts = [];
        foreach ($monthlyStats as $stat) {
            $chartMonths[] = substr($stat->month_name, 0, 3);
            $chartAmounts[] = (float) $stat->total_amount;
        }

        if (empty($chartMonths)) {
            $chartMonths = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
            $chartAmounts = [0, 0, 0, 0, 0, 0, 0, 0, 0, 0, (float) $totalDonation, 0];
        }

        $categoryStats = Category::withCount('campaigns')
            ->withSum('campaigns', 'collected_amount')
            ->get();

        $recentActivities = AdminActivity::with('user')->latest()->take(5)->get();

        return view('admin.dashboard', compact(
            'totalDonation',
            'totalDonors',
            'activeCampaigns',
            'successTransactions',
            'pendingTransactions',
            'recentDonations',
            'topCampaigns',
            'chartMonths',
            'chartAmounts',
            'categoryStats',
            'recentActivities'
        ));
    }
}
