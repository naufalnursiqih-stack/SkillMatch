<?php

namespace App\Http\Controllers;

use App\Models\Skill;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class SkillController extends Controller
{
    /**
     * Tampilkan semua skill
     */
    public function index()
    {
        $skills = Skill::orderBy('category')->orderBy('name')->get();
        return view('skill.index', compact('skills'));
    }

    /**
     * Tambah skill baru (untuk admin)
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255|unique:skills',
            'category' => 'required|string|max:100',
            'description' => 'nullable|string|max:500',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        Skill::create([
            'name' => $request->name,
            'category' => $request->category,
            'description' => $request->description,
        ]);

        return back()->with('success', 'Skill berhasil ditambahkan!');
    }

    /**
     * Hapus skill (untuk admin)
     */
    public function destroy($id)
    {
        $skill = Skill::findOrFail($id);
        $skill->delete();

        return back()->with('success', 'Skill berhasil dihapus!');
    }

    /**
     * Get skills by category (API untuk dropdown)
     */
    public function getByCategory($category)
    {
        $skills = Skill::where('category', $category)->get();
        return response()->json($skills);
    }
}
