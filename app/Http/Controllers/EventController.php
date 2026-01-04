<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Event;
use App\Models\Category;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class EventController extends Controller
{
    /**
     * Menampilkan daftar event
     */
    public function index()
    {
        $events = Event::with('category')->latest('start_date')->get();
        return view('admin.event.index', compact('events'));
    }

    /**
     * Menampilkan form create event
     */
    public function create()
    {
        $categories = Category::orderBy('name')->get();
        return view('admin.event.create', compact('categories'));
    }

    /**
     * Menyimpan event baru
     */
    public function store(Request $request){
    $validated = $request->validate([
        'name'        => 'required|string|max:255',
        'slug'        => 'nullable|string|max:255|unique:events,slug', // ← nullable
        'category_id' => 'required|exists:categories,id',
        'location'    => 'required|string',
        'start_date'  => 'required|date',
        'end_date'    => 'required|date|after_or_equal:start_date',
        'description' => 'nullable|string',
    ]);

    $data = $validated;
    
    // Jika slug kosong, generate otomatis dari name
    $data['slug'] = $validated['slug'] ?? Str::slug($validated['name']);
    
    $data['organizer_id'] = Auth::id();
    $data['status']       = 'upcoming';

    Event::create($data);

    return redirect()->route('event.index')
                    ->with('success', 'Event berhasil ditambahkan');
    }

    /**
     * Menampilkan form edit event
     */
    public function edit($id)
    {
        // Hanya Admin dan Super Admin yang bisa edit
        $user = Auth::user();
        if (!($user instanceof \App\Models\Admin || $user instanceof \App\Models\SuperAdmin)) {
            abort(403, 'Unauthorized');
        }

        $event = Event::findOrFail($id);
        $categories = Category::orderBy('name')->get();
        return view('admin.event.edit', compact('event', 'categories'));
    }

    /**
     * Update event
     */
    public function update(Request $request, $id)
    {
        // Hanya Admin dan Super Admin yang bisa update
        $user = Auth::user();
        if (!($user instanceof \App\Models\Admin || $user instanceof \App\Models\SuperAdmin)) {
            abort(403, 'Unauthorized');
        }

        $event = Event::findOrFail($id);

        $validated = $request->validate([
            'name'        => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'location'    => 'required|string',
            'start_date'  => 'required|date',
            'end_date'    => 'required|date|after_or_equal:start_date',
            'description' => 'nullable|string',
            'status'      => 'required|string|in:upcoming,ongoing,completed',
        ]);

        $event->update($validated);

        return redirect()->route('event.index')
                        ->with('success', 'Event berhasil diperbarui');
    }

    /**
     * Menampilkan halaman konfirmasi hapus
     */
    public function delete($id)
    {
        $event = Event::findOrFail($id);
        return view('admin.event.delete', compact('event'));
    }

    /**
     * Menghapus event
     */
    public function destroy($id)
    {
        // Hanya Admin dan Super Admin yang bisa hapus
        $user = Auth::user();
        if (!($user instanceof \App\Models\Admin || $user instanceof \App\Models\SuperAdmin)) {
            abort(403, 'Unauthorized');
        }

        Event::findOrFail($id)->delete();

        return redirect()->route('event.index')
                        ->with('success', 'Event berhasil dihapus');
    }
}