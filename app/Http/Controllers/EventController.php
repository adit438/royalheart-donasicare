<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Event;
use App\Models\AdminActivity;
use Illuminate\Support\Str;

class EventController extends Controller
{
    public function index()
    {
        $events = Event::where('status', '!=', 'completed')->latest()->paginate(6);
        return view('landing.events', compact('events'));
    }

    public function detail($slug = null)
    {
        if ($slug) {
            $event = Event::where('slug', $slug)->firstOrFail();
        } elseif (request()->filled('id')) {
            $event = Event::findOrFail(request()->query('id'));
        } elseif (request()->filled('event')) {
            $event = Event::where('slug', request()->query('event'))->firstOrFail();
        } else {
            $event = Event::latest()->first();
        }

        $upcomingEvents = Event::where('id', '!=', $event ? $event->id : 0)
            ->where('status', '!=', 'completed')
            ->latest()
            ->take(3)
            ->get();

        return view('landing.event-detail', compact('event', 'upcomingEvents'));
    }

    public function adminEvents(Request $request)
    {
        $query = Event::latest();

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('search')) {
            $s = $request->search;
            $query->where(function ($q) use ($s) {
                $q->where('title', 'like', "%{$s}%")
                    ->orWhere('location', 'like', "%{$s}%");
            });
        }

        $events = $query->paginate(10)->withQueryString();

        return view('admin.events', compact('events'));
    }

    public function adminEventStore(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'location' => 'required|string|max:255',
            'event_date' => 'required|date',
            'target_volunteers' => 'nullable|integer|min:0',
            'status' => 'required|in:upcoming,ongoing,completed',
            'description' => 'required|string',
            'banner_image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:4096',
        ]);

        $imagePath = 'landing/images/events1.jpg';
        if ($request->hasFile('banner_image')) {
            $imagePath = $request->file('banner_image')->store('events', 'public');
        }

        $event = Event::create([
            'title' => $validated['title'],
            'slug' => Str::slug($validated['title']) . '-' . Str::random(5),
            'location' => $validated['location'],
            'event_date' => $validated['event_date'],
            'target_volunteers' => $validated['target_volunteers'] ?? 0,
            'status' => $validated['status'],
            'description' => $validated['description'],
            'banner_image' => $imagePath,
        ]);

        AdminActivity::create([
            'user_id' => auth()->id() ?? 1,
            'action' => 'Tambah Kegiatan',
            'module' => 'Kegiatan Sosial',
            'description' => "Membuat kegiatan baru: {$event->title}",
            'ip_address' => $request->ip(),
        ]);

        return back()->with('success', 'Kegiatan sosial berhasil ditambahkan.');
    }

    public function adminEventUpdate(Request $request, $id)
    {
        $event = Event::findOrFail($id);

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'location' => 'required|string|max:255',
            'event_date' => 'required|date',
            'target_volunteers' => 'nullable|integer|min:0',
            'status' => 'required|in:upcoming,ongoing,completed',
            'description' => 'required|string',
            'banner_image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:4096',
        ]);

        if ($request->hasFile('banner_image')) {
            $event->banner_image = $request->file('banner_image')->store('events', 'public');
        }

        $event->title = $validated['title'];
        $event->location = $validated['location'];
        $event->event_date = $validated['event_date'];
        $event->target_volunteers = $validated['target_volunteers'] ?? 0;
        $event->status = $validated['status'];
        $event->description = $validated['description'];
        $event->save();

        AdminActivity::create([
            'user_id' => auth()->id() ?? 1,
            'action' => 'Update Kegiatan',
            'module' => 'Kegiatan Sosial',
            'description' => "Memperbarui kegiatan: {$event->title}",
            'ip_address' => $request->ip(),
        ]);

        return back()->with('success', 'Kegiatan sosial berhasil diperbarui.');
    }

    public function adminEventDestroy(Request $request, $id)
    {
        $event = Event::findOrFail($id);
        $title = $event->title;
        $event->delete();

        AdminActivity::create([
            'user_id' => auth()->id() ?? 1,
            'action' => 'Hapus Kegiatan',
            'module' => 'Kegiatan Sosial',
            'description' => "Menghapus kegiatan: {$title}",
            'ip_address' => $request->ip(),
        ]);

        return back()->with('success', "Kegiatan '{$title}' berhasil dihapus.");
    }
}
