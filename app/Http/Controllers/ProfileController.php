<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Portfolio;
use App\Models\Experience;
use App\Models\Interest;
use App\Models\Skill; // Pastikan ini di-import
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class ProfileController extends Controller
{
    public function edit()
    {
        $user = Auth::user()->load(['portfolios', 'experiences', 'interests', 'badges', 'skills']);
        $interests = Interest::all();

        // TAMBAHAN: Mengambil semua data skill untuk pilihan di view
        $allSkills = Skill::all();

        // TAMBAHAN: Menyertakan allSkills ke dalam compact
        return view('profile.edit', compact('user', 'interests', 'allSkills'));
    }

    public function update(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'name' => 'required|string|max:255',
            'nim' => 'required|string|max:20',
            'prodi' => 'required|string',
            'bio' => 'nullable|string',
            'phone' => 'nullable|string',
            'github_username' => 'nullable|string',
            'linkedin_url' => 'nullable|url',
            'avatar' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $data = $request->except('avatar');

        if ($request->hasFile('avatar')) {
            if ($user->avatar && Storage::disk('public')->exists($user->avatar)) {
                Storage::disk('public')->delete($user->avatar);
            }

            $path = $request->file('avatar')->store('avatars', 'public');
            $data['avatar'] = $path;
        }

        $user->update($data);

        return back()->with('success', 'Profil berhasil diupdate!');
    }

    public function updateSkills(Request $request)
    {
        $request->validate(['skills' => 'required|array']);

        // Sekarang sinkronisasi akan menggunakan ID dari checkbox yang sudah diperbaiki
        Auth::user()->skills()->sync($request->skills);

        return back()->with('success', 'Skill berhasil diupdate!');
    }

    public function updateInterests(Request $request)
    {
        $request->validate(['interests' => 'nullable|array']);

        Auth::user()->interests()->sync($request->interests ?? []);

        return back()->with('success', 'Minat berhasil diupdate!');
    }

    public function updatePassword(Request $request)
    {
        $request->validate([
            'current_password' => 'required',
            'new_password' => 'required|min:6|confirmed',
        ]);

        if (!Hash::check($request->current_password, Auth::user()->password)) {
            return back()->with('error', 'Password lama salah!');
        }

        Auth::user()->update(['password' => Hash::make($request->new_password)]);

        return back()->with('success', 'Password berhasil diubah!');
    }

    public function show($userId)
    {
        $user = User::with([
            'skills',
            'interests',
            'portfolios',
            'experiences',
            'badges',
            'ownedProjects',
            'joinedProjects'
        ])->findOrFail($userId);

        return view('profile.show', compact('user'));
    }

    public function storePortfolio(Request $request)
    {
        $request->validate([
            'title' => 'required|string',
            'description' => 'required|string',
            'url' => 'nullable|url',
            'github_url' => 'nullable|url',
            'technologies' => 'nullable|array',
        ]);

        Portfolio::create(array_merge($request->all(), ['user_id' => Auth::id()]));

        return back()->with('success', 'Portfolio berhasil ditambahkan!');
    }

    public function deletePortfolio($id)
    {
        Portfolio::where('id', $id)->where('user_id', Auth::id())->delete();
        return back()->with('success', 'Portfolio berhasil dihapus!');
    }

    public function storeExperience(Request $request)
    {
        $request->validate([
            'position' => 'required|string',
            'company_or_project' => 'required|string',
            'description' => 'required|string',
            'start_date' => 'required|date',
            'end_date' => 'nullable|date',
            'is_current' => 'boolean',
        ]);

        Experience::create(array_merge($request->all(), ['user_id' => Auth::id()]));

        return back()->with('success', 'Pengalaman berhasil ditambahkan!');
    }

    public function deleteExperience($id)
    {
        Experience::where('id', $id)->where('user_id', Auth::id())->delete();
        return back()->with('success', 'Pengalaman berhasil dihapus!');
    }
}
