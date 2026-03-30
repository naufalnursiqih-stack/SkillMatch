@extends('layout')

@section('title', 'Project Workspace')

@section('content')
<div class="container mx-auto px-4 py-8">
    <h1 class="text-3xl font-bold mb-2">{{ $project->title }}</h1>
    <p class="text-gray-600 mb-6">{{ $project->description }}</p>
    
    <!-- Progress Bar -->
    <div class="mb-6">
        <div class="flex justify-between mb-2">
            <span class="font-semibold">Progress</span>
            <span class="font-semibold">{{ $project->progress }}%</span>
        </div>
        <div class="w-full bg-gray-200 rounded-full h-4">
            <div class="bg-blue-600 h-4 rounded-full" style="width: {{ $project->progress }}%"></div>
        </div>
    </div>

    <!-- Tabs -->
    <div class="mb-6 border-b">
        <nav class="-mb-px flex space-x-8">
            <button onclick="showTab('overview')" id="tab-overview" class="ws-tab border-b-2 border-blue-500 py-4 px-1 font-medium text-blue-600">Overview</button>
            <button onclick="showTab('tasks')" id="tab-tasks" class="ws-tab border-b-2 border-transparent py-4 px-1 font-medium text-gray-500">Tasks</button>
            <button onclick="showTab('chat')" id="tab-chat" class="ws-tab border-b-2 border-transparent py-4 px-1 font-medium text-gray-500">Chat</button>
            <button onclick="showTab('members')" id="tab-members" class="ws-tab border-b-2 border-transparent py-4 px-1 font-medium text-gray-500">Members</button>
        </nav>
    </div>

    <!-- Tab: Overview -->
    <div id="content-overview" class="ws-content">
        <div class="grid grid-cols-3 gap-4 mb-6">
            <div class="bg-white p-6 rounded-lg shadow">
                <h3 class="text-sm text-gray-600">Total Tasks</h3>
                <p class="text-3xl font-bold">{{ $project->tasks->count() }}</p>
            </div>
            <div class="bg-white p-6 rounded-lg shadow">
                <h3 class="text-sm text-gray-600">Completed</h3>
                <p class="text-3xl font-bold text-green-600">{{ $project->tasks->where('status', 'done')->count() }}</p>
            </div>
            <div class="bg-white p-6 rounded-lg shadow">
                <h3 class="text-sm text-gray-600">In Progress</h3>
                <p class="text-3xl font-bold text-blue-600">{{ $project->tasks->where('status', 'in_progress')->count() }}</p>
            </div>
        </div>
    </div>

    <!-- Tab: Tasks -->
    <div id="content-tasks" class="ws-content hidden">
        @if($project->isOwner(Auth::id()))
        <button onclick="toggleTaskForm()" class="mb-4 bg-green-600 text-white px-4 py-2 rounded">+ Buat Task</button>
        
        <div id="task-form" class="hidden mb-6 bg-white p-4 rounded-lg shadow">
            <form action="{{ route('tasks.store', $project->id) }}" method="POST">
                @csrf
                <div class="space-y-3">
                    <input type="text" name="title" placeholder="Judul Task" class="w-full border rounded px-3 py-2" required>
                    <textarea name="description" placeholder="Deskripsi" rows="2" class="w-full border rounded px-3 py-2"></textarea>
                    <select name="assigned_to" class="w-full border rounded px-3 py-2">
                        <option value="">Assign ke...</option>
                        @foreach($project->acceptedMembers as $member)
                        <option value="{{ $member->id }}">{{ $member->name }}</option>
                        @endforeach
                    </select>
                    <select name="priority" class="border rounded px-3 py-2" required>
                        <option value="low">Low</option>
                        <option value="medium" selected>Medium</option>
                        <option value="high">High</option>
                    </select>
                    <input type="date" name="deadline" class="border rounded px-3 py-2">
                </div>
                <button type="submit" class="mt-3 bg-blue-600 text-white px-4 py-2 rounded">Buat Task</button>
            </form>
        </div>
        @endif

        <div class="space-y-3">
            @forelse($project->tasks as $task)
            <div class="bg-white p-4 rounded-lg shadow">
                <div class="flex justify-between items-start">
                    <div class="flex-1">
                        <h4 class="font-bold">{{ $task->title }}</h4>
                        <p class="text-sm text-gray-600">{{ $task->description }}</p>
                        @if($task->assignee)
                        <p class="text-sm mt-2">
                            <i class="fas fa-user"></i> {{ $task->assignee->name }}
                        </p>
                        @endif
                    </div>
                    <div class="text-right">
                        <form action="{{ route('tasks.update', $task->id) }}" method="POST" class="inline">
                            @csrf @method('PUT')
                            <select name="status" onchange="this.form.submit()" class="border rounded px-2 py-1 text-sm">
                                <option value="to_do" {{ $task->status == 'to_do' ? 'selected' : '' }}>To Do</option>
                                <option value="in_progress" {{ $task->status == 'in_progress' ? 'selected' : '' }}>In Progress</option>
                                <option value="done" {{ $task->status == 'done' ? 'selected' : '' }}>Done</option>
                            </select>
                        </form>
                    </div>
                </div>
            </div>
            @empty
            <p class="text-gray-500">Belum ada task</p>
            @endforelse
        </div>
    </div>

    <!-- Tab: Chat -->
    <div id="content-chat" class="ws-content hidden">
        <div class="bg-white rounded-lg shadow">
            <div class="h-96 overflow-y-auto p-4" id="chat-messages">
                @foreach($project->chats as $chat)
                <div class="mb-4 {{ $chat->user_id == Auth::id() ? 'text-right' : '' }}">
                    <div class="inline-block max-w-md">
                        <p class="text-xs text-gray-500 mb-1">{{ $chat->user->name }} • {{ $chat->formatted_time }}</p>
                        <div class="bg-gray-100 rounded-lg px-4 py-2 {{ $chat->user_id == Auth::id() ? 'bg-blue-100' : '' }}">
                            <p>{{ $chat->message }}</p>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
            <form action="{{ route('chat.send', $project->id) }}" method="POST" class="border-t p-4">
                @csrf
                <div class="flex gap-2">
                    <input type="text" name="message" placeholder="Ketik pesan..." class="flex-1 border rounded px-4 py-2" required>
                    <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded">Kirim</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Tab: Members -->
    <div id="content-members" class="ws-content hidden">
        <div class="grid grid-cols-2 gap-4">
            @foreach($project->acceptedMembers as $member)
            <div class="bg-white p-4 rounded-lg shadow">
                <h4 class="font-bold">{{ $member->name }}</h4>
                <p class="text-sm text-gray-600">{{ $member->pivot->role }}</p>
                <p class="text-xs text-gray-500 mt-2">{{ $member->pivot->commitment_hours }} jam/minggu</p>
            </div>
            @endforeach
        </div>
    </div>
</div>

<script>
function showTab(tab) {
    document.querySelectorAll('.ws-content').forEach(el => el.classList.add('hidden'));
    document.querySelectorAll('.ws-tab').forEach(el => {
        el.classList.remove('border-blue-500', 'text-blue-600');
        el.classList.add('border-transparent', 'text-gray-500');
    });
    
    document.getElementById('content-' + tab).classList.remove('hidden');
    const btn = document.getElementById('tab-' + tab);
    btn.classList.add('border-blue-500', 'text-blue-600');
    btn.classList.remove('border-transparent', 'text-gray-500');
}

function toggleTaskForm() {
    document.getElementById('task-form').classList.toggle('hidden');
}

// Auto scroll chat to bottom
const chatBox = document.getElementById('chat-messages');
if (chatBox) chatBox.scrollTop = chatBox.scrollHeight;
</script>
@endsection