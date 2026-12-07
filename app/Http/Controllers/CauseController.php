<?php

namespace App\Http\Controllers;

use App\Models\AdminActivity;
use App\Models\Campaign;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class CauseController extends Controller
{
    public function index(Request $request)
    {
        $query = Campaign::with('category')->where('status', '!=', 'draft');

        if ($request->filled('category')) {
            $query->whereHas('category', function ($q) use ($request) {
                $q->where('slug', $request->category);
            });
        }

        if ($request->filled('search')) {
            $s = $request->search;
            $query->where('title', 'like', "%{$s}%");
        }

        $campaigns = $query->latest()->paginate(9)->withQueryString();
        $categories = Category::where('is_active', true)->withCount('campaigns')->get();

        return view('landing.causes', compact('campaigns', 'categories'));
    }

    public function detail($slug = null)
    {
        if ($slug) {
            $campaign = Campaign::with(['category', 'verifiedDonations'])->where('slug', $slug)->firstOrFail();
        } else {
            $campaign = Campaign::with(['category', 'verifiedDonations'])->latest()->first();
        }

        $recentDonations = $campaign ? $campaign->verifiedDonations()->latest()->take(5)->get() : collect();
        $relatedCampaigns = Campaign::where('id', '!=', $campaign ? $campaign->id : 0)
            ->where('status', 'active')
            ->take(3)
            ->get();

        return view('landing.cause-detail', compact('campaign', 'recentDonations', 'relatedCampaigns'));
    }

    public function adminCampaigns(Request $request)
    {
        $query = Campaign::with(['category', 'user'])->withCount('verifiedDonations')->latest();

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        if ($request->filled('search')) {
            $s = $request->search;
            $query->where('title', 'like', "%{$s}%");
        }

        $campaigns = $query->paginate(10)->withQueryString();
        $categories = Category::all();

        return view('admin.campaigns', compact('campaigns', 'categories'));
    }

    public function adminCampaignCreate()
    {
        $categories = Category::where('is_active', true)->get();
        return view('admin.campaigns-create', compact('categories'));
    }

    public function adminCampaignStore(Request $request)
    {
        if ($request->filled('target_amount') && !is_numeric($request->input('target_amount'))) {
            $cleanedTarget = preg_replace('/[^0-9]/', '', (string) $request->input('target_amount'));
            $request->merge([
                'target_amount' => $cleanedTarget !== '' ? (int) $cleanedTarget : null,
            ]);
        }

        $validated = $request->validate([
            'title'             => 'required|string|max:255',
            'category_id'       => 'required|exists:categories,id',
            'target_amount'     => 'required|numeric|min:100000',
            'start_date'        => 'required|date',
            'end_date'          => 'required|date|after_or_equal:start_date',
            'short_description' => 'required|string|max:500',
            'description'       => 'required|string',
            'banner_image'      => 'nullable|image|mimes:jpg,jpeg,png,webp|max:4096',
            'status'            => 'required|in:draft,active,completed,cancelled',
            'is_featured'       => 'nullable|boolean',
        ], [
            'target_amount.min' => 'Target dana minimal Rp 100.000.',
        ]);

        $imagePath = 'landing/images/causes1.jpg';
        if ($request->hasFile('banner_image')) {
            $imagePath = $request->file('banner_image')->store('campaigns', 'public');
        }

        $slug = Str::slug($validated['title']) . '-' . Str::random(5);

        $campaign = Campaign::create([
            'category_id'       => $validated['category_id'],
            'user_id'           => auth()->id() ?? 1,
            'title'             => $validated['title'],
            'slug'              => $slug,
            'short_description' => $validated['short_description'],
            'description'       => $validated['description'],
            'target_amount'     => (int) $validated['target_amount'],
            'collected_amount'  => 0,
            'start_date'        => $validated['start_date'],
            'end_date'          => $validated['end_date'],
            'banner_image'      => $imagePath,
            'status'            => $validated['status'],
            'is_featured'       => $request->boolean('is_featured'),
        ]);

        AdminActivity::create([
            'user_id'     => auth()->id() ?? 1,
            'action'      => 'Tambah Kampanye',
            'module'      => 'Kampanye Donasi',
            'description' => "Membuat kampanye baru: {$campaign->title}",
            'ip_address'  => $request->ip(),
        ]);

        return redirect()->route('admin.campaigns')->with('success', 'Kampanye donasi berhasil ditambahkan!');
    }

    public function adminCampaignEdit($id)
    {
        $campaign = Campaign::findOrFail($id);
        $categories = Category::all();
        return view('admin.campaigns-edit', compact('campaign', 'categories'));
    }

    public function adminCampaignUpdate(Request $request, $id)
    {
        $campaign = Campaign::findOrFail($id);

        if ($request->filled('target_amount') && !is_numeric($request->input('target_amount'))) {
            $cleanedTarget = preg_replace('/[^0-9]/', '', (string) $request->input('target_amount'));
            $request->merge([
                'target_amount' => $cleanedTarget !== '' ? (int) $cleanedTarget : null,
            ]);
        }

        $validated = $request->validate([
            'title'             => 'required|string|max:255',
            'category_id'       => 'required|exists:categories,id',
            'target_amount'     => 'required|numeric|min:100000',
            'start_date'        => 'required|date',
            'end_date'          => 'required|date|after_or_equal:start_date',
            'short_description' => 'required|string|max:500',
            'description'       => 'required|string',
            'banner_image'      => 'nullable|image|mimes:jpg,jpeg,png,webp|max:4096',
            'status'            => 'required|in:draft,active,completed,cancelled',
            'is_featured'       => 'nullable|boolean',
        ], [
            'target_amount.min' => 'Target dana minimal Rp 100.000.',
        ]);

        if ($request->hasFile('banner_image')) {
            if ($campaign->banner_image && str_starts_with($campaign->banner_image, 'campaigns/') && Storage::disk('public')->exists($campaign->banner_image)) {
                Storage::disk('public')->delete($campaign->banner_image);
            }
            $campaign->banner_image = $request->file('banner_image')->store('campaigns', 'public');
        }

        $campaign->title = $validated['title'];
        $campaign->category_id = $validated['category_id'];
        $campaign->target_amount = (int) $validated['target_amount'];
        $campaign->start_date = $validated['start_date'];
        $campaign->end_date = $validated['end_date'];
        $campaign->short_description = $validated['short_description'];
        $campaign->description = $validated['description'];
        $campaign->status = $validated['status'];
        $campaign->is_featured = $request->boolean('is_featured');
        $campaign->save();

        AdminActivity::create([
            'user_id'     => auth()->id() ?? 1,
            'action'      => 'Update Kampanye',
            'module'      => 'Kampanye Donasi',
            'description' => "Memperbarui kampanye: {$campaign->title}",
            'ip_address'  => $request->ip(),
        ]);

        return redirect()->route('admin.campaigns')->with('success', 'Kampanye donasi berhasil diperbarui!');
    }

    public function adminCampaignDestroy(Request $request, $id)
    {
        $campaign = Campaign::findOrFail($id);
        $title = $campaign->title;

        if ($campaign->banner_image && str_starts_with($campaign->banner_image, 'campaigns/') && Storage::disk('public')->exists($campaign->banner_image)) {
            Storage::disk('public')->delete($campaign->banner_image);
        }

        $campaign->delete();

        AdminActivity::create([
            'user_id'     => auth()->id() ?? 1,
            'action'      => 'Hapus Kampanye',
            'module'      => 'Kampanye Donasi',
            'description' => "Menghapus kampanye: {$title}",
            'ip_address'  => $request->ip(),
        ]);

        return redirect()->route('admin.campaigns')->with('success', "Kampanye '{$title}' berhasil dihapus.");
    }

    public function adminCategories()
    {
        $categories = Category::withCount('campaigns')->get();
        return view('admin.categories', compact('categories'));
    }

    public function adminCategoryStore(Request $request)
    {
        $validated = $request->validate([
            'name'        => 'required|string|max:100|unique:categories,name',
            'description' => 'nullable|string',
            'icon'        => 'nullable|string|max:50',
        ]);

        Category::create([
            'name'        => $validated['name'],
            'slug'        => Str::slug($validated['name']),
            'description' => $validated['description'] ?? null,
            'icon'        => $validated['icon'] ?? 'bi-tag-fill',
            'is_active'   => true,
        ]);

        return back()->with('success', 'Kategori baru berhasil ditambahkan.');
    }

    public function adminCategoryUpdate(Request $request, $id)
    {
        $category = Category::findOrFail($id);

        $validated = $request->validate([
            'name'        => "required|string|max:100|unique:categories,name,{$id}",
            'description' => 'nullable|string',
            'icon'        => 'nullable|string|max:50',
            'is_active'   => 'nullable|boolean',
        ]);

        $category->name = $validated['name'];
        $category->slug = Str::slug($validated['name']);
        $category->description = $validated['description'] ?? null;
        $category->icon = $validated['icon'] ?? 'bi-tag-fill';
        $category->is_active = $request->boolean('is_active');
        $category->save();

        return back()->with('success', 'Kategori berhasil diperbarui.');
    }

    public function adminCategoryDestroy($id)
    {
        $category = Category::findOrFail($id);
        if ($category->campaigns()->count() > 0) {
            return back()->with('error', 'Kategori tidak dapat dihapus karena masih memiliki kampanye terkait.');
        }

        $category->delete();
        return back()->with('success', 'Kategori berhasil dihapus.');
    }
}