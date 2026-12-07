<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Contact;
use App\Models\AdminActivity;

class ContactController extends Controller
{
    public function index()
    {
        return view('landing.contact');
    }

    public function submit(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'nullable|string|max:50',
            'subject' => 'nullable|string|max:255',
            'message' => 'required|string',
        ]);

        Contact::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'] ?? null,
            'subject' => $validated['subject'] ?? 'Pertanyaan dari Website DonasiCare',
            'message' => $validated['message'],
            'status' => 'unread',
        ]);

        return back()->with('success', 'Pesan Anda telah berhasil dikirim! Tim DonasiCare akan segera menghubungi Anda.');
    }

    public function adminContacts(Request $request)
    {
        $query = Contact::latest();

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('search')) {
            $s = $request->search;
            $query->where('name', 'like', "%{$s}%")
                ->orWhere('email', 'like', "%{$s}%")
                ->orWhere('subject', 'like', "%{$s}%");
        }

        $contacts = $query->paginate(15)->withQueryString();
        $unreadCount = Contact::where('status', 'unread')->count();

        return view('admin.contacts', compact('contacts', 'unreadCount'));
    }

    public function adminContactStatus(Request $request, $id)
    {
        $contact = Contact::findOrFail($id);
        $request->validate(['status' => 'required|in:unread,read,replied']);

        $contact->status = $request->status;
        $contact->save();

        AdminActivity::create([
            'user_id' => auth()->id() ?? 1,
            'action' => 'Update Status Pesan',
            'module' => 'Kotak Pesan',
            'description' => "Mengubah status pesan dari {$contact->name} menjadi {$request->status}",
            'ip_address' => $request->ip(),
        ]);

        return back()->with('success', 'Status pesan berhasil diperbarui.');
    }

    public function adminContactDestroy(Request $request, $id)
    {
        $contact = Contact::findOrFail($id);
        $name = $contact->name;
        $contact->delete();

        AdminActivity::create([
            'user_id' => auth()->id() ?? 1,
            'action' => 'Hapus Pesan',
            'module' => 'Kotak Pesan',
            'description' => "Menghapus pesan dari {$name}",
            'ip_address' => $request->ip(),
        ]);

        return back()->with('success', 'Pesan berhasil dihapus.');
    }
}
