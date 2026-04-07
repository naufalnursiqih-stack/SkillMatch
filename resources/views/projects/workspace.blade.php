@extends('layout')

@section('title', 'Project Workspace | SkillMatch')

@section('content')
<div class="min-h-screen bg-black text-white py-10 px-4 sm:px-6 lg:px-8 font-sans">
    <div class="max-w-7xl mx-auto">
        
        <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-12 gap-6">
            <div>
                <nav class="flex mb-4 text-xs tracking-widest uppercase text-gray-500">
                    <a href="{{ route('projects.index') }}" class="hover:text-white transition">Projects</a>
                    <span class="mx-2">/</span>
                    <span class="text-blue-500">Workspace</span>
                </nav>
                <h1 class="text-5xl font-black tracking-tighter text-white">
                    {{ strtoupper($project->title) }}<span class="text-blue-600">.</span>
                </h1>
                <p class="mt-3 text-gray-400 max-w-2xl font-light leading-relaxed">{{ $project->description }}</p>
            </div>
            
            <div class="flex items-center gap-3">
                <div class="px-5 py-2 rounded-full bg-white/5 border border-white/10 backdrop-blur-md">
                    <span class="text-[10px] font-bold uppercase tracking-[0.2em] text-blue-500">{{ $project->category ?? 'General' }}</span>
                </div>
                <div class="px-5 py-2 rounded-full bg-blue-600 border border-blue-500">
                    <span class="text-[10px] font-bold uppercase tracking-[0.2em] text-white">{{ strtoupper($project->status) }}</span>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-10">
            <div class="md:col-span-2 bg-[#080808] border border-white/5 p-8 rounded-3xl relative overflow-hidden group">
                <div class="absolute top-0 right-0 w-32 h-32 bg-blue-600/10 blur-[50px] rounded-full"></div>
                <div class="relative z-10">
                    <div class="flex justify-between items-end mb-6">
                        <span class="text-gray-500 text-xs font-bold uppercase tracking-widest">System Progress</span>
                        <span class="text-4xl font-black text-white tracking-tighter">{{ $project->progress ?? 0 }}%</span>
                    </div>
                    <div class="w-full bg-white/5 rounded-full h-1.5 overflow-hidden">
                        <div class="bg-blue-600 h-full rounded-full transition-all duration-1000 shadow-[0_0_20px_rgba(37,99,235,0.8)]" 
                             style="width: {{ $project->progress ?? 0 }}%"></div>
                    </div>
                </div>
            </div>
            
            <div class="bg-[#080808] border border-white/5 p-8 rounded-3xl hover:border-blue-600/50 transition-all duration-500">
                <p class="text-gray-500 text-xs font-bold uppercase tracking-widest mb-2">Total Stack</p>
                <p class="text-4xl font-black text-white tracking-tighter">{{ $project->tasks->count() }}</p>
            </div>
            
            <div class="bg-[#080808] border border-white/5 p-8 rounded-3xl hover:border-white/20 transition-all duration-500">
                <p class="text-gray-500 text-xs font-bold uppercase tracking-widest mb-2">Success Rate</p>
                <p class="text-4xl font-black text-blue-500 tracking-tighter">
                    {{ $project->tasks->count() > 0 ? round(($project->tasks->where('status', 'done')->count() / $project->tasks->count()) * 100) : 0 }}%
                </p>
            </div>
        </div>

        <div class="mb-10 border-b border-white/5">
            <nav class="flex space-x-12">
                @foreach(['overview', 'tasks', 'chat', 'members'] as $tab)
                <button onclick="showTab('{{ $tab }}')" id="tab-{{ $tab }}" 
                    class="ws-tab relative py-4 text-xs font-bold uppercase tracking-[0.2em] transition-all duration-300 {{ $tab == 'overview' ? 'text-white' : 'text-gray-600 hover:text-gray-300' }}">
                    {{ $tab }}
                    @if($tab == 'overview')
                    <div id="active-line-{{ $tab }}" class="absolute bottom-0 left-0 w-full h-[2px] bg-blue-600 shadow-[0_0_10px_rgba(37,99,235,0.8)]"></div>
                    @endif
                </button>
                @endforeach
            </nav>
        </div>

        <div class="min-h-[400px]">
            
            <div id="content-overview" class="ws-content animate-fadeIn">
                <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                    <div class="md:col-span-2">
                        <div class="bg-[#080808] border border-white/5 p-10 rounded-[2rem] shadow-2xl">
                            <h3 class="text-xs font-bold text-blue-500 uppercase tracking-[0.3em] mb-6 flex items-center gap-3">
                                <span class="w-8 h-[1px] bg-blue-600"></span> core_objective
                            </h3>
                            <p class="text-gray-300 text-lg font-light leading-relaxed italic">"{{ $project->description }}"</p>
                        </div>
                    </div>
                    
                    <div class="bg-white/5 backdrop-blur-xl border border-white/10 p-8 rounded-[2rem]">
                        <h3 class="text-xs font-bold text-white uppercase tracking-widest mb-6">Recent Log</h3>
                        <div class="space-y-6">
                            @forelse($project->tasks->where('status', 'done')->take(3) as $doneTask)
                            <div class="flex gap-4">
                                <div class="w-1 h-10 bg-blue-600 rounded-full"></div>
                                <div>
                                    <p class="text-sm font-bold text-gray-200">{{ $doneTask->title }}</p>
                                    <p class="text-[10px] text-gray-500 uppercase">Deployed Successfully</p>
                                </div>
                            </div>
                            @empty
                            <p class="text-xs text-gray-600 italic uppercase tracking-tighter">System idle: no recent activities</p>
                            @endforelse
                        </div>
                    </div>
                </div>
            </div>

            <div id="content-tasks" class="ws-content hidden animate-fadeIn">
                <div class="flex justify-between items-center mb-8">
                    <h3 class="text-2xl font-black tracking-tighter uppercase">Task_Manager</h3>
                    @if($project->isOwner(Auth::id()))
                    <button onclick="toggleTaskForm()" class="bg-white text-black text-[10px] font-black uppercase tracking-[0.2em] py-3 px-8 rounded-full hover:bg-blue-600 hover:text-white transition-all duration-300">
                        + Initialize Task
                    </button>
                    @endif
                </div>

                @if($project->isOwner(Auth::id()))
                <div id="task-form" class="hidden mb-10 bg-white p-[1px] rounded-[2rem] overflow-hidden transition-all duration-500">
                    <div class="bg-black p-8 rounded-[2rem]">
                        <form action="{{ route('tasks.store', $project->id) }}" method="POST" class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            @csrf
                            <input type="text" name="title" placeholder="TASK TITLE" class="bg-transparent border-b border-white/10 py-4 text-white focus:border-blue-600 outline-none uppercase text-xs font-bold tracking-widest" required>
                            <select name="assigned_to" class="bg-transparent border-b border-white/10 py-4 text-white focus:border-blue-600 outline-none text-xs font-bold uppercase tracking-widest">
                                <option class="bg-black" value="">SELECT AGENT</option>
                                @foreach($project->acceptedMembers as $member)
                                <option class="bg-black" value="{{ $member->id }}">{{ strtoupper($member->name) }}</option>
                                @endforeach
                            </select>
                            <textarea name="description" placeholder="TECHNICAL SPECIFICATION" class="md:col-span-2 bg-transparent border-b border-white/10 py-4 text-white focus:border-blue-600 outline-none text-xs font-bold uppercase tracking-widest"></textarea>
                            <button type="submit" class="md:col-span-2 mt-4 bg-blue-600 py-4 rounded-xl font-black uppercase tracking-widest hover:bg-white hover:text-black transition-all">Execute Deployment</button>
                        </form>
                    </div>
                </div>
                @endif

                <div class="space-y-3">
                    @forelse($project->tasks as $task)
                    <div class="group bg-[#080808] border border-white/5 p-6 rounded-2xl hover:border-blue-600 transition-all duration-500 flex flex-col md:flex-row justify-between items-center gap-6">
                        <div class="flex items-center gap-6 w-full">
                            <div class="text-blue-600 text-xl font-light">0{{ $loop->iteration }}</div>
                            <div>
                                <h4 class="text-sm font-black uppercase tracking-widest text-white">{{ $task->title }}</h4>
                                <div class="flex items-center gap-4 mt-2">
                                    <span class="text-[10px] text-gray-500 font-bold uppercase tracking-tighter">Agent: {{ $task->assignee->name ?? 'None' }}</span>
                                    <span class="px-2 py-0.5 rounded bg-white/5 text-[9px] text-blue-400 border border-blue-500/20 font-bold uppercase">{{ $task->priority }}</span>
                                </div>
                            </div>
                        </div>
                        <div class="w-full md:w-auto">
                            <form action="{{ route('tasks.update', $task->id) }}" method="POST">
                                @csrf @method('PUT')
                                <select name="status" onchange="this.form.submit()" 
                                    class="bg-black border border-white/10 rounded-full px-6 py-2 text-[10px] font-black uppercase tracking-widest focus:border-blue-600 outline-none cursor-pointer {{ $task->status == 'done' ? 'text-green-500' : 'text-blue-500' }}">
                                    <option value="to_do" {{ $task->status == 'to_do' ? 'selected' : '' }}>Pending</option>
                                    <option value="in_progress" {{ $task->status == 'in_progress' ? 'selected' : '' }}>Active</option>
                                    <option value="done" {{ $task->status == 'done' ? 'selected' : '' }}>Resolved</option>
                                </select>
                            </form>
                        </div>
                    </div>
                    @empty
                    <div class="text-center py-24 bg-[#080808] rounded-[2.5rem] border border-dashed border-white/10">
                        <p class="text-gray-600 font-bold uppercase tracking-[0.3em] text-xs">No active stacks detected</p>
                    </div>
                    @endforelse
                </div>
            </div>

            <div id="content-chat" class="ws-content hidden animate-fadeIn">
                <div class="bg-[#080808] border border-white/5 rounded-[2.5rem] overflow-hidden flex flex-col h-[650px] shadow-2xl">
                    <div class="bg-white/[0.02] p-6 border-b border-white/5 flex items-center justify-between">
                        <div class="flex items-center gap-3">
                            <div class="w-2 h-2 rounded-full bg-blue-600 animate-ping"></div>
                            <h3 class="text-[10px] font-black uppercase tracking-[0.3em] text-white">Encrypted_Comm_Link</h3>
                        </div>
                        <span class="text-[10px] text-gray-600 font-mono tracking-tighter">CHANNEL_ID: {{ strtoupper(substr(md5($project->title), 0, 8)) }}</span>
                    </div>
                    <div class="flex-1 overflow-y-auto p-8 space-y-8 scrollbar-hide" id="chat-messages">
                        @foreach($project->chats as $chat)
                        <div class="flex {{ $chat->user_id == Auth::id() ? 'justify-end' : 'justify-start' }}">
                            <div class="max-w-[75%]">
                                <div class="flex items-center gap-3 mb-2 {{ $chat->user_id == Auth::id() ? 'flex-row-reverse text-right' : '' }}">
                                    <span class="text-[9px] font-black uppercase tracking-widest text-blue-500">{{ $chat->user->name }}</span>
                                    <span class="text-[8px] text-gray-700 font-mono">{{ $chat->created_at->format('H:i:s') }}</span>
                                </div>
                                <div class="px-6 py-4 rounded-3xl text-sm leading-relaxed {{ $chat->user_id == Auth::id() ? 'bg-blue-600 text-white rounded-tr-none' : 'bg-white/5 text-gray-300 border border-white/10 rounded-tl-none' }}">
                                    {{ $chat->message }}
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                    <form action="{{ route('chat.send', $project->id) }}" method="POST" class="p-6 bg-black border-t border-white/5">
                        @csrf
                        <div class="flex gap-4">
                            <input type="text" name="message" autocomplete="off" placeholder="TRANSMIT MESSAGE..." 
                                class="flex-1 bg-white/5 border border-white/10 rounded-full px-8 py-4 text-xs font-bold tracking-widest text-white focus:border-blue-600 outline-none transition-all" required>
                            <button type="submit" class="bg-white text-black w-14 h-14 rounded-full hover:bg-blue-600 hover:text-white transition-all flex items-center justify-center group">
                                <i class="fas fa-paper-plane group-hover:rotate-12 transition-transform"></i>
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <div id="content-members" class="ws-content hidden animate-fadeIn">
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                    @foreach($project->acceptedMembers as $member)
                    <div class="group bg-[#080808] border border-white/5 p-8 rounded-[2rem] hover:border-white/20 transition-all duration-500 relative overflow-hidden">
                        <div class="absolute -bottom-4 -right-4 opacity-5 group-hover:opacity-10 transition-opacity">
                            <i class="fas fa-id-badge text-8xl text-white"></i>
                        </div>
                        <h4 class="text-sm font-black text-white uppercase tracking-widest mb-1">{{ $member->name }}</h4>
                        <p class="text-[10px] font-bold text-blue-500 uppercase tracking-[0.2em] mb-6">{{ $member->pivot->role }}</p>
                        <div class="flex items-center gap-3 text-[9px] font-bold text-gray-600 uppercase">
                            <i class="far fa-clock text-blue-600"></i>
                            <span>{{ $member->pivot->commitment_hours ?? 0 }} HR/WK CAP</span>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    @import url('https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@300;400;700&display=swap');
    
    body { font-family: 'Space Grotesk', sans-serif; background-color: black; }
    
    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(20px); }
        to { opacity: 1; transform: translateY(0); }
    }
    .animate-fadeIn { animation: fadeIn 0.6s cubic-bezier(0.16, 1, 0.3, 1) forwards; }
    .scrollbar-hide::-webkit-scrollbar { display: none; }
    
    /* Force specific styles even if parent has light mode classes */
    .bg-black { background-color: #000000 !important; }
    .text-white { color: #ffffff !important; }
    
    /* Dropdown customization */
    select option { background-color: #000000; color: white; }
</style>

<script>
function showTab(tab) {
    document.querySelectorAll('.ws-content').forEach(el => el.classList.add('hidden'));
    
    document.querySelectorAll('.ws-tab').forEach(el => {
        el.classList.remove('text-white');
        el.classList.add('text-gray-600');
        const line = el.querySelector('div');
        if(line) line.remove();
    });
    
    const activeContent = document.getElementById('content-' + tab);
    activeContent.classList.remove('hidden');
    
    const btn = document.getElementById('tab-' + tab);
    btn.classList.add('text-white');
    btn.classList.remove('text-gray-600');
    
    const line = document.createElement('div');
    line.className = 'absolute bottom-0 left-0 w-full h-[2px] bg-blue-600 shadow-[0_0_10px_rgba(37,99,235,0.8)]';
    btn.appendChild(line);
}

function toggleTaskForm() {
    const form = document.getElementById('task-form');
    form.classList.toggle('hidden');
}

const chatBox = document.getElementById('chat-messages');
if (chatBox) chatBox.scrollTop = chatBox.scrollHeight;
</script>
@endsection
