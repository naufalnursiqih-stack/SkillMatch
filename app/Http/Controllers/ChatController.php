<?php

namespace App\Http\Controllers;

use App\Models\Chat;
use App\Models\Project;
use App\Models\User;
use App\Models\Notification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ChatController extends Controller
{
    // --- CHAT GROUP PROJECT ---
    public function index($projectId)
    {
        $project = Project::findOrFail($projectId);

        if (!$project->isOwner(Auth::id()) && !$project->isAcceptedMember(Auth::id())) {
            return redirect()->route('projects.index')->with('error', 'Anda tidak memiliki akses ke chat ini');
        }

        $chats = Chat::where('project_id', $projectId)
            ->with('user')
            ->orderBy('created_at', 'asc')
            ->get();

        return view('chat.index', compact('project', 'chats'));
    }

    public function send(Request $request, $projectId)
    {
        $project = Project::findOrFail($projectId);

        if (!$project->isOwner(Auth::id()) && !$project->isAcceptedMember(Auth::id())) {
            return back()->with('error', 'Anda tidak memiliki akses untuk mengirim pesan');
        }

        $request->validate(['message' => 'required|string|max:1000']);

        Chat::create([
            'project_id' => $projectId,
            'user_id' => Auth::id(),
            'message' => $request->message,
        ]);

        // Notifikasi ke anggota & owner
        $this->notifyProjectMembers($project);

        return back()->with('success', 'Pesan berhasil dikirim!');
    }

    // --- CHAT PRIBADI (PERSONAL DM) ---
    public function personalIndex($userId)
    {
        $receiver = User::findOrFail($userId);
        $myId = Auth::id();

        if ($myId == $userId) {
            return redirect()->back()->with('error', 'Tidak bisa chat dengan diri sendiri');
        }

        // Mengambil pesan antara dua user (bolak-balik) yang tidak terkait project
        $chats = Chat::whereNull('project_id')
            ->where(function ($query) use ($myId, $userId) {
                $query->where('user_id', $myId)->where('receiver_id', $userId);
            })
            ->orWhere(function ($query) use ($myId, $userId) {
                $query->where('user_id', $userId)->where('receiver_id', $myId);
            })
            ->with('user')
            ->orderBy('created_at', 'asc')
            ->get();

        return view('chat.personal', compact('receiver', 'chats'));
    }

    public function personalSend(Request $request, $userId)
    {
        $request->validate(['message' => 'required|string|max:1000']);

        Chat::create([
            'project_id' => null,
            'user_id' => Auth::id(),
            'receiver_id' => $userId,
            'message' => $request->message,
        ]);

        Notification::createNotification(
            $userId,
            'new_message',
            'Pesan Pribadi',
            Auth::user()->name . ' mengirimkan pesan pribadi baru.',
            route('chat.personal', Auth::id())
        );

        return back();
    }

    private function notifyProjectMembers($project)
    {
        $members = $project->acceptedMembers()->where('users.id', '!=', Auth::id())->get();
        foreach ($members as $member) {
            Notification::createNotification($member->id, 'new_message', 'Pesan Baru', Auth::user()->name . ' di ' . $project->title, route('chat.index', $project->id));
        }
        if ($project->owner_id != Auth::id()) {
            Notification::createNotification($project->owner_id, 'new_message', 'Pesan Baru', Auth::user()->name . ' di ' . $project->title, route('chat.index', $project->id));
        }
    }
}
