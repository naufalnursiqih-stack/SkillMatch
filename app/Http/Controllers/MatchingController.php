<?php

namespace App\Http\Controllers;

use App\Models\Project;
use Illuminate\Support\Facades\Auth;

class MatchingController extends Controller
{
    /**
     * Dashboard - tampilkan rekomendasi project berdasarkan skill
     */
    public function dashboard()
    {
        $user = Auth::user();

        // Get user skills
        $userSkillIds = $user->skills->pluck('id')->toArray();

        if (empty($userSkillIds)) {
            // Jika user belum punya skill, tampilkan semua project
            $recommendedProjects = Project::with(['owner', 'skills', 'members'])
                ->where('status', 'open')
                ->latest()
                ->take(6)
                ->get();

            $matchPercentages = [];
        } else {
            // Get projects yang skill-nya match dengan user
            $projects = Project::with(['owner', 'skills', 'members'])
                ->where('status', 'open')
                ->whereHas('skills', function ($query) use ($userSkillIds) {
                    $query->whereIn('skills.id', $userSkillIds);
                })
                ->get();

            // Calculate match percentage untuk setiap project
            $projectsWithMatch = [];
            foreach ($projects as $project) {
                $matchPercentage = $project->calculateMatchPercentage($user);
                $projectsWithMatch[] = [
                    'project' => $project,
                    'match' => $matchPercentage
                ];
            }

            // Sort by match percentage (tertinggi dulu)
            usort($projectsWithMatch, function ($a, $b) {
                return $b['match'] <=> $a['match'];
            });

            // Ambil top 6 rekomendasi
            $recommendedProjects = collect(array_slice($projectsWithMatch, 0, 6))
                ->map(function ($item) {
                    return $item['project'];
                });

            // Simpan match percentages untuk ditampilkan
            $matchPercentages = [];
            foreach ($projectsWithMatch as $item) {
                $matchPercentages[$item['project']->id] = $item['match'];
            }
        }

        // Get statistics
        $totalProjects = Project::where('status', 'open')->count();
        $myProjects = $user->ownedProjects()->count();
        $joinedProjects = $user->joinedProjects()
            ->wherePivot('status', 'accepted')
            ->count();

        return view('dashboard', compact(
            'recommendedProjects',
            'matchPercentages',
            'totalProjects',
            'myProjects',
            'joinedProjects'
        ));
    }

    /**
     * Cari project berdasarkan skill tertentu
     */
    public function searchBySkill($skillId)
    {
        $user = Auth::user();

        $projects = Project::with(['owner', 'skills', 'members'])
            ->where('status', 'open')
            ->whereHas('skills', function ($query) use ($skillId) {
                $query->where('skills.id', $skillId);
            })
            ->get();

        // Calculate match percentage
        $projectsWithMatch = [];
        foreach ($projects as $project) {
            $matchPercentage = $project->calculateMatchPercentage($user);
            $projectsWithMatch[] = [
                'project' => $project,
                'match' => $matchPercentage
            ];
        }

        // Sort by match
        usort($projectsWithMatch, function ($a, $b) {
            return $b['match'] <=> $a['match'];
        });

        return view('project.search-results', compact('projectsWithMatch'));
    }

    /**
     * Cari project dengan filter advanced
     */
    public function advancedSearch()
    {
        $user = Auth::user();
        $request = request();

        $query = Project::with(['owner', 'skills', 'members'])
            ->where('status', 'open');

        // Filter by category
        if ($request->has('category') && $request->category != '') {
            $query->where('category', $request->category);
        }

        // Filter by skills
        if ($request->has('skills') && !empty($request->skills)) {
            $query->whereHas('skills', function ($q) use ($request) {
                $q->whereIn('skills.id', $request->skills);
            });
        }

        // Filter by deadline
        if ($request->has('deadline_from')) {
            $query->where('deadline', '>=', $request->deadline_from);
        }
        if ($request->has('deadline_to')) {
            $query->where('deadline', '<=', $request->deadline_to);
        }

        // Filter by minimum match percentage
        $projects = $query->get();

        $projectsWithMatch = [];
        foreach ($projects as $project) {
            $matchPercentage = $project->calculateMatchPercentage($user);

            // Filter by minimum match
            if ($request->has('min_match') && $matchPercentage < $request->min_match) {
                continue;
            }

            $projectsWithMatch[] = [
                'project' => $project,
                'match' => $matchPercentage
            ];
        }

        // Sort by match
        usort($projectsWithMatch, function ($a, $b) {
            return $b['match'] <=> $a['match'];
        });

        return view('project.search-results', compact('projectsWithMatch'));
    }
}
