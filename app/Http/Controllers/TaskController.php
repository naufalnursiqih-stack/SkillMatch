<?php

namespace App\Http\Controllers;

use App\Models\Task;
use App\Models\Project;
use App\Models\Notification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TaskController extends Controller
{
    public function index($projectId)
    {
        $project = Project::with(['tasks.assignee', 'tasks.assigner'])->findOrFail($projectId);

        // Check if user is member or owner
        if (!$project->isOwner(Auth::id()) && !$project->isAcceptedMember(Auth::id())) {
            return redirect()->route('projects.index')->with('error', 'Anda tidak memiliki akses ke project ini');
        }

        $tasks = $project->tasks;

        return view('task.index', compact('project', 'tasks'));
    }

    public function store(Request $request, $projectId)
    {
        $project = Project::findOrFail($projectId);

        // Only owner can create tasks
        if (!$project->isOwner(Auth::id())) {
            return back()->with('error', 'Hanya owner yang bisa membuat task');
        }

        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'assigned_to' => 'nullable|exists:users,id',
            'priority' => 'required|in:low,medium,high',
            'deadline' => 'nullable|date',
        ]);

        $task = Task::create([
            'project_id' => $projectId,
            'assigned_to' => $request->assigned_to,
            'assigned_by' => Auth::id(),
            'title' => $request->title,
            'description' => $request->description,
            'status' => 'to_do',
            'priority' => $request->priority,
            'deadline' => $request->deadline,
        ]);

        // Notify assigned user
        if ($request->assigned_to) {
            Notification::createNotification(
                $request->assigned_to,
                'task_assigned',
                'Task Baru!',
                "Kamu mendapat task baru: {$task->title}",
                route('tasks.index', $projectId)
            );
        }

        return back()->with('success', 'Task berhasil dibuat!');
    }

    public function update(Request $request, $id)
    {
        $task = Task::findOrFail($id);

        // Check permission
        if (!$task->project->isOwner(Auth::id()) && $task->assigned_to != Auth::id()) {
            return back()->with('error', 'Anda tidak memiliki akses untuk update task ini');
        }

        $request->validate([
            'status' => 'required|in:to_do,in_progress,done',
        ]);

        $task->update(['status' => $request->status]);

        // Update project progress
        $task->project->updateProgress();

        // Notify owner if task completed
        if ($request->status == 'done') {
            Notification::createNotification(
                $task->project->owner_id,
                'task_completed',
                'Task Selesai!',
                "{$task->assignee->name} menyelesaikan task: {$task->title}",
                route('tasks.index', $task->project_id)
            );
        }

        return back()->with('success', 'Status task berhasil diupdate!');
    }

    public function destroy($id)
    {
        $task = Task::findOrFail($id);

        // Only owner can delete
        if (!$task->project->isOwner(Auth::id())) {
            return back()->with('error', 'Hanya owner yang bisa menghapus task');
        }

        $task->delete();

        // Update progress
        $task->project->updateProgress();

        return back()->with('success', 'Task berhasil dihapus!');
    }
}
