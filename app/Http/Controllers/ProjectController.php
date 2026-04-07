<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\ProjectMember;
use App\Models\Skill;
use App\Models\Notification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class ProjectController extends Controller
{
    /**
     * Tampilkan semua project yang sedang open
     */
    public function index(Request $request)
    {
        $query = Project::with(['owner', 'skills']);

        // 1. Filter berdasarkan Judul Proyek (Search Bar)
        if ($request->filled('search')) {
            $query->where('title', 'like', '%' . $request->search . '%');
        }

        // 2. Filter berdasarkan Kategori (Landing Page, dll)
        if ($request->filled('category')) {
            $query->where('category', $request->category);
        }

        // 3. Filter berdasarkan Tech Stack (Dropdown)
        if ($request->filled('skill')) {
            $query->whereHas('skills', function ($q) use ($request) {
                $q->where('name', $request->skill);
            });
        }

        // 4. Filter Status Tim (Masih Butuh Tim / Hampir Penuh)
        if ($request->filled('status')) {
            if ($request->status == 'available') {
                // Mencari proyek yang jumlah anggotanya belum mencapai max_members
                $query->whereRaw('(SELECT COUNT(*) FROM project_members WHERE project_members.project_id = projects.id AND status = "accepted") < max_members');
            }
        }

        $projects = $query->latest()->paginate(6);

        // Ambil daftar skill untuk ditampilkan di dropdown filter
        $skills = \App\Models\Skill::all();

        return view('projects.index', compact('projects', 'skills'));
    }

    /**
     * Tampilkan form buat project baru
     */
    public function create()
    {
        $skills = Skill::orderBy('category')->orderBy('name')->get();
        return view('projects.create', compact('skills'));
    }

    /**
     * Simpan project baru ke database
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'category' => 'required|string|max:100',
            'deadline' => 'required|date|after:today',
            'max_members' => 'required|integer|min:1|max:20',
            'skills' => 'required|array|min:1',
            'skills.*' => 'exists:skills,id',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        $project = Project::create([
            'owner_id' => Auth::id(),
            'title' => $request->title,
            'description' => $request->description,
            'category' => $request->category,
            'deadline' => $request->deadline,
            'max_members' => $request->max_members,
            'status' => 'open',
        ]);

        $project->skills()->attach($request->skills);

        return redirect()->route('projects.detail', $project->id)
            ->with('success', 'Project berhasil dibuat!');
    }

    /**
     * Tampilkan detail project (Logika Utama Pelamar & Owner)
     */
    public function detail($id)
    {
        // Load semua relasi yang dibutuhkan termasuk pelamar pending
        $project = Project::with(['owner', 'skills', 'members', 'pendingMembers'])
            ->findOrFail($id);

        $user = Auth::user();
        $matchPercentage = 0;
        $alreadyJoined = false;
        $joinStatus = null;

        if ($user) {
            $matchPercentage = $project->calculateMatchPercentage($user);

            // Cek status pendaftaran user di project ini
            $membership = ProjectMember::where('project_id', $project->id)
                ->where('user_id', $user->id)
                ->first();

            if ($membership) {
                $alreadyJoined = true;
                $joinStatus = $membership->status;
            }
        }

        return view('projects.detail', compact('project', 'matchPercentage', 'alreadyJoined', 'joinStatus'));
    }

    /**
     * Fungsi Join Project dengan input Kontribusi & Role
     */
    public function join(Request $request, $id)
    {
        $project = Project::findOrFail($id);

        if ($project->owner_id === Auth::id()) {
            return back()->with('error', 'Tidak bisa join project sendiri!');
        }

        $existing = ProjectMember::where('project_id', $project->id)
            ->where('user_id', Auth::id())
            ->first();

        if ($existing) {
            return back()->with('error', 'Anda sudah join atau memiliki request pending.');
        }

        if ($project->isFull()) {
            return back()->with('error', 'Project sudah penuh!');
        }

        $request->validate([
            'role' => 'required|string|max:100',
            'contribution' => 'required|string',
            'commitment_hours' => 'required|integer|min:1',
        ]);

        ProjectMember::create([
            'project_id' => $project->id,
            'user_id' => Auth::id(),
            'status' => 'pending',
            'role' => $request->role,
            'contribution' => $request->contribution,
            'commitment_hours' => $request->commitment_hours,
            'joined_at' => now(),
        ]);

        // Notifikasi ke owner
        Notification::createNotification(
            $project->owner_id,
            'join_request',
            'Request Join Baru!',
            Auth::user()->name . ' melamar sebagai ' . $request->role . ' di project ' . $project->title,
            route('projects.detail', $id)
        );

        return back()->with('success', 'Aplikasi berhasil dikirim! Menunggu konfirmasi owner.');
    }

    /**
     * Terima Pelamar (Owner Only)
     */
    public function acceptMember($projectId, $memberId)
    {
        $project = Project::findOrFail($projectId);

        if ($project->owner_id !== Auth::id()) {
            return back()->with('error', 'Akses ditolak!');
        }

        if ($project->isFull()) {
            return back()->with('error', 'Project sudah penuh!');
        }

        $projectMember = ProjectMember::where('project_id', $projectId)
            ->where('user_id', $memberId)
            ->where('status', 'pending')
            ->firstOrFail();

        $projectMember->update([
            'status' => 'accepted',
            'joined_at' => now(),
        ]);

        return back()->with('success', 'Anggota berhasil diterima!');
    }

    /**
     * Tolak Pelamar (Owner Only)
     */
    public function rejectMember($projectId, $memberId)
    {
        $project = Project::findOrFail($projectId);

        if ($project->owner_id !== Auth::id()) {
            return back()->with('error', 'Akses ditolak!');
        }

        $projectMember = ProjectMember::where('project_id', $projectId)
            ->where('user_id', $memberId)
            ->where('status', 'pending')
            ->firstOrFail();

        $projectMember->update(['status' => 'rejected']);

        return back()->with('success', 'Pendaftaran ditolak.');
    }

    /**
     * Dashboard Project Saya (Owned & Joined)
     */
    public function myProjects()
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();
        $ownedProjects = $user->ownedProjects()->with(['skills', 'members'])->latest()->get();
        $joinedProjects = $user->joinedProjects()
            ->wherePivot('status', 'accepted')
            ->with(['owner', 'skills'])
            ->latest()
            ->get();

        return view('projects.my-projects', compact('ownedProjects', 'joinedProjects'));
    }

    /**
     * Update Status Project (Open/Closed/Completed)
     */
    public function updateStatus($id, Request $request)
    {
        $project = Project::findOrFail($id);

        if ($project->owner_id !== Auth::id()) {
            return back()->with('error', 'Akses ditolak!');
        }

        $request->validate(['status' => 'required|in:open,closed,completed']);

        $project->update(['status' => $request->status]);

        return back()->with('success', 'Status project diperbarui!');
    }

    /**
     * Halaman Kerja Team (Workspace)
     */
    public function workspace($id)
    {
        $project = Project::with(['tasks', 'chats', 'members'])->findOrFail($id);

        $isAcceptedMember = ProjectMember::where('project_id', $id)
            ->where('user_id', Auth::id())
            ->where('status', 'accepted')
            ->exists();

        if ($project->owner_id !== Auth::id() && !$isAcceptedMember) {
            return redirect()->route('projects.index')->with('error', 'Anda tidak memiliki akses ke workspace ini.');
        }

        return view('projects.workspace', compact('project'));
    }

    public function removeMember($projectId, $memberId)
    {
        // Cari proyeknya
        $project = Project::findOrFail($projectId);

        // Pastikan hanya Owner yang bisa menghapus anggota
        if (auth()->id() !== $project->owner_id) {
            return redirect()->back()->with('error', 'Anda tidak memiliki akses untuk melakukan ini.');
        }

        // Hapus anggota dari table pivot (asumsi nama relasi di model adalah members)
        $project->members()->detach($memberId);

        return redirect()->back()->with('success', 'Anggota berhasil dihapus dari tim.');
    }
}
