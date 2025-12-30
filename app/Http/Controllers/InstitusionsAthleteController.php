<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Athlete;

class InstitutionAthleteController extends Controller
{
    /**
     * Menampilkan daftar atlet institution
     */
    public function index()
    {
        $institutionId = auth()->guard('institution')->id();
        $athletes = Athlete::whereHas('institutions', function($query) use ($institutionId) {
            $query->where('institution_athlete.institution_id', $institutionId);
        })->with('club')->orderBy('name')->get();
        
        $total_athletes = $athletes->count();
        return view('institution.athlete.index', compact('total_athletes', 'athletes'));
    }

    /**
     * Form tambah atlet baru
     */
    public function create()
    {
        return view('institution.athlete.create');
    }

    /**
     * Buat atlet baru dan link ke institution
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'          => 'required|string|max:255',
            'gender'        => 'required|in:Putra,Putri',
            'place_of_birth' => 'required|string|max:255',
            'birth_date'    => 'required|date|before:today',
        ]);

        $validated['club_id'] = null; // Institution athletes tidak punya club
        
        try {
            $athlete = Athlete::create($validated);
            
            // Link ke institution
            $institutionId = auth()->guard('institution')->id();
            $athlete->institutions()->attach($institutionId);
            
            return redirect()->route('institution.athlete.index')
                             ->with('success', 'Atlet berhasil ditambahkan!');
        } catch (\Exception $e) {
            return back()->withInput()
                         ->with('error', 'Gagal menambahkan atlet. Silakan coba lagi.');
        }
    }

    /**
     * Tambahkan existing athlete ke institution (pivot)
     */
    public function addExisting(Request $request)
    {
        $request->validate([
            'athlete_id' => 'required|exists:athletes,id',
        ]);

        $institution = auth()->guard('institution')->user();

        // INSERT ke pivot institution_athlete
        $institution->athletes()->syncWithoutDetaching([
            $request->athlete_id,
        ]);

        return back()->with('success', 'Athlete added');
    }

    /**
     * Hapus athlete dari institution (pivot)
     */
    public function destroy($id)
    {
        try {
            $institution = auth()->guard('institution')->user();

            // DELETE dari pivot
            $institution->athletes()->detach($id);

            return redirect()->route('institution.athlete.index')
                             ->with('success', 'Atlet berhasil dihapus!');
        } catch (\Exception $e) {
            return back()->with('error', 'Gagal menghapus atlet. Silakan coba lagi.');
        }
    }
}

