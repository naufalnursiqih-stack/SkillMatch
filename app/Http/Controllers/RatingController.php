<?php

namespace App\Http\Controllers;

use App\Models\Rating;
use App\Models\Project;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RatingController extends Controller
{
    public function create($projectId)
    {
        $project = Project::with('acceptedMembers')->findOrFail($projectId);

        // Check if user is member or owner
        if (!$project->isOwner(Auth::id()) && !$project->isAcceptedMember(Auth::id())) {
            return redirect()->route('projects.index')->with('error', 'Anda tidak memiliki akses');
        }

        // Check if project is completed
        if ($project->status != 'completed') {
            return back()->with('error', 'Rating hanya bisa diberikan untuk project yang sudah selesai');
        }

        $members = $project->acceptedMembers;

        // Get existing ratings from this user
        $existingRatings = Rating::where('project_id', $projectId)
            ->where('from_user_id', Auth::id())
            ->pluck('to_user_id')
            ->toArray();

        return view('rating.create', compact('project', 'members', 'existingRatings'));
    }

    public function store(Request $request, $projectId, $userId)
    {
        $project = Project::findOrFail($projectId);

        // Validations
        if (!$project->isOwner(Auth::id()) && !$project->isAcceptedMember(Auth::id())) {
            return back()->with('error', 'Anda tidak memiliki akses');
        }

        if ($project->status != 'completed') {
            return back()->with('error', 'Rating hanya bisa diberikan untuk project yang sudah selesai');
        }

        if ($userId == Auth::id()) {
            return back()->with('error', 'Tidak bisa memberi rating untuk diri sendiri');
        }

        $request->validate([
            'rating' => 'required|integer|min:1|max:5',
            'review' => 'nullable|string|max:500',
        ]);

        // Create or update rating
        Rating::updateOrCreate(
            [
                'project_id' => $projectId,
                'from_user_id' => Auth::id(),
                'to_user_id' => $userId,
            ],
            [
                'rating' => $request->rating,
                'review' => $request->review,
            ]
        );

        // Check and award badges
        $user = User::find($userId);
        $user->checkAndAwardBadges();

        return back()->with('success', 'Rating berhasil diberikan!');
    }
}
