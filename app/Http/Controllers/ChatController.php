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

        $chat = Chat::create([
            'project_id' => $projectId,
            'user_id' => Auth::id(),
            'message' => $request->message,
        ]);

        $this->notifyProjectMembers($project);

        if ($request->expectsJson()) {
            return response()->json([
                'id' => $chat->id,
                'user_id' => $chat->user_id,
                'message' => (string)$chat->message,
                'formatted_time' => $chat->created_at->format('H:i'),
            ]);
        }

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

    /**
     * Mengirim pesan pribadi dengan dukungan AJAX (No Refresh)
     */
    public function personalSend(Request $request, $userId)
    {
        $request->validate(['message' => 'required|string|max:1000']);

        $chat = Chat::create([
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

        if ($request->expectsJson()) {
            return response()->json([
                'id' => $chat->id,
                'user_id' => $chat->user_id,
                'message' => (string)$chat->message,
                'formatted_time' => $chat->created_at->format('H:i'),
            ]);
        }

        return back();
    }

    /**
     * Menghapus pesan (Diri sendiri atau Semua Orang)
     */
    public function destroy(Request $request, $id)
    {
        $chat = Chat::findOrFail($id);

        if ($chat->user_id !== Auth::id() && $chat->receiver_id !== Auth::id()) {
            if ($request->expectsJson()) {
                return response()->json(['message' => 'Unauthorized'], 403);
            }
            return back()->with('error', 'Anda tidak memiliki akses.');
        }

        if ($request->type == 'all') {
            if ($chat->user_id == Auth::id()) {
                $chat->delete();
                if ($request->expectsJson()) {
                    return response()->json(['status' => 'success']);
                }
                return back()->with('success', 'Pesan dihapus untuk semua orang.');
            }

            if ($request->expectsJson()) {
                return response()->json(['message' => 'Forbidden'], 403);
            }
            return back()->with('error', 'Hanya pengirim yang bisa menghapus untuk semua.');
        } else {
            $chat->delete();
            if ($request->expectsJson()) {
                return response()->json(['status' => 'success']);
            }
            return back()->with('success', 'Pesan berhasil dihapus.');
        }
    }

    /**
     * Fitur Baru: Mengeluarkan anggota dari proyek
     */
    public function kickMember(Project $project, User $user)
    {
        // Validasi: Hanya Owner Proyek yang berhak
        if (Auth::id() !== $project->owner_id) {
            return back()->with('error', 'Hanya pemilik proyek yang memiliki otoritas ini.');
        }

        // Keamanan: Owner dilarang mengeluarkan diri sendiri
        if ($user->id === $project->owner_id) {
            return back()->with('error', 'Anda tidak bisa mengeluarkan diri sendiri.');
        }

        // Eksekusi: Lepas relasi anggota dari project
        $project->members()->detach($user->id);

        // Notifikasi untuk user yang dikeluarkan
        Notification::createNotification(
            $user->id,
            'kicked',
            'Update Status Tim',
            'Anda telah dikeluarkan dari proyek: ' . $project->title,
            route('projects.index')
        );

        return back()->with('success', "{$user->name} telah berhasil dikeluarkan dari tim.");
    }

    /**
     * Notifikasi otomatis untuk member project
     */
    private function notifyProjectMembers($project)
    {
        $members = $project->acceptedMembers()->where('users.id', '!=', Auth::id())->get();
        foreach ($members as $member) {
            Notification::createNotification(
                $member->id,
                'new_message',
                'Pesan Baru',
                Auth::user()->name . ' di ' . $project->title,
                route('chat.index', $project->id)
            );
        }

        if ($project->owner_id != Auth::id()) {
            Notification::createNotification(
                $project->owner_id,
                'new_message',
                'Pesan Baru',
                Auth::user()->name . ' di ' . $project->title,
                route('chat.index', $project->id)
            );
        }
    }
}
