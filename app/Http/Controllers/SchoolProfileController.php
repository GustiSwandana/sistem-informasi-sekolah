<?php

namespace App\Http\Controllers;

use App\Models\SchoolProfile;
use Illuminate\Http\Request;

class SchoolProfileController extends Controller
{
    public function edit()
    {
        $profile = SchoolProfile::first();

        return view('school-profile.edit', compact('profile'));
    }

    public function update(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:150',
            'npsn' => 'nullable|string|max:30',
            'nss' => 'nullable|string|max:30',
            'address' => 'nullable|string|max:255',
            'city' => 'nullable|string|max:100',
            'province' => 'nullable|string|max:100',
            'phone' => 'nullable|string|max:30',
            'email' => 'nullable|email|max:150',
            'principal_name' => 'nullable|string|max:120',
        ]);

        $profile = SchoolProfile::first();
        if ($profile) {
            $profile->update($validated);
        } else {
            $profile = SchoolProfile::create($validated);
        }

        return back()->with('status', [
            'type' => 'success',
            'message' => 'Profil sekolah diperbarui.',
        ]);
    }
}
