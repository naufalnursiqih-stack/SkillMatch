@extends('layout')

@section('title', 'Tasks - ' . $project->title)

@section('content')
<div class="container mx-auto px-4 py-8">
    <!-- Header -->
    <div class="mb-6">
        <div class="flex items-center justify-between mb-4">
            <div>
                <h1 class="text-3xl font-bold">Tasks - {{ $project->title }}</h1>
                <a href="{{ route('projects.workspace', $project->id) }}" class="text-blue-600 hover:underline text-sm">
                    <i class="fas fa-arrow-left mr-1"></i> Kembali ke Workspace
                </a>
            </div>
            
            @if($project->isOwner(Auth::id()))
            <button onclick="toggleTaskForm()" class="bg-green-600 text-white px-6 py-3 rounded-lg hover:bg-green-700 transition">
                <i class="fas fa-plus mr-2"></i> Buat Task Baru
            </button>
            @endif
        </div>

        <!-- Progress Bar -->
        <div class="bg-white rounded-lg shadow p-4">
            <div class="flex justify-between items-center mb-2">
                <span class="text-sm font-medium text-gray-700">Progress Keseluruhan</span>
                <span class="text-sm font-bold text-blue-600">
                    {{ $tasks->where('status', 'done')->count() }}/{{ $tasks->count() }} Tasks
                </span>
            </div>
            <div class="w-full bg-gray-200 rounded-full h-3">
                @php
                    $progress = $tasks->count() > 0 ? ($tasks->where('status', 'done')->count() / $tasks->count()) * 100 : 0;
                @endphp
                <div class="bg-blue-600 h-3 rounded-full transition-all" style="width: {{ $progress }}%"></div>
            </div>
        </div>
    </div>

    <!-- Form Create Task -->
    @if($project->isOwner(Auth::id()))
    <div id="task-form" class="hidden mb-6 bg-white rounded-lg shadow-lg p-6">
        <h3 class="text-xl font-bold mb-4">Buat Task Baru</h3>
        <form action="{{ route('tasks.store', $project->id) }}" method="POST">
            @csrf
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div class="md:col-span-2">
                    <label class="block text-sm font-medium mb-2">Judul Task</label>
                    <input type="text" name="title" class="w-full border rounded-lg px-4 py-2" placeholder="Nama task..." required>
                </div>
                
                <div class="md:col-span-2">
                    <label class="block text-sm font-medium mb-2">Deskripsi</label>
                    <textarea name="description" rows="3" class="w-full border rounded-lg px-4 py-2" placeholder="Detail task..."></textarea>
                </div>

                <div>
                    <label class="block text-sm font-medium mb-2">Assign Ke</label>
                    <select name="assigned_to" class="w-full border rounded-lg px-4 py-2">
                        <option value="">-- Pilih Member --</option>
                        @foreach($project->acceptedMembers as $member)
                        <option value="{{ $member->id }}">{{ $member->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-medium mb-2">Priority</label>
                    <select name="priority" class="w-full border rounded-lg px-4 py-2" required>
                        <option value="low">Low</option>
                        <option value="medium" selected>Medium</option>
                        <option value="high">High</option>
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-medium mb-2">Deadline</label>
                    <input type="date" name="deadline" class="w-full border rounded-lg px-4 py-2">
                </div>
            </div>

            <div class="mt-6 flex gap-3">
                <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded-lg hover:bg-blue-700">
                    <i class="fas fa-save mr-2"></i> Simpan Task
                </button>
                <button type="button" onclick="toggleTaskForm()" class="bg-gray-500 text-white px-6 py-2 rounded-lg hover:bg-gray-600">
                    Batal
                </button>
            </div>
        </form>
    </div>
    @endif

    <!-- Task Board (3 Columns) -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <!-- Column 1: To Do -->
        <div>
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-lg font-bold flex items-center">
                    <span class="w-3 h-3 bg-gray-400 rounded-full mr-2"></span>
                    To Do
                </h3>
                <span class="bg-gray-100 text-gray-700 px-3 py-1 rounded-full text-sm font-medium">
                    {{ $tasks->where('status', 'to_do')->count() }}
                </span>
            </div>
            
            <div class="space-y-3">
                @forelse($tasks->where('status', 'to_do') as $task)
                <div class="bg-white rounded-lg shadow-md p-4 border-l-4 border-gray-400 hover:shadow-lg transition">
                    <h4 class="font-bold text-gray-900 mb-2">{{ $task->title }}</h4>
                    
                    @if($task->description)
                    <p class="text-sm text-gray-600 mb-3">{{ Str::limit($task->description, 100) }}</p>
                    @endif
                    
                    <div class="flex items-center justify-between mb-3">
                        <span class="px-2 py-1 rounded text-xs font-medium
                            {{ $task->priority == 'high' ? 'bg-red-100 text-red-700' : '' }}
                            {{ $task->priority == 'medium' ? 'bg-yellow-100 text-yellow-700' : '' }}
                            {{ $task->priority == 'low' ? 'bg-green-100 text-green-700' : '' }}">
                            {{ ucfirst($task->priority) }} Priority
                        </span>
                        
                        @if($task->deadline)
                        <span class="text-xs {{ $task->isOverdue() ? 'text-red-600 font-bold' : 'text-gray-500' }}">
                            <i class="far fa-clock mr-1"></i>
                            {{ $task->deadline->format('d M') }}
                        </span>
                        @endif
                    </div>

                    @if($task->assignee)
                    <div class="flex items-center text-xs text-gray-600 mb-3">
                        <i class="fas fa-user mr-2"></i>
                        <span>{{ $task->assignee->name }}</span>
                    </div>
                    @endif

                    @if($task->assigned_to == Auth::id() || $project->isOwner(Auth::id()))
                    <form action="{{ route('tasks.update', $task->id) }}" method="POST">
                        @csrf @method('PUT')
                        <input type="hidden" name="status" value="in_progress">
                        <button type="submit" class="w-full text-sm bg-blue-500 text-white px-3 py-2 rounded-lg hover:bg-blue-600 transition">
                            <i class="fas fa-play mr-1"></i> Mulai Kerjakan
                        </button>
                    </form>
                    @endif
                </div>
                @empty
                <div class="text-center py-8 text-gray-400">
                    <i class="fas fa-inbox text-4xl mb-2"></i>
                    <p class="text-sm">Tidak ada task</p>
                </div>
                @endforelse
            </div>
        </div>

        <!-- Column 2: In Progress -->
        <div>
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-lg font-bold flex items-center">
                    <span class="w-3 h-3 bg-blue-500 rounded-full mr-2"></span>
                    In Progress
                </h3>
                <span class="bg-blue-100 text-blue-700 px-3 py-1 rounded-full text-sm font-medium">
                    {{ $tasks->where('status', 'in_progress')->count() }}
                </span>
            </div>
            
            <div class="space-y-3">
                @forelse($tasks->where('status', 'in_progress') as $task)
                <div class="bg-white rounded-lg shadow-md p-4 border-l-4 border-blue-500 hover:shadow-lg transition">
                    <h4 class="font-bold text-gray-900 mb-2">{{ $task->title }}</h4>
                    
                    @if($task->description)
                    <p class="text-sm text-gray-600 mb-3">{{ Str::limit($task->description, 100) }}</p>
                    @endif
                    
                    <div class="flex items-center justify-between mb-3">
                        <span class="px-2 py-1 rounded text-xs font-medium
                            {{ $task->priority == 'high' ? 'bg-red-100 text-red-700' : '' }}
                            {{ $task->priority == 'medium' ? 'bg-yellow-100 text-yellow-700' : '' }}
                            {{ $task->priority == 'low' ? 'bg-green-100 text-green-700' : '' }}">
                            {{ ucfirst($task->priority) }} Priority
                        </span>
                        
                        @if($task->deadline)
                        <span class="text-xs {{ $task->isOverdue() ? 'text-red-600 font-bold' : 'text-gray-500' }}">
                            <i class="far fa-clock mr-1"></i>
                            {{ $task->deadline->format('d M') }}
                        </span>
                        @endif
                    </div>

                    @if($task->assignee)
                    <div class="flex items-center text-xs text-gray-600 mb-3">
                        <i class="fas fa-user mr-2"></i>
                        <span>{{ $task->assignee->name }}</span>
                    </div>
                    @endif

                    @if($task->assigned_to == Auth::id() || $project->isOwner(Auth::id()))
                    <form action="{{ route('tasks.update', $task->id) }}" method="POST">
                        @csrf @method('PUT')
                        <input type="hidden" name="status" value="done">
                        <button type="submit" class="w-full text-sm bg-green-500 text-white px-3 py-2 rounded-lg hover:bg-green-600 transition">
                            <i class="fas fa-check mr-1"></i> Selesaikan
                        </button>
                    </form>
                    @endif
                </div>
                @empty
                <div class="text-center py-8 text-gray-400">
                    <i class="fas fa-inbox text-4xl mb-2"></i>
                    <p class="text-sm">Tidak ada task</p>
                </div>
                @endforelse
            </div>
        </div>

        <!-- Column 3: Done -->
        <div>
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-lg font-bold flex items-center">
                    <span class="w-3 h-3 bg-green-500 rounded-full mr-2"></span>
                    Done
                </h3>
                <span class="bg-green-100 text-green-700 px-3 py-1 rounded-full text-sm font-medium">
                    {{ $tasks->where('status', 'done')->count() }}
                </span>
            </div>
            
            <div class="space-y-3">
                @forelse($tasks->where('status', 'done') as $task)
                <div class="bg-white rounded-lg shadow-md p-4 border-l-4 border-green-500 opacity-75 hover:opacity-100 transition">
                    <h4 class="font-bold text-gray-900 mb-2 line-through">{{ $task->title }}</h4>
                    
                    @if($task->description)
                    <p class="text-sm text-gray-600 mb-3">{{ Str::limit($task->description, 100) }}</p>
                    @endif
                    
                    <div class="flex items-center justify-between mb-3">
                        <span class="px-2 py-1 bg-green-100 text-green-700 rounded text-xs font-medium">
                            <i class="fas fa-check mr-1"></i> Completed
                        </span>
                    </div>

                    @if($task->assignee)
                    <div class="flex items-center text-xs text-gray-600">
                        <i class="fas fa-user mr-2"></i>
                        <span>{{ $task->assignee->name }}</span>
                    </div>
                    @endif
                </div>
                @empty
                <div class="text-center py-8 text-gray-400">
                    <i class="fas fa-inbox text-4xl mb-2"></i>
                    <p class="text-sm">Tidak ada task</p>
                </div>
                @endforelse
            </div>
        </div>
    </div>
</div>

<script>
function toggleTaskForm() {
    const form = document.getElementById('task-form');
    form.classList.toggle('hidden');
    if (!form.classList.contains('hidden')) {
        form.scrollIntoView({ behavior: 'smooth', block: 'start' });
    }
}
</script>
@endsection