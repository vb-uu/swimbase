<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Athlete;
use App\Models\Submission;
use Illuminate\Support\Facades\Log;

class InstitutionAthleteController extends Controller
{
    /*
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
            'specialist'    => 'nullable|string|max:100',
        ]);

        $validated['club_id'] = null; // Institution athletes tidak punya club
        $validated['institution_id'] = null; // Akan di-link via pivot table
        
        try {
            $athlete = Athlete::create($validated);
            
            // Link ke institution via pivot table
            $institutionId = auth()->guard('institution')->id();
            $athlete->institutions()->attach($institutionId);
            
            return redirect()->route('institution.athlete.index')
                             ->with('success', 'Atlet berhasil ditambahkan!');
        } catch (\Exception $e) {
            Log::error('Error creating athlete for institution: ' . $e->getMessage());
            return back()->withInput()
                         ->with('error', 'Gagal menambahkan atlet. Error: ' . $e->getMessage());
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
     * Tampilkan form edit atlet (untuk submit pengajuan)
     */
    public function edit($id)
    {
        $athlete = Athlete::findOrFail($id);
        
        // Pastikan atlet ini terdaftar di institution yang login
        $institutionId = auth()->guard('institution')->id();
        $isAssociated = $athlete->institutions()->where('institution_id', $institutionId)->exists();
        
        if (!$isAssociated) {
            abort(403, 'Atlet ini tidak terdaftar di institusi Anda.');
        }
        
        return view('institution.athlete.edit', compact('athlete'));
    }

    /**
     * Submit pengajuan perubahan data atlet (sama seperti club)
     */
    public function update(Request $request, $id)
    {
        $athlete = Athlete::findOrFail($id);
        
        // Pastikan atlet ini terdaftar di institution yang login
        $institutionId = auth()->guard('institution')->id();
        $isAssociated = $athlete->institutions()->where('institution_id', $institutionId)->exists();
        
        if (!$isAssociated) {
            abort(403, 'Atlet ini tidak terdaftar di institusi Anda.');
        }
        
        // Validasi data yang diajukan
        $validated = $request->validate([
            'name'          => 'required|string|max:255',
            'gender'        => 'required|in:Putra,Putri',
            'place_of_birth' => 'required|string|max:255',
            'birth_date'    => 'required|date|before:today',
            'specialist'    => 'nullable|string|max:100',
            'reason'        => 'required|string',
        ]);
        
        try {
            // Pisahkan 'reason' dari data atlet
            $reason = $validated['reason'];
            unset($validated['reason']);
            
            // Simpan ke tabel SUBMISSIONS
            Submission::create([
                'institution_id'  => $institutionId,
                'athlete_id'      => $id,
                'submission_type' => 'update',
                'new_data'        => $validated,
                'reason'          => $reason,
                'status'          => 'pending',
            ]);
            
            return redirect()->route('institution.athlete.index')
                             ->with('success', 'Pengajuan perubahan data telah dikirim. Menunggu persetujuan Admin.');
        } catch (\Exception $e) {
            Log::error('Error submitting athlete update: ' . $e->getMessage());
            return back()->withInput()
                         ->with('error', 'Gagal mengirim pengajuan. Error: ' . $e->getMessage());
        }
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
