<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Athlete;      // Model Baru
use App\Models\Submission;   // Model Baru
use App\Models\Achievement;  // Model untuk Event History
use Illuminate\Support\Facades\Auth;

class AthleteController extends Controller
{


    // MENAMPILKAN DAFTAR ATLET
    public function index()
    {
        // Cek guard mana yang sedang login
        // cek config/auth.php untuk memastikan nama guardnya
        // Club
        if (Auth::guard('club')->check()) {

            $athletes = Athlete::where('club_id', Auth::guard('club')->id())
                                ->orderBy('name')
                                ->get();

    }   elseif (Auth::guard('institution')->check()) {

            $athletes = Athlete::where('institution_id', Auth::guard('institution')->id())
                                ->orderBy('name')
                                ->get();

    }   else {
            abort(403);
    }

        // Hitung total atlet
        $total_athletes = $athletes->count();

    return view('athlete.index', compact('athletes', 'total_athletes'));
}

    // MENAMPILKAN DAFTAR ATLET PUBLIK (Halaman altlet.blade.php)
    public function publicList(Request $request)
    {
        $query = Athlete::with(['club', 'institutions']); // Eager load club dan institutions (many-to-many)

        // Filter berdasarkan search
        if ($request->filled('search')) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        // Filter berdasarkan gender
        if ($request->filled('gender')) {
            $query->where('gender', $request->gender);
        }

        // Filter berdasarkan club
        if ($request->filled('club')) {
            $query->where('club_id', $request->club);
        }

        // Filter berdasarkan institution
        if ($request->filled('institution')) {
            $query->whereHas('institutions', function ($q) use ($request) {
                $q->where('institution_id', $request->institution);
            });
        }

        $athletes = $query->orderBy('name')->paginate(12);

        // Statistik
        $total_athletes = Athlete::count();
        $total_clubs = \App\Models\club::count();
        $total_male = Athlete::where('gender', 'Putra')->count();
        $total_female = Athlete::where('gender', 'Putri')->count();
        $clubs = \App\Models\club::all();
        $institutions = \App\Models\Institution::all();

        return view('altlet', compact('athletes', 'total_athletes', 'total_clubs', 'total_male', 'total_female', 'clubs', 'institutions'));
    }

    // FORM TAMBAH ATLET
    public function create()
    {
        return view('athlete.create');
    }

    // PROSES SIMPAN ATLET BARU
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'           => 'required|string|max:255',
            'gender'         => 'required|in:Putra,Putri',
            'specialist'     => 'nullable|in:Gaya Bebas,Gaya Punggung,Gaya Dada,Gaya Kupu-kupu',
            'place_of_birth' => 'required|string|max:255',
            'birth_date'     => 'required|date|before:today',
        ]);

    // CLUB login
    if (Auth::guard('club')->check()) {
        $validated['club_id'] = Auth::guard('club')->id();
        $validated['institution_id'] = null;
    }
    // INSTITUTION login
    elseif (Auth::guard('institution')->check()) {
        $validated['institution_id'] = Auth::guard('institution')->id();
        $validated['club_id'] = null;
    }
    else {
        abort(403);
    }

    Athlete::create($validated);

    return redirect()
        ->route('athlete.index')
        ->with('success', 'Atlet berhasil ditambahkan!');
}


    // FORM EDIT (Hanya Tampilan)
    public function edit($id)
{
    $athlete = Athlete::findOrFail($id);

    // CLUB login
    if (Auth::guard('club')->check()) {

        if ($athlete->club_id !== Auth::guard('club')->id()) {
            abort(403, 'Unauthorized action.');
        }

    }
    // INSTITUTION login
    elseif (Auth::guard('institution')->check()) {

        if ($athlete->institution_id !== Auth::guard('institution')->id()) {
            abort(403, 'Unauthorized action.');
        }

    }
    // Tidak login
    else {
        abort(403);
    }

    return view('athlete.edit', compact('athlete'));
}


    // 1. PROSES PENGAJUAN UPDATE (Jika Club ingin edit data)
    public function submitUpdate(Request $request, $id)
    {
        // Validasi data baru yang ingin diajukan
        $validated = $request->validate([
            'name'              => 'required|string|max:255',
            'place_of_birth'    => 'required|string|max:255',
            'birth_date'        => 'required|date',
            'specialist'        => 'nullable|in:Gaya Bebas,Gaya Punggung,Gaya Dada,Gaya Kupu-kupu',
            'reason'            => 'required|string', // Alasan kenapa diubah
        ]);

        // Pisahkan 'reason' dari data atlet agar tidak masuk ke kolom json data
        $reason = $validated['reason'];
        unset($validated['reason']);

        // Simpan ke tabel SUBMISSIONS
        Submission::create([
            'club_id'         => Auth::guard('club')->id(),
            'athlete_id'      => $id, // ID Atlet yang mau diedit
            
            'submission_type' => 'update', // Tipe pengajuan
            
            // Data baru disimpan otomatis sebagai JSON (karena cast 'array' di model)
            'new_data'        => $validated, 
            
            'reason'          => $reason,
            'status'          => 'pending',
        ]);

        return redirect()->route('athlete.index')
                         ->with('success', 'Update request submitted. Waiting for Admin approval.');
    }

    // 2. PROSES HAPUS ATLET
    public function submitDelete($id)
{
    $athlete = Athlete::findOrFail($id);

    // CLUB login
    if (Auth::guard('club')->check()) {

        if ($athlete->club_id !== Auth::guard('club')->id()) {
            abort(403, 'Unauthorized action.');
        }

    }
    // INSTITUTION login
    elseif (Auth::guard('institution')->check()) {

        if ($athlete->institution_id !== Auth::guard('institution')->id()) {
            abort(403, 'Unauthorized action.');
        }

    }
    // Tidak login
    else {
        abort(403);
    }

    try {
        $athlete->delete();

        return redirect()
            ->route('athlete.index')
            ->with('success', 'Atlet berhasil dihapus.');
    } catch (\Exception $e) {

        return back()
            ->with('error', 'Gagal menghapus atlet. Silakan coba lagi.');
    }
}


    // RESOURCE ROUTE: DELETE METHOD
    public function destroy($id)
    {
        // Allow both Club/Institution dan Super Admin
        if (Auth::guard('super_admin')->check()) {
            // Super Admin delete
            $athlete = Athlete::findOrFail($id);
            $athlete->delete();
            return redirect()->route('super.athletes.index')->with('success', 'Athlete deleted successfully');
        }
        
        // Club/Institution delete
        return $this->submitDelete($id);
    }

    public function show_athelete_event($id){
        $athlete = Athlete::with(['club', 'institutions'])->findOrFail($id);
        
        // Get all achievements for this athlete, sorted by date
        $achievements = Achievement::where('athlete_id', $id)
            ->with(['event', 'category'])
            ->orderBy('date', 'desc')
            ->get();

        return view('athlete.showatheles', compact('athlete', 'achievements'));
    }
}