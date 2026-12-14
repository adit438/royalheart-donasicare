<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\AdminActivity;
use App\Models\WebsiteSetting;
use App\Models\Donation;
use App\Models\Campaign;
use App\Models\Category;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class AdminController extends Controller
{
    public function dashboard()
    {
        return redirect()->route('dashboard');
    }

    public function users(Request $request)
    {
        $query = User::latest();

        if ($request->filled('search')) {
            $s = $request->search;
            $query->where('name', 'like', "%{$s}%")->orWhere('email', 'like', "%{$s}%");
        }

        $users = $query->paginate(10)->withQueryString();
        return view('admin.users', compact('users'));
    }

    public function userStore(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email',
            'password' => 'required|string|min:6',
            'role' => 'required|in:admin,superadmin,staff',
            'phone' => 'nullable|string|max:50',
            'status' => 'required|in:active,inactive',
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role' => $validated['role'],
            'phone' => $validated['phone'] ?? null,
            'status' => $validated['status'],
            'avatar' => 'admin/images/avatars/01.png',
        ]);

        AdminActivity::create([
            'user_id' => auth()->id() ?? 1,
            'action' => 'Tambah Admin',
            'module' => 'Manajemen Admin',
            'description' => "Menambahkan admin baru: {$user->name} ({$user->role})",
            'ip_address' => $request->ip(),
        ]);

        return back()->with('success', 'Akun admin berhasil ditambahkan.');
    }

    public function userUpdate(Request $request, $id)
    {
        $user = User::findOrFail($id);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => "required|email|max:255|unique:users,email,{$id}",
            'password' => 'nullable|string|min:6',
            'role' => 'required|in:admin,superadmin,staff',
            'phone' => 'nullable|string|max:50',
            'status' => 'required|in:active,inactive',
        ]);

        $user->name = $validated['name'];
        $user->email = $validated['email'];
        if (!empty($validated['password'])) {
            $user->password = Hash::make($validated['password']);
        }
        $user->role = $validated['role'];
        $user->phone = $validated['phone'] ?? null;
        $user->status = $validated['status'];
        $user->save();

        AdminActivity::create([
            'user_id' => auth()->id() ?? 1,
            'action' => 'Update Admin',
            'module' => 'Manajemen Admin',
            'description' => "Memperbarui data akun admin: {$user->name}",
            'ip_address' => $request->ip(),
        ]);

        return back()->with('success', 'Data admin berhasil diperbarui.');
    }

    public function userDestroy(Request $request, $id)
    {
        $user = User::findOrFail($id);
        if ($user->id === (auth()->id() ?? 1) || $user->role === 'superadmin') {
            return back()->with('error', 'Akun Super Admin utama tidak dapat dihapus.');
        }

        $name = $user->name;
        $user->delete();

        AdminActivity::create([
            'user_id' => auth()->id() ?? 1,
            'action' => 'Hapus Admin',
            'module' => 'Manajemen Admin',
            'description' => "Menghapus akun admin: {$name}",
            'ip_address' => $request->ip(),
        ]);

        return back()->with('success', "Akun admin {$name} berhasil dihapus.");
    }

    public function activities(Request $request)
    {
        $query = AdminActivity::with('user')->latest();

        if ($request->filled('module')) {
            $query->where('module', $request->module);
        }

        if ($request->filled('search')) {
            $s = $request->search;
            $query->where('description', 'like', "%{$s}%")
                ->orWhere('action', 'like', "%{$s}%");
        }

        $activities = $query->paginate(20)->withQueryString();
        $modules = AdminActivity::select('module')->distinct()->pluck('module');

        return view('admin.activities', compact('activities', 'modules'));
    }

    public function settings()
    {
        $settings = WebsiteSetting::all()->pluck('value', 'key');
        return view('admin.settings', compact('settings'));
    }

    public function settingsUpdate(Request $request)
    {
        $data = $request->except(['_token']);

        foreach ($data as $key => $value) {
            WebsiteSetting::set($key, $value);
        }

        AdminActivity::create([
            'user_id' => auth()->id() ?? 1,
            'action' => 'Update Pengaturan',
            'module' => 'Pengaturan Website',
            'description' => 'Memperbarui konfigurasi website DonasiCare.',
            'ip_address' => $request->ip(),
        ]);

        return back()->with('success', 'Pengaturan website DonasiCare berhasil disimpan.');
    }

    public function reports(Request $request)
    {
        $startDate = $request->input('start_date', now()->startOfMonth()->toDateString());
        $endDate = $request->input('end_date', now()->endOfMonth()->toDateString());

        $donations = Donation::with('campaign')
            ->where('status', 'verified')
            ->whereDate('created_at', '>=', $startDate)
            ->whereDate('created_at', '<=', $endDate)
            ->latest()
            ->paginate(15)
            ->withQueryString();

        $totalPeriod = Donation::where('status', 'verified')
            ->whereDate('created_at', '>=', $startDate)
            ->whereDate('created_at', '<=', $endDate)
            ->sum('amount');

        $countPeriod = Donation::where('status', 'verified')
            ->whereDate('created_at', '>=', $startDate)
            ->whereDate('created_at', '<=', $endDate)
            ->count();

        $byMethod = Donation::select('payment_method', DB::raw('SUM(amount) as total'), DB::raw('COUNT(id) as count'))
            ->where('status', 'verified')
            ->whereDate('created_at', '>=', $startDate)
            ->whereDate('created_at', '<=', $endDate)
            ->groupBy('payment_method')
            ->get();

        return view('admin.reports', compact('donations', 'startDate', 'endDate', 'totalPeriod', 'countPeriod', 'byMethod'));
    }

    public function help()
    {
        return view('admin.help');
    }

    public function ecommerceProducts()
    {
        if (view()->exists('admin.ecommerce-products')) {
            return view('admin.ecommerce-products');
        }
        return redirect()->route('dashboard');
    }

    public function ecommerceOrderDetails()
    {
        if (view()->exists('admin.ecommerce-order-details')) {
            return view('admin.ecommerce-order-details');
        }
        return redirect()->route('dashboard');
    }

    public function pricingTable()
    {
        return view('admin.pricing-table');
    }

    public function tableBasic()
    {
        return view('admin.table-basic-table');
    }

    public function tableDatatable()
    {
        return view('admin.table-datatable');
    }

    public function timeline()
    {
        return view('admin.timeline');
    }

    public function userProfile()
    {
        return view('admin.user-profil');
    }

    public function widgetData()
    {
        return view('admin.widget-data');
    }

    public function widgetStatic()
    {
        return view('admin.widget-static');
    }

    public function starterPage()
    {
        return view('admin.pages-starter-page');
    }

    public function error403()
    {
        return view('admin.pages-error-403');
    }

    public function error404()
    {
        return view('admin.pages-error-404');
    }

    public function error500()
    {
        return view('admin.pages-error-500');
    }

    public function search(Request $request): JsonResponse
    {
        $q = trim((string) $request->query('q', ''));

        $campaignsQuery = Campaign::with('category')->latest();
        $donationsQuery = Donation::with('campaign')->latest();

        if ($q !== '') {
            $campaignsQuery->where(function ($query) use ($q): void {
                $query->where('title', 'like', "%{$q}%")
                    ->orWhere('short_description', 'like', "%{$q}%")
                    ->orWhere('slug', 'like', "%{$q}%");
            });

            $donationsQuery->where(function ($query) use ($q): void {
                $query->where('donation_code', 'like', "%{$q}%")
                    ->orWhere('midtrans_order_id', 'like', "%{$q}%")
                    ->orWhere('receipt_number', 'like', "%{$q}%")
                    ->orWhere('donor_name', 'like', "%{$q}%")
                    ->orWhere('donor_email', 'like', "%{$q}%");
            });
        }

        $campaigns = $campaignsQuery->take(5)->get()->map(function (Campaign $c): array {
            return [
                'id' => $c->id,
                'title' => $c->title,
                'category' => $c->category->name ?? 'Umum',
                'collected' => 'Rp ' . number_format((float) $c->collected_amount, 0, ',', '.'),
                'url' => route('admin.campaigns.edit', $c->id),
            ];
        });

        $donations = $donationsQuery->take(5)->get()->map(function (Donation $d): array {
            return [
                'id' => $d->id,
                'code' => $d->donation_code,
                'donor_name' => $d->donor_name,
                'amount' => 'Rp ' . number_format((float) $d->amount, 0, ',', '.'),
                'status' => $d->status,
                'url' => route('admin.payments.verification', ['search' => $d->donation_code]),
            ];
        });

        return response()->json([
            'campaigns' => $campaigns,
            'donations' => $donations,
        ]);
    }
}
