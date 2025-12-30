<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Category;

class CategoryController extends Controller
{
    /**
     * Menampilkan daftar kategori (Halaman Manajemen)
     */
    public function index()
    {
        $kategories = Category::orderBy('nama_kategori')->get();
        return view('kategori.manajemen', compact('kategories'));
    }

    /**
     * Menampilkan form create kategori
     */
    public function create()
    {
        return view('kategori.create');
    }

    /**
     * Menyimpan kategori baru
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'kode'           => 'required|string|max:255|unique:categories,kode',
            'nama_kategori'  => 'required|string|max:255',
            'batas_umur'     => 'required|string|max:255',
            'gender'         => 'required|string|in:Putra,Putri,Campuran'
        ]);

        Category::create($validated);
        
        return redirect()->route('kategori.index')
                        ->with('success', 'Kategori berhasil ditambahkan');
    }

    /**
     * Menampilkan form edit kategori
     */
    public function edit($id)
    {
        $kategori = Category::findOrFail($id);
        return view('kategori.edit', compact('kategori'));
    }

    /**
     * Update kategori
     */
    public function update(Request $request, $id)
    {
        $kategori = Category::findOrFail($id);

        $validated = $request->validate([
            'kode'           => "required|string|max:255|unique:categories,kode,$id",
            'nama_kategori'  => 'required|string|max:255',
            'batas_umur'     => 'required|string|max:255',
            'gender'         => 'required|string|in:Putra,Putri,Campuran'
        ]);

        $kategori->update($validated);

        return redirect()->route('kategori.index')
                        ->with('success', 'Kategori berhasil diperbarui');
    }

    /**
     * Menampilkan halaman konfirmasi hapus kategori
     */
    public function delete($id)
    {
        $kategori = Category::findOrFail($id);
        return view('kategori.delete', compact('kategori'));
    }

    /**
     * Hapus kategori
     */
    public function destroy($id)
    {
        Category::findOrFail($id)->delete();
        
        return redirect()->route('kategori.index')
                        ->with('success', 'Kategori berhasil dihapus');
    }
}