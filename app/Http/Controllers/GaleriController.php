<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\Gallery;

class GaleriController extends Controller
{
    /**
     * PUBLIC: Tampilkan galeri ke publik
     */
    public function galeriindex()
    {
        $galleries = Gallery::orderBy('created_at', 'desc')->get();
        return view('gallery.index', compact('galleries'));
    }

    /**
     * ADMIN/SUPER ADMIN: Tampilkan halaman management galeri
     */
    public function index()
    {
        $galleries = Gallery::orderBy('created_at', 'desc')->paginate(10);
        return view('gallery.galerimanage', compact('galleries'));
    }

    /**
     * ADMIN/SUPER ADMIN: Tampilkan form create
     */
    public function create()
    {
        return view('gallery.galericreate');
    }

    /**
     * ADMIN/SUPER ADMIN: Simpan galeri baru
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'judul' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
            'keterangan' => 'nullable|string',
            'gambar' => 'required|image|mimes:jpeg,png,jpg,gif|max:5120',
        ]);

        try {
            // Upload gambar
            if ($request->hasFile('gambar')) {
                $file = $request->file('gambar');
                $filename = time() . '_' . $file->getClientOriginalName();
                $file->move(public_path('images/galeri'), $filename);
                $validated['gambar'] = 'images/galeri/' . $filename;
            }

            Gallery::create($validated);

            return redirect()->route('gallery.index')
                ->with('success', 'Galeri berhasil ditambahkan!');
        } catch (\Exception $e) {
            return back()->with('error', 'Gagal menambahkan galeri: ' . $e->getMessage());
        }
    }

    /**
     * ADMIN/SUPER ADMIN: Tampilkan form edit
     */
    public function edit($id)
    {
        $gallery = Gallery::findOrFail($id);
        return view('gallery.galericreate', compact('gallery'));
    }

    /**
     * ADMIN/SUPER ADMIN: Update galeri
     */
    public function update(Request $request, $id)
    {
        $gallery = Gallery::findOrFail($id);

        $validated = $request->validate([
            'judul' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
            'keterangan' => 'nullable|string',
            'gambar' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:5120',
        ]);

        try {
            // Upload gambar baru jika ada
            if ($request->hasFile('gambar')) {
                // Hapus gambar lama
                if (file_exists(public_path($gallery->gambar))) {
                    unlink(public_path($gallery->gambar));
                }

                $file = $request->file('gambar');
                $filename = time() . '_' . $file->getClientOriginalName();
                $file->move(public_path('images/galeri'), $filename);
                $validated['gambar'] = 'images/galeri/' . $filename;
            }

            $gallery->update($validated);

            return redirect()->route('gallery.index')
                ->with('success', 'Galeri berhasil diperbarui!');
        } catch (\Exception $e) {
            return back()->with('error', 'Gagal memperbarui galeri: ' . $e->getMessage());
        }
    }

    /**
     * ADMIN/SUPER ADMIN: Hapus galeri
     */
    public function destroy($id)
    {
        try {
            $gallery = Gallery::findOrFail($id);

            // Hapus gambar
            if (file_exists(public_path($gallery->gambar))) {
                unlink(public_path($gallery->gambar));
            }

            $gallery->delete();

            return redirect()->route('gallery.index')
                ->with('success', 'Galeri berhasil dihapus!');
        } catch (\Exception $e) {
            return back()->with('error', 'Gagal menghapus galeri: ' . $e->getMessage());
        }
    }
}