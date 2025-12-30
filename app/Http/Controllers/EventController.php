<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Event;
use App\Models\Category;
use Illuminate\Support\Facades\Auth;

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
        $categories = Category::orderBy('nama_kategori')->get();
        return view('admin.event.create', compact('categories'));
    }

    /**
     * Menyimpan event baru
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'        => 'required|string|max:255',
            'slug'        => 'required|string|unique:events,slug',
            'category_id' => 'required|exists:categories,id',
            'location'    => 'required|string',
            'start_date'  => 'required|date',
            'end_date'    => 'required|date|after_or_equal:start_date',
            'description' => 'nullable|string',
        ]);

        $data = $validated;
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
        $event = Event::findOrFail($id);
        $categories = Category::orderBy('nama_kategori')->get();
        return view('admin.event.edit', compact('event', 'categories'));
    }

    /**
     * Update event
     */
    public function update(Request $request, $id)
    {
        $event = Event::findOrFail($id);

        $validated = $request->validate([
            'name'        => 'required|string|max:255',
            'slug'        => "required|string|unique:events,slug,$id",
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
        Event::findOrFail($id)->delete();

        return redirect()->route('event.index')
                        ->with('success', 'Event berhasil dihapus');
    }
}