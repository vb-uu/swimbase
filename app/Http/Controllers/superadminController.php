<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Athlete;
use App\Models\Institution;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use App\Models\Club;
use App\Models\Admin;

class SuperAdminController extends Controller
{
    /**
     * Tampilkan Halaman Login Super Admin
     * Route: superadmin.login
     */
    public function showLoginForm()
    {
        // Pastikan view sudah direname jadi 'login.blade.php' 
        // di dalam folder resources/views/auth/superadmin/
        return view('auth.superadmin.login');
    }

    /**
     * Proses Login
     * Route: superadmin.login.process
     */
    public function loginProcess(Request $request)
    {
        // 1. Validasi Input
        $credentials = $request->validate([
            'email'    => 'required|email',
            'password' => 'required|string',
        ]);

        // 2. Coba Login pakai Guard 'superadmin'
        // Ini akan mengecek kredensial ke tabel 'super_admins'
        if (Auth::guard('super_admin')->attempt($credentials)) {
            
            $request->session()->regenerate();

            // Redirect ke Dashboard Super Admin
            return redirect()->route('super.dashboard')
                             ->with('success', 'Welcome, Super Admin!');
        }

        // 3. Gagal Login
        return back()->withErrors([
            'email' => 'The provided credentials do not match our records.',
        ])->onlyInput('email');
    }

    /**
     * Logout Super Admin
     */
    public function logout(Request $request)
    {
        Auth::guard('super_admin')->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('superadmin.login');
    }

    /**
     * Manage Users - Redirect to Athletes
     */
    public function manageUsers()
    {
        return redirect()->route('super.athletes.index');
    }
 
    public function superAdminIndex()
    {
        // Hanya Super Admin yang bisa akses
        if (!Auth::guard('super_admin')->check()) {
            abort(403, 'Unauthorized access');
        }

        try {
            $athletes = Athlete::with(['club', 'institution'])
                               ->orderBy('name')
                               ->paginate(20);

            // Get total stats
            $totalAthletes = Athlete::count();
            $clubAthletes = Athlete::whereNotNull('club_id')->count();
            $institutionAthletes = Athlete::whereNotNull('institution_id')->count();
            $athletesWithAchievements = \App\Models\Achievement::distinct('athlete_id')->count();

            return view('superadmin.users.athletes_manage', compact('athletes', 'totalAthletes', 'clubAthletes', 'institutionAthletes', 'athletesWithAchievements'));
        } catch (\Exception $e) {
            return back()->with('error', 'Error loading athletes: ' . $e->getMessage());
        }
    }

    /**
     * Show Athlete Detail Page
     * Route: super.athletes.show
     */
    public function show_institusion($id)
    {
        // Hanya Super Admin yang bisa akses
        if (!Auth::guard('super_admin')->check()) {
            abort(403, 'Unauthorized access');
        }

        try {
            $athlete = Athlete::with(['club', 'institution'])->findOrFail($id);

            return view('superadmin.institusion.show', compact('athlete'));
        } catch (\Exception $e) {
            return back()->with('error', 'Error loading athlete: ' . $e->getMessage());
        }
    }

    /**
     * Get Athlete Details via API (AJAX)
     * Route: /api/athletes/{id}
     */
    public function getAthleteData($id)
    {
        try {
            $athlete = Athlete::with(['club', 'institution'])->findOrFail($id);
            return response()->json($athlete);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Athlete not found'], 404);
        }
    }

    
    // institusion manage


    ///////////////////////////////////////////

    public function index_institusion()
    {
        $institutions = Institution::latest()->paginate(15);
        return view('superadmin.institusion.index', compact('institutions'));
    }

    /**
     * Show the form for creating a new institution
     */
    public function create_institusion()
    {
        return view('superadmin.institusion.create');
    }

    /**
     * Store a newly created institution in database
     */
    public function store_institusion(Request $request)
    {
        $validated = $request->validate([
            'name'     => 'required|string|max:255|unique:institutions,name',
            'type'     => 'required|in:school,university',
            'city'     => 'required|string',
            'address'  => 'required|string',
            'phone'    => 'required|string|max:20',
            'email'    => 'required|email|unique:institutions,email',
            'password' => 'required|string|min:6|confirmed',
        ]);

        try {
            Institution::create([
                'name'     => $validated['name'],
                'type'     => $validated['type'],
                'city'     => $validated['city'],
                'address'  => $validated['address'],
                'phone'    => $validated['phone'],
                'email'    => $validated['email'],
                'password' => Hash::make($validated['password']),
            ]);

            return redirect()->route('super.institutions.management.index')
                ->with('success', 'Institusi berhasil ditambahkan!');
        } catch (\Exception $e) {
            return back()->with('error', 'Gagal menambah institusi: ' . $e->getMessage())->withInput();
        }
    }

    /**
     * Display the specified institution
     */
    public function show_institusionS(Institution $institution)
    {
        return view('superadmin.institusion.show', compact('institution'));
    }

    /**
     * Show the form for editing the specified institution
     */
    public function edit_institusion(Institution $institution)
    {
        return view('superadmin.institusion.edit', compact('institution'));
    }

    /**
     * Update the specified institution in database
     */
    public function update_institusion(Request $request, Institution $institution)
    {
        $validated = $request->validate([
            'name'     => 'required|string|max:255|unique:institutions,name,' . $institution->id,
            'type'     => 'required|in:school,university',
            'city'     => 'required|string',
            'address'  => 'required|string',
            'phone'    => 'required|string|max:20',
            'email'    => 'required|email|unique:institutions,email,' . $institution->id,
            'password' => 'nullable|string|min:6|confirmed',
        ]);

        try {
            $institution->name    = $validated['name'];
            $institution->type    = $validated['type'];
            $institution->city    = $validated['city'];
            $institution->address = $validated['address'];
            $institution->phone   = $validated['phone'];
            $institution->email   = $validated['email'];

            if (!empty($validated['password'])) {
                $institution->password = Hash::make($validated['password']);
            }

            $institution->save();

            return redirect()->route('')
                ->with('success', 'Institusi berhasil diperbarui!');
        } catch (\Exception $e) {
            return back()->with('error', 'Gagal mengupdate institusi: ' . $e->getMessage())->withInput();
        }
    }

    /**
     * Delete the specified institution
     */
    public function destroy_institusion(Institution $institution)
    {
        try {
            $institution->delete();

            return redirect()->route('super.institutions.management.index')
                ->with('success', 'Institusi berhasil dihapus!');
        } catch (\Exception $e) {
            return back()->with('error', 'Gagal menghapus institusi: ' . $e->getMessage());
        }
    }


    // CLUB 
    //////////////////////////////////////////



    public function index_clubs()
    {
        $clubs = Club::latest()->paginate(15);
        return view('superadmin.clubs.index', compact('clubs'));
    }

    /**
     * Show the form for creating a new club
     */
    public function create_clubs()
    {
        return view('superadmin.clubs.create');
    }

    /**
     * Store a newly created club in database
     */
    public function store_clubs(Request $request)
    {
        $validated = $request->validate([
            'name'     => 'required|string|max:255|unique:clubs,name',
            'province' => 'required|string',
            'city'     => 'required|string',
            'address'  => 'required|string',
            'phone'    => 'required|string|max:20',
            'email'    => 'required|email|unique:clubs,email',
            'password' => 'required|string|min:6|confirmed',
            'logo'     => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'banner'   => 'nullable|image|mimes:jpeg,png,jpg|max:5120',
        ]);

        try {
            $club = new Club();
            $club->name     = $validated['name'];
            $club->province = $validated['province'];
            $club->city     = $validated['city'];
            $club->address  = $validated['address'];
            $club->phone    = $validated['phone'];
            $club->email    = $validated['email'];
            $club->password = Hash::make($validated['password']);

            // Handle Logo Upload
            if ($request->hasFile('logo')) {
                $logoPath = $request->file('logo')->store('clubs/logos', 'public');
                $club->logo_url = 'clubs/logos/' . basename($logoPath);
            }

            // Handle Banner Upload
            if ($request->hasFile('banner')) {
                $bannerPath = $request->file('banner')->store('clubs/banners', 'public');
                $club->banner_url = 'clubs/banners/' . basename($bannerPath);
            }

            $club->save();

            return redirect()->route('super.clubs.management.index')
                ->with('success', 'Klub berhasil ditambahkan!');
        } catch (\Exception $e) {
            return back()->with('error', 'Gagal menambah klub: ' . $e->getMessage())->withInput();
        }
    }

    /**
     * Display the specified club
     */
    public function show_clubs(Club $club)
    {
        return view('superadmin.clubs.show', compact('club'));
    }

    /**
     * Show the form for editing the specified club
     */
    public function edit_clubs(Club $club)
    {
        return view('superadmin.clubs.edit', compact('club'));
    }

    /**
     * Update the specified club in database
     */
    public function update(Request $request, Club $club)
    {
        $validated = $request->validate([
            'name'     => 'required|string|max:255|unique:clubs,name,' . $club->id,
            'province' => 'required|string',
            'city'     => 'required|string',
            'address'  => 'required|string',
            'phone'    => 'required|string|max:20',
            'email'    => 'required|email|unique:clubs,email,' . $club->id,
            'logo'     => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'banner'   => 'nullable|image|mimes:jpeg,png,jpg|max:5120',
            'password' => 'nullable|string|min:6|confirmed',
        ]);

        try {
            $club->name     = $validated['name'];
            $club->province = $validated['province'];
            $club->city     = $validated['city'];
            $club->address  = $validated['address'];
            $club->phone    = $validated['phone'];
            $club->email    = $validated['email'];

            // Handle Logo Upload
            if ($request->hasFile('logo')) {
                if ($club->logo_url) {
                    $oldFile = str_replace('clubs/logos/', '', $club->logo_url);
                    Storage::disk('public')->delete('clubs/logos/' . $oldFile);
                }
                $logoPath = $request->file('logo')->store('clubs/logos', 'public');
                $club->logo_url = 'clubs/logos/' . basename($logoPath);
            }

            // Handle Banner Upload
            if ($request->hasFile('banner')) {
                if ($club->banner_url) {
                    $oldFile = str_replace('clubs/banners/', '', $club->banner_url);
                    Storage::disk('public')->delete('clubs/banners/' . $oldFile);
                }
                $bannerPath = $request->file('banner')->store('clubs/banners', 'public');
                $club->banner_url = 'clubs/banners/' . basename($bannerPath);
            }

            // Update password jika ada
            if (!empty($validated['password'])) {
                $club->password = Hash::make($validated['password']);
            }

            $club->save();

            return redirect()->route('super.clubs.management.index')
                ->with('success', 'Klub berhasil diperbarui!');
        } catch (\Exception $e) {
            return back()->with('error', 'Gagal mengupdate klub: ' . $e->getMessage())->withInput();
        }
    }

    /**
     * Delete the specified club
     */
    public function destroy_clubs(Club $club)
    {
        try {
            // Hapus logo jika ada
            if ($club->logo_url) {
                $file = str_replace('clubs/logos/', '', $club->logo_url);
                Storage::disk('public')->delete('clubs/logos/' . $file);
            }

            // Hapus banner jika ada
            if ($club->banner_url) {
                $file = str_replace('clubs/banners/', '', $club->banner_url);
                Storage::disk('public')->delete('clubs/banners/' . $file);
            }

            $club->delete();

            return redirect()->route('super.clubs.management.index')
                ->with('success', 'Klub berhasil dihapus!');
        } catch (\Exception $e) {
            return back()->with('error', 'Gagal menghapus klub: ' . $e->getMessage());
        }
    }


    // ADMIN DATANGG😂

    ///////////////////////////////////////////

    public function index_admin()
    {
        $admins = Admin::latest()->paginate(15);
        return view('superadmin.admins.index', compact('admins'));
    }

    /**
     * Selamat datang admin baru 😍
     */
    public function create_admin()
    {
        return view('superadmin.admins.create');
    }

    /**
     * Menyimpan admin baru 😎
     */
    public function store_admin(Request $request)
    {
        $validated = $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|unique:admins,email',
            'password' => 'required|string|min:6|confirmed',
        ]);

        try {
            Admin::create([
                'name'     => $validated['name'],
                'email'    => $validated['email'],
                'password' => Hash::make($validated['password']),
            ]);

            return redirect()->route('super.admins.management.index')
                ->with('success', 'Admin berhasil ditambahkan!');
        } catch (\Exception $e) {
            return back()->with('error', 'Gagal menambah admin: ' . $e->getMessage())->withInput();
        }
    }

    /**
     * Menampilkan detail admin 😍
     */
    public function show_admin(Admin $admin)
    {
        return view('superadmin.admins.show', compact('admin'));
    }

    /**
     * Mengolah admin 😎
     */
    public function edit_admin(Admin $admin)
    {
        return view('superadmin.admins.edit', compact('admin'));
    }

    /**
     * Memperbarui admin 😃
     */
    public function update_admin(Request $request, Admin $admin)
    {
        $validated = $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|unique:admins,email,' . $admin->id,
            'password' => 'nullable|string|min:6|confirmed',
        ]);

        try {
            $admin->name  = $validated['name'];
            $admin->email = $validated['email'];

            if (!empty($validated['password'])) {
                $admin->password = Hash::make($validated['password']);
            }

            $admin->save();

            return redirect()->route('super.admins.management.index')
                ->with('success', 'Admin berhasil diperbarui!');
        } catch (\Exception $e) {
            return back()->with('error', 'Gagal mengupdate admin: ' . $e->getMessage())->withInput();
        }
    }

    /**
     * Menghapus admin 😭
     */
    public function destroy_admin(Admin $admin)
    {
        try {
            $admin->delete();

            return redirect()->route('super.admins.management.index')
                ->with('success', 'Admin berhasil dihapus!');
        } catch (\Exception $e) {
            return back()->with('error', 'Gagal menghapus admin: ' . $e->getMessage());
        }
    }
}