<?php

namespace App\Http\Controllers;

use App\Models\AdminActivity;
use App\Models\Campaign;
use App\Models\Donation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class DonateController extends Controller
{
    public function index(Request $request)
    {
        $campaigns = Campaign::where('status', 'active')->get();
        $selectedCampaignId = $request->query('campaign');
        $selectedCampaign = $selectedCampaignId ? Campaign::find($selectedCampaignId) : null;

        return view('landing.donate', compact('campaigns', 'selectedCampaign'));
    }

    public function store(Request $request)
    {
        if ($request->filled('amount') && !is_numeric($request->input('amount'))) {
            $cleanedAmount = preg_replace('/[^0-9]/', '', (string) $request->input('amount'));
            $request->merge([
                'amount' => $cleanedAmount !== '' ? (int) $cleanedAmount : null,
            ]);
        }

        $validated = $request->validate([
            'campaign_id'    => 'nullable|exists:campaigns,id',
            'donor_name'     => 'required|string|max:255',
            'donor_email'    => 'nullable|email|max:255',
            'donor_phone'    => 'nullable|string|max:50',
            'amount'         => 'required|numeric|min:10000',
            'payment_method' => 'required|string|max:100',
            'message'        => 'nullable|string',
            'is_anonymous'   => 'nullable|boolean',
            'payment_proof'  => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:4096',
        ], [
            'amount.required' => 'Nominal donasi wajib diisi.',
            'amount.numeric'  => 'Nominal donasi harus berupa angka.',
            'amount.min'      => 'Minimal donasi adalah Rp 10.000.',
        ]);

        $proofPath = null;
        if ($request->hasFile('payment_proof')) {
            $proofPath = $request->file('payment_proof')->store('proofs', 'public');
        }

        $code = 'DNC-' . date('Ymd') . '-' . strtoupper(Str::random(4));

        Donation::create([
            'donation_code' => $code,
            'campaign_id'   => $validated['campaign_id'] ?? null,
            'donor_name'    => $validated['donor_name'],
            'donor_email'   => $validated['donor_email'] ?? null,
            'donor_phone'   => $validated['donor_phone'] ?? null,
            'amount'        => (int) $validated['amount'],
            'payment_method'=> $validated['payment_method'],
            'payment_proof' => $proofPath,
            'status'        => 'pending',
            'message'       => $validated['message'] ?? null,
            'is_anonymous'  => $request->boolean('is_anonymous'),
        ]);

        return redirect()
            ->route('donate')
            ->with('success', 'Terima kasih atas kebaikan Anda! Donasi Anda sebesar Rp ' . number_format((int) $validated['amount'], 0, ',', '.') . ' dengan kode ' . $code . ' telah tercatat dan sedang menunggu verifikasi.');
    }

    public function adminDonations(Request $request)
    {
        $query = Donation::with('campaign')->latest();

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('campaign_id')) {
            $query->where('campaign_id', $request->campaign_id);
        }

        if ($request->filled('search')) {
            $s = $request->search;
            $query->where(function ($q) use ($s) {
                $q->where('donation_code', 'like', "%{$s}%")
                    ->orWhere('donor_name', 'like', "%{$s}%")
                    ->orWhere('donor_email', 'like', "%{$s}%")
                    ->orWhereHas('campaign', function ($cq) use ($s) {
                        $cq->where('title', 'like', "%{$s}%");
                    });
            });
        }

        $donations = $query->paginate(15)->withQueryString();
        $totalAmount = Donation::where('status', 'verified')->sum('amount');
        $pendingCount = Donation::where('status', 'pending')->count();
        $campaigns = Campaign::all();

        return view('admin.donations', compact('donations', 'totalAmount', 'pendingCount', 'campaigns'));
    }

    public function adminDonationDetail($id)
    {
        $donation = Donation::with(['campaign', 'verifier'])->findOrFail($id);
        return response()->json($donation);
    }

    public function show($id)
    {
        return $this->adminDonationDetail($id);
    }

    public function adminDonors(Request $request)
    {
        $query = Donation::select(
            'donor_name',
            'donor_email',
            'donor_phone',
            DB::raw('COUNT(id) as total_donations'),
            DB::raw('SUM(amount) as total_amount'),
            DB::raw('MAX(created_at) as last_donation_at')
        )
            ->where('status', 'verified')
            ->groupBy('donor_name', 'donor_email', 'donor_phone')
            ->orderByDesc('total_amount');

        if ($request->filled('search')) {
            $s = $request->search;
            $query->where(function ($q) use ($s) {
                $q->where('donor_name', 'like', "%{$s}%")
                    ->orWhere('donor_email', 'like', "%{$s}%")
                    ->orWhere('donor_phone', 'like', "%{$s}%");
            });
        }

        $donors = $query->paginate(15)->withQueryString();

        return view('admin.donors', compact('donors'));
    }

    public function donors(Request $request)
    {
        return $this->adminDonors($request);
    }

    public function adminTransactions(Request $request)
    {
        $query = Donation::with('campaign')->latest();

        if ($request->filled('start_date')) {
            $query->whereDate('created_at', '>=', $request->start_date);
        }

        if ($request->filled('end_date')) {
            $query->whereDate('created_at', '<=', $request->end_date);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $transactions = $query->paginate(15)->withQueryString();
        $sumVerified = Donation::where('status', 'verified')->sum('amount');

        return view('admin.transactions', compact('transactions', 'sumVerified'));
    }

    public function history(Request $request)
    {
        return $this->adminTransactions($request);
    }

    public function adminVerifications(Request $request)
    {
        $query = Donation::with('campaign')->where('status', 'pending')->latest();

        if ($request->filled('search')) {
            $s = $request->search;
            $query->where(function ($q) use ($s) {
                $q->where('donation_code', 'like', "%{$s}%")
                    ->orWhere('donor_name', 'like', "%{$s}%");
            });
        }

        $pendingDonations = $query->paginate(15)->withQueryString();

        return view('admin.verifications', compact('pendingDonations'));
    }

    public function verifyIndex(Request $request)
    {
        return $this->adminVerifications($request);
    }

    public function verifyPayment(Request $request, $id)
    {
        $donation = Donation::findOrFail($id);
        $action = $request->input('action', 'verify');

        if ($action === 'verify') {
            DB::transaction(function () use ($donation) {
                $donation->status = 'verified';
                $donation->verified_at = now();
                $donation->verified_by = auth()->id() ?? 1;
                $donation->rejection_reason = null;
                $donation->save();

                if ($donation->campaign_id) {
                    $campaign = Campaign::find($donation->campaign_id);
                    if ($campaign) {
                        $campaign->increment('collected_amount', $donation->amount);
                        if ($campaign->collected_amount >= $campaign->target_amount && $campaign->status === 'active') {
                            $campaign->status = 'completed';
                            $campaign->save();
                        }
                    }
                }

                AdminActivity::log(
                    'Verifikasi Donasi Berhasil',
                    "Memverifikasi donasi {$donation->donation_code} sebesar Rp " . number_format($donation->amount, 0, ',', '.'),
                    'Verifikasi Pembayaran'
                );
            });

            return back()->with('success', "Donasi {$donation->donation_code} berhasil diverifikasi!");
        }

        if ($action === 'reject') {
            $reason = $request->input('reason', 'Bukti pembayaran tidak sesuai atau tidak valid');

            DB::transaction(function () use ($donation, $reason) {
                $donation->status = 'rejected';
                $donation->rejection_reason = $reason;
                $donation->save();

                AdminActivity::log(
                    'Tolak Donasi',
                    "Menolak donasi {$donation->donation_code} alasan: {$reason}",
                    'Verifikasi Pembayaran'
                );
            });

            return back()->with('info', "Donasi {$donation->donation_code} telah ditolak.");
        }

        return back();
    }

    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:pending,verified,rejected',
        ]);

        $donation = Donation::findOrFail($id);
        $oldStatus = $donation->status;
        $newStatus = $request->status;

        DB::transaction(function () use ($donation, $oldStatus, $newStatus) {
            $donation->status = $newStatus;
            if ($newStatus === 'verified' && $oldStatus !== 'verified') {
                $donation->verified_at = now();
                $donation->verified_by = auth()->id() ?? 1;
                if ($donation->campaign_id) {
                    Campaign::where('id', $donation->campaign_id)->increment('collected_amount', $donation->amount);
                }
            } elseif ($oldStatus === 'verified' && $newStatus !== 'verified') {
                if ($donation->campaign_id) {
                    $campaign = Campaign::find($donation->campaign_id);
                    if ($campaign) {
                        $campaign->decrement('collected_amount', min($donation->amount, $campaign->collected_amount));
                    }
                }
            }
            $donation->save();

            AdminActivity::log(
                'Update Status Donasi',
                "Mengubah status donasi {$donation->donation_code} menjadi {$newStatus}",
                'Donasi'
            );
        });

        return back()->with('success', 'Status donasi berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $donation = Donation::findOrFail($id);

        DB::transaction(function () use ($donation) {
            if ($donation->status === 'verified' && $donation->campaign_id) {
                $campaign = Campaign::find($donation->campaign_id);
                if ($campaign) {
                    $campaign->decrement('collected_amount', min($donation->amount, $campaign->collected_amount));
                }
            }
            $code = $donation->donation_code;
            $donation->delete();

            AdminActivity::log(
                'Hapus Donasi',
                "Menghapus data donasi {$code}",
                'Donasi'
            );
        });

        return back()->with('success', 'Data donasi berhasil dihapus.');
    }
}