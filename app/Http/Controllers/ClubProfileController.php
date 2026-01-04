<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Club;

class ClubProfileController extends Controller
{
    public function edit()
    {
        $club = Auth::guard('club')->user();
        return view('club.profile-edit', compact('club'));
    }

    /**
     * Update profile
     */
    public function update(Request $request)
    {
        $club = Auth::guard('club')->user();

        $request->validate([
            'name' => 'required|string|max:255',
            'province' => 'required|string|max:255',
            'city' => 'required|string|max:255',
            'address' => 'required|string|max:500',
            'phone' => 'required|string|max:20',
            'email' => 'required|email|unique:clubs,email,' . $club->id,
            'logo_url' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:5120',
        ]);

        $data = $request->only([
            'name',
            'province',
            'city',
            'address',
            'phone',
            'email',
        ]);

        // Handle logo upload
        if ($request->hasFile('logo_url')) {
            $file = $request->file('logo_url');
            $filename = time() . '_' . $club->id . '.' . $file->getClientOriginalExtension();
            $path = $file->storeAs('clubs/logos', $filename, 'public');
            $data['logo_url'] = 'storage/' . $path;
        }

        $club->update($data);

        return redirect()->route('club.index')
            ->with('success', 'Profil klub berhasil diperbarui!');
    }
}
