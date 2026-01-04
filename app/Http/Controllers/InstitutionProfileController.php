<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Institution;

class InstitutionProfileController extends Controller
{
    
    public function show()
    {
        $institution = Auth::guard('institution')->user();
        return view('institution.profile-show', compact('institution'));
    }

    
    public function edit()
    {
        $institution = Auth::guard('institution')->user();
        return view('institution.profile-edit', compact('institution'));
    }

    /**
     * Update profile
     */
    public function update(Request $request)
    {
        $institution = Auth::guard('institution')->user();

        $request->validate([
            'name' => 'required|string|max:255',
            'type' => 'required|in:sekolah,universitas',
            'address' => 'required|string|max:500',
            'phone' => 'required|string|max:20',
            'email' => 'required|email|unique:institutions,email,' . $institution->id,
            'profile_photo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $data = $request->only([
            'name',
            'type',
            'address',
            'phone',
            'email',
        ]);

        // Handle profile photo upload
        if ($request->hasFile('profile_photo')) {
            $file = $request->file('profile_photo');
            $path = $file->store('institutions', 'public');
            $data['profile_photo'] = $path;
        }

        $institution->update($data);

        return redirect()->route('institution.dashboard')
            ->with('success', 'Profil institusi berhasil diperbarui!');
    }
}
