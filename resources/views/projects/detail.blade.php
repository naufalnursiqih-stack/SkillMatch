@extends('layout')

@section('title', $project->title . ' - SkillMatch')

@section('content')
{{-- NOTIFIKASI FLASH MESSAGES --}}
<div class="max-w-7xl mx-auto px-6 lg:px-12 mt-6">
    @if(session('success'))
        <div class="bg-blue-50 dark:bg-blue-900/20 border border-blue-200 dark:border-blue-800 text-blue-700 dark:text-blue-400 px-6 py-4 rounded-2xl flex items-center shadow-sm animate-fade-in">
            <i class="fas fa-check-circle mr-3 text-xl"></i>
            <span class="font-medium">{{ session('success') }}</span>
        </div>
    @endif

    @if(session('error'))
        <div class="bg-red-50 dark:bg-red-900/20 border border-red-200 dark:border-red-800 text-red-700 dark:text-red-400 px-6 py-4 rounded-2xl flex items-center shadow-sm animate-fade-in">
            <i class="fas fa-exclamation-circle mr-3 text-xl"></i>
            <span class="font-medium">{{ session('error') }}</span>
        </div>
    @endif
</div>

<section class="py-20 bg-white dark:bg-slate-950 transition-colors duration-300">
    <div class="max-w-7xl mx-auto px-6 lg:px-12">
        <a href="{{ route('projects.index') }}" class="group inline-flex items-center text-sm font-bold text-slate-500 dark:text-slate-400 hover:text-blue-600 dark:hover:text-blue-400 transition-colors mb-10">
            <i class="fas fa-arrow-left mr-2 transition-transform group-hover:-translate-x-1"></i>
            Back to Projects
        </a>
        
        <div class="flex flex-wrap items-center gap-3 mb-6">
            <span class="text-xs uppercase tracking-[0.2em] text-blue-600 dark:text-blue-400 font-black">
                {{ $project->category }}
            </span>
            @if(isset($matchPercentage) && $matchPercentage > 0)
            <span class="bg-blue-600 text-white text-[10px] font-black px-3 py-1 rounded-lg shadow-lg shadow-blue-200 dark:shadow-none uppercase tracking-tighter">
                <i class="fas fa-bolt mr-1"></i> {{ number_format($matchPercentage, 0) }}% MATCH
            </span>
            @endif
            <span class="text-[10px] font-black px-3 py-1 rounded-lg border {{ $project->status == 'open' ? 'border-green-200 text-green-600 bg-green-50 dark:bg-green-900/20 dark:border-green-800' : 'border-slate-200 text-slate-500 bg-slate-50 dark:bg-slate-800 dark:border-slate-700' }} uppercase tracking-widest">
                {{ $project->status }}
            </span>
        </div>

        <h1 class="text-5xl md:text-7xl font-black mb-8 tracking-tighter text-slate-900 dark:text-white leading-[0.95]">
            {{ $project->title }}
        </h1>
        
        <div class="flex flex-wrap items-center gap-y-4 gap-x-8 text-slate-500 dark:text-slate-400">
            <div class="flex items-center group">
                <div class="w-12 h-12 rounded-full overflow-hidden mr-4 border-2 border-slate-100 dark:border-slate-800 shadow-sm transition-transform group-hover:scale-105">
                    @if($project->owner->avatar)
                        <img src="{{ asset('storage/' . $project->owner->avatar) }}" class="w-full h-full object-cover" alt="{{ $project->owner->name }}">
                    @else
                        <div class="w-full h-full bg-slate-900 dark:bg-blue-600 flex items-center justify-center text-sm font-black text-white">
                            {{ substr($project->owner->name, 0, 1) }}
                        </div>
                    @endif
                </div>
                <div>
                    <p class="text-[10px] font-black uppercase tracking-widest text-slate-400 mb-0.5">Project Owner</p>
                    <a href="{{ route('user.profile', ['userId' => $project->owner_id]) }}" class="font-bold text-slate-900 dark:text-white hover:text-blue-600 dark:hover:text-blue-400 transition-colors">
                        {{ $project->owner->name }}
                    </a>
                </div>
            </div>
            <div class="h-8 w-px bg-slate-200 dark:bg-slate-800 hidden md:block"></div>
            <div class="flex items-center">
                <i class="far fa-calendar-alt mr-3 text-blue-600 text-lg"></i>
                <span class="text-sm font-medium">Deadline: <strong class="text-slate-900 dark:text-white ml-1">{{ $project->deadline->format('M d, Y') }}</strong></span>
            </div>
            <div class="flex items-center">
                <i class="fas fa-users mr-3 text-blue-600 text-lg"></i>
                <span class="text-sm font-medium"><strong class="text-slate-900 dark:text-white mr-1">{{ $project->acceptedMembers()->count() }}</strong> / {{ $project->max_members }} Members Joined</span>
            </div>
        </div>
    </div>
</section>

<section class="bg-slate-50 dark:bg-slate-900 py-16 min-h-screen transition-colors duration-300">
    <div class="max-w-7xl mx-auto px-6 lg:px-12">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-16">
            
            {{-- KOLOM KIRI --}}
            <div class="lg:col-span-8 space-y-16">
                <div>
                    <h2 class="text-2xl font-black mb-8 text-slate-900 dark:text-white flex items-center">
                        <span class="w-8 h-1.5 bg-blue-600 rounded-full mr-4"></span> Project Description
                    </h2>
                    <div class="prose prose-slate dark:prose-invert max-w-none text-slate-600 dark:text-slate-400 leading-relaxed text-lg font-medium">
                        {!! nl2br(e($project->description)) !!}
                    </div>
                </div>

                <div>
                    <h2 class="text-2xl font-black mb-8 text-slate-900 dark:text-white flex items-center">
                        <span class="w-8 h-1.5 bg-blue-600 rounded-full mr-4"></span> Required Expertise
                    </h2>
                    <div class="flex flex-wrap gap-3">
                        @foreach($project->skills as $skill)
                        <span class="px-6 py-4 bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-2xl text-slate-700 dark:text-slate-300 font-bold shadow-sm hover:border-blue-500 dark:hover:border-blue-400 hover:text-blue-600 transition-all cursor-default group">
                            <i class="fas fa-hashtag mr-2 text-slate-300 group-hover:text-blue-500"></i>{{ $skill->name }}
                        </span>
                        @endforeach
                    </div>
                </div>

                <div>
                    <h2 class="text-2xl font-black mb-8 text-slate-900 dark:text-white flex items-center">
                        <span class="w-8 h-1.5 bg-blue-600 rounded-full mr-4"></span> The Core Team
                    </h2>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                        {{-- OWNER CARD --}}
                        <div class="flex items-center p-5 bg-white dark:bg-slate-800 rounded-3xl border border-slate-100 dark:border-slate-700 shadow-sm">
                            <div class="w-14 h-14 rounded-2xl overflow-hidden mr-4 shadow-inner border border-slate-100 dark:border-slate-700">
                                @if($project->owner->avatar)
                                    <img src="{{ asset('storage/' . $project->owner->avatar) }}" class="w-full h-full object-cover">
                                @else
                                    <div class="w-full h-full bg-slate-900 text-white flex items-center justify-center font-black">
                                        {{ strtoupper(substr($project->owner->name, 0, 1)) }}
                                    </div>
                                @endif
                            </div>
                            <div>
                                <a href="{{ route('user.profile', ['userId' => $project->owner_id]) }}" class="font-black text-slate-900 dark:text-white hover:text-blue-600 transition-colors">
                                    {{ $project->owner->name }}
                                </a>
                                <p class="text-[10px] text-blue-600 font-black uppercase tracking-widest mt-1">Project Leader</p>
                            </div>
                        </div>

                        {{-- MEMBERS CARD --}}
                        @foreach($project->acceptedMembers as $member)
                        <div class="flex items-center justify-between p-5 bg-white dark:bg-slate-800 rounded-3xl border border-slate-100 dark:border-slate-700 shadow-sm hover:border-blue-200 dark:hover:border-blue-900 transition-colors group/member">
                            <div class="flex items-center">
                                <div class="w-14 h-14 rounded-2xl overflow-hidden mr-4 shadow-inner border border-slate-100 dark:border-slate-700">
                                    @if($member->avatar)
                                        <img src="{{ asset('storage/' . $member->avatar) }}" class="w-full h-full object-cover">
                                    @else
                                        <div class="w-full h-full bg-slate-100 dark:bg-slate-700 text-slate-900 dark:text-slate-300 flex items-center justify-center font-black">
                                            {{ strtoupper(substr($member->name, 0, 1)) }}
                                        </div>
                                    @endif
                                </div>
                                <div>
                                    <a href="{{ route('user.profile', ['userId' => $member->id]) }}" class="font-black text-slate-900 dark:text-white hover:text-blue-600 transition-colors">
                                        {{ $member->name }}
                                    </a>
                                    <p class="text-[10px] text-slate-500 dark:text-slate-400 font-bold mt-1">{{ $member->prodi ?? 'Member Team' }}</p>
                                </div>
                            </div>

                            {{-- FITUR HAPUS ANGGOTA (HANYA UNTUK OWNER) --}}
                            @if(Auth::id() == $project->owner_id)
                            <div class="opacity-0 group-hover/member:opacity-100 transition-opacity">
                                <form action="{{ route('projects.removeMember', [$project->id, $member->id]) }}" method="POST" onsubmit="return confirm('Hapus {{ $member->name }} dari tim?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="w-10 h-10 flex items-center justify-center rounded-xl bg-red-50 dark:bg-red-900/20 text-red-500 hover:bg-red-500 hover:text-white transition-all shadow-sm">
                                        <i class="fas fa-user-minus text-xs"></i>
                                    </button>
                                </form>
                            </div>
                            @endif
                        </div>
                        @endforeach
                    </div>
                </div>

                {{-- INCOMING REQUESTS (ONLY FOR OWNER) --}}
                @if(Auth::id() == $project->owner_id && $project->pendingMembers()->count() > 0)
                <div class="pt-12 border-t border-slate-200 dark:border-slate-800">
                    <h2 class="text-2xl font-black mb-8 text-slate-900 dark:text-white flex items-center">
                        <i class="fas fa-inbox mr-4 text-blue-600"></i> Join Requests 
                        <span class="ml-4 px-3 py-1 bg-red-500 text-white text-[10px] font-black rounded-lg animate-pulse">{{ $project->pendingMembers()->count() }} NEW</span>
                    </h2>
                    <div class="space-y-4">
                        @foreach($project->pendingMembers as $member)
                        <div class="flex flex-col md:flex-row md:items-center justify-between p-8 bg-blue-50/50 dark:bg-blue-900/10 rounded-[2.5rem] border border-blue-100 dark:border-blue-900/30 gap-6">
                            <div class="flex items-center">
                                <div class="w-14 h-14 rounded-2xl overflow-hidden mr-5 border-2 border-white dark:border-slate-800 shadow-md">
                                    @if($member->avatar)
                                        <img src="{{ asset('storage/' . $member->avatar) }}" class="w-full h-full object-cover">
                                    @else
                                        <div class="w-full h-full bg-blue-600 text-white flex items-center justify-center font-black">
                                            {{ strtoupper(substr($member->name, 0, 1)) }}
                                        </div>
                                    @endif
                                </div>
                                <div>
                                    <a href="{{ route('user.profile', ['userId' => $member->id]) }}" class="font-black text-slate-900 dark:text-white hover:text-blue-600">
                                        {{ $member->name }}
                                    </a>
                                    <p class="text-xs font-bold text-blue-600 dark:text-blue-400">{{ $member->prodi }}</p>
                                </div>
                            </div>
                            <div class="flex gap-3">
                                <form action="{{ route('projects.accept', [$project->id, $member->id]) }}" method="POST">
                                    @csrf
                                    <button class="px-6 py-3 bg-slate-900 dark:bg-blue-600 text-white text-xs font-black rounded-2xl hover:bg-blue-600 dark:hover:bg-blue-700 transition-all shadow-lg active:scale-95">Approve</button>
                                </form>
                                <form action="{{ route('projects.reject', [$project->id, $member->id]) }}" method="POST">
                                    @csrf
                                    <button class="px-6 py-3 border-2 border-slate-200 dark:border-slate-700 text-slate-600 dark:text-slate-400 text-xs font-black rounded-2xl hover:bg-white dark:hover:bg-slate-800 transition-all active:scale-95">Decline</button>
                                </form>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
                @endif
            </div>

            {{-- KOLOM KANAN --}}
            <div class="lg:col-span-4">
                <div class="sticky top-10 space-y-8">
                    {{-- Action Card --}}
                    <div class="bg-white dark:bg-slate-900 rounded-[2.5rem] border border-slate-100 dark:border-slate-800 p-8 shadow-2xl shadow-slate-200/50 dark:shadow-none">
                        
                        @if(Auth::id() == $project->owner_id)
                            <div class="text-center mb-8">
                                <p class="text-[10px] font-black text-blue-600 dark:text-blue-400 uppercase tracking-[0.3em] mb-2">Workspace</p>
                                <h3 class="text-xl font-black text-slate-900 dark:text-white">Admin Dashboard</h3>
                            </div>
                            
                            <a href="{{ route('chat.index', $project->id) }}" class="flex items-center justify-center w-full bg-blue-600 text-white py-5 rounded-2xl font-black hover:bg-blue-700 transition shadow-xl shadow-blue-200 dark:shadow-none mb-6 group transform active:scale-95">
                                <i class="fas fa-comments mr-3 text-xl group-hover:rotate-12 transition-transform"></i> Ruang Chat Tim
                            </a>

                            <form action="{{ route('projects.status', $project->id) }}" method="POST" class="space-y-4 border-t border-slate-50 dark:border-slate-800 pt-8">
                                @csrf
                                <div>
                                    <label class="block text-[10px] font-black text-slate-400 dark:text-slate-500 mb-3 uppercase tracking-widest text-center">Manage Project Visibility</label>
                                    <select name="status" class="w-full bg-slate-50 dark:bg-slate-800 border-none rounded-2xl px-5 py-4 text-slate-900 dark:text-white font-bold focus:ring-2 focus:ring-blue-600 appearance-none text-center">
                                        <option value="open" {{ $project->status == 'open' ? 'selected' : '' }}>🟢 OPEN (Public)</option>
                                        <option value="closed" {{ $project->status == 'closed' ? 'selected' : '' }}>🔴 CLOSED (Private)</option>
                                        <option value="completed" {{ $project->status == 'completed' ? 'selected' : '' }}>🏆 COMPLETED</option>
                                    </select>
                                </div>
                                <button type="submit" class="w-full bg-slate-900 dark:bg-slate-800 text-white py-5 rounded-2xl font-black hover:bg-slate-800 dark:hover:bg-slate-700 transition-all shadow-lg active:scale-95">
                                    Update Visibility
                                </button>
                            </form>

                        @elseif($alreadyJoined)
                            <div class="text-center py-6">
                                @if($joinStatus == 'pending')
                                    <div class="w-20 h-20 bg-slate-50 dark:bg-slate-800 text-slate-400 rounded-3xl flex items-center justify-center mx-auto mb-6 border border-slate-100 dark:border-slate-700 rotate-3">
                                        <i class="fas fa-hourglass-half text-3xl animate-pulse"></i>
                                    </div>
                                    <h3 class="text-2xl font-black text-slate-900 dark:text-white mb-2 tracking-tight">Request Pending</h3>
                                    <p class="text-slate-500 dark:text-slate-400 text-sm font-medium mb-8 leading-relaxed px-4">Aplikasi Anda sedang ditinjau oleh Owner Proyek.</p>
                                    <form action="{{ route('projects.leave', $project->id) }}" method="POST" onsubmit="return confirm('Batalkan lamaran ini?')">
                                        @csrf
                                        <button type="submit" class="text-xs text-red-500 font-black uppercase hover:underline underline-offset-8 transition-all">Cancel Application</button>
                                    </form>

                                @elseif($joinStatus == 'accepted')
                                    <div class="w-20 h-20 bg-blue-50 dark:bg-blue-900/30 text-blue-500 rounded-3xl flex items-center justify-center mx-auto mb-6 border border-blue-100 dark:border-blue-800 -rotate-3">
                                        <i class="fas fa-check-double text-3xl"></i>
                                    </div>
                                    <h3 class="text-2xl font-black text-slate-900 dark:text-white mb-2 tracking-tight">You're a Member!</h3>
                                    <p class="text-slate-500 dark:text-slate-400 text-sm font-medium mb-8 leading-relaxed">Selamat! Kamu sudah menjadi bagian resmi dari tim ini.</p>
                                    
                                    <a href="{{ route('chat.index', $project->id) }}" class="flex items-center justify-center w-full bg-blue-600 text-white py-5 rounded-2xl font-black hover:bg-blue-700 transition shadow-xl shadow-blue-100 dark:shadow-none mb-6 active:scale-95">
                                        <i class="fas fa-comments mr-3 text-xl"></i> Buka Chat Tim
                                    </a>
                                    
                                    <form action="{{ route('projects.leave', $project->id) }}" method="POST" onsubmit="return confirm('Keluar dari tim ini?')">
                                        @csrf
                                        <button type="submit" class="text-xs text-slate-400 font-black uppercase hover:text-red-500 transition-all">Leave Team</button>
                                    </form>
                                @endif
                            </div>
                        @else
                            {{-- Join Form --}}
                            @if($project->status == 'open' && !$project->isFull())
                                <div class="space-y-6">
                                    <div class="text-center">
                                        <h4 class="font-black text-slate-900 dark:text-white text-xl tracking-tight mb-2">Join Adventure</h4>
                                        <p class="text-xs text-slate-500 font-medium">Lengkapi form di bawah untuk melamar.</p>
                                    </div>
                                    
                                    <form action="{{ route('projects.join', $project->id) }}" method="POST" class="space-y-5">
                                        @csrf
                                        <div>
                                            <label class="block text-[10px] font-black text-slate-400 dark:text-slate-500 mb-2 uppercase tracking-widest">Proposed Role</label>
                                            <input type="text" name="role" required placeholder="ex: UI/UX Designer" class="w-full bg-slate-50 dark:bg-slate-800 border-2 border-transparent focus:border-blue-600 focus:bg-white dark:focus:bg-slate-900 rounded-2xl px-5 py-4 text-sm font-bold transition-all text-slate-900 dark:text-white">
                                        </div>
                                        <div>
                                            <label class="block text-[10px] font-black text-slate-400 dark:text-slate-500 mb-2 uppercase tracking-widest">Your Contribution</label>
                                            <textarea name="contribution" required placeholder="Apa yang akan kamu kerjakan?" class="w-full bg-slate-50 dark:bg-slate-800 border-2 border-transparent focus:border-blue-600 focus:bg-white dark:focus:bg-slate-900 rounded-2xl px-5 py-4 text-sm font-bold transition-all min-h-[120px] text-slate-900 dark:text-white"></textarea>
                                        </div>
                                        <div>
                                            <label class="block text-[10px] font-black text-slate-400 dark:text-slate-500 mb-2 uppercase tracking-widest">Weekly Commitment (Hours)</label>
                                            <input type="number" name="commitment_hours" required min="1" max="168" class="w-full bg-slate-50 dark:bg-slate-800 border-2 border-transparent focus:border-blue-600 focus:bg-white dark:focus:bg-slate-900 rounded-2xl px-5 py-4 text-sm font-bold transition-all text-slate-900 dark:text-white">
                                        </div>
                                        <button type="submit" class="w-full bg-blue-600 text-white py-5 rounded-2xl font-black hover:bg-blue-700 transition shadow-xl shadow-blue-100 dark:shadow-none mt-4 active:scale-95">
                                            Send Application
                                        </button>
                                    </form>
                                </div>
                            @else
                                <div class="text-center py-10">
                                    <div class="w-20 h-20 bg-slate-100 dark:bg-slate-800 text-slate-400 rounded-full flex items-center justify-center mx-auto mb-6">
                                        <i class="fas fa-lock text-3xl"></i>
                                    </div>
                                    <h3 class="text-xl font-black text-slate-900 dark:text-white mb-2">{{ $project->isFull() ? 'Team is Full' : 'Project Closed' }}</h3>
                                    <p class="text-sm text-slate-500 dark:text-slate-400 font-medium leading-relaxed">Mohon maaf, pendaftaran untuk proyek ini sudah tidak tersedia lagi.</p>
                                </div>
                            @endif
                        @endif
                    </div>

                    {{-- Stats & Progress Card --}}
                <div class="bg-slate-900 dark:bg-black rounded-[2.5rem] p-10 text-white shadow-2xl shadow-slate-900/50 relative overflow-hidden group">
                    <div class="absolute -right-10 -bottom-10 w-40 h-40 bg-blue-600/10 rounded-full blur-3xl group-hover:bg-blue-600/20 transition-all duration-700"></div>
                    
                    <h3 class="text-lg font-black mb-8 flex items-center">
                        <i class="fas fa-bolt mr-3 text-blue-500"></i> Project Pulse
                    </h3>
                    
                    <div class="space-y-8 relative z-10">
                        {{-- Team Occupancy --}}
                        <div>
                            <div class="flex justify-between text-[10px] font-black uppercase tracking-widest text-slate-400 mb-3">
                                <span>Team Occupancy</span>
                                <span class="text-blue-400">{{ $project->acceptedMembers()->count() }}/{{ $project->max_members }}</span>
                            </div>
                            <div class="w-full bg-white/5 rounded-full h-2 overflow-hidden">
                                @php
                                    $occupancy = ($project->max_members > 0) ? ($project->acceptedMembers()->count() / $project->max_members) * 100 : 0;
                                @endphp
                                <div class="bg-blue-500 h-full rounded-full transition-all duration-1000 ease-out" 
                                    style="width: {{ $occupancy }}%"></div>
                            </div>
                        </div>
                        
                        {{-- Launch & Code --}}
                        <div class="grid grid-cols-2 gap-6 pt-6 border-t border-white/5">
                            <div>
                                <p class="text-[10px] font-black uppercase tracking-widest text-slate-500 mb-1">Launched</p>
                                <p class="text-sm font-bold">{{ $project->created_at->format('d M Y') }}</p>
                            </div>
                            <div>
                                <p class="text-[10px] font-black uppercase tracking-widest text-slate-500 mb-1">Project Code</p>
                                <p class="text-sm font-bold text-blue-400">#SM-{{ 1000 + $project->id }}</p>
                            </div>
                        </div>

                        {{-- Countdown Section (Perbaikan Utama) --}}
                        @php
                            $now = \Carbon\Carbon::now();
                            $deadline = $project->deadline;
                            $daysRemaining = $now->diffInDays($deadline, false);
                        @endphp

                        <div class="bg-white/5 p-6 rounded-3xl border border-white/10 text-center mt-4">
                            <p class="text-[10px] font-black text-slate-500 uppercase tracking-widest mb-2">Project Countdown</p>
                            
                            @if($daysRemaining > 0)
                                <div class="flex items-baseline justify-center gap-1">
                                    <span class="text-3xl font-black text-white">{{ (int)$daysRemaining }}</span>
                                    <span class="text-sm font-bold text-slate-400 uppercase">Hari Lagi</span>
                                </div>
                                <div class="mt-2 inline-flex items-center px-3 py-1 bg-blue-500/10 rounded-full">
                                    <i class="far fa-calendar-check text-[10px] text-blue-400 mr-2"></i>
                                    <span class="text-[10px] font-bold text-blue-400 uppercase tracking-tighter">Hingga {{ $deadline->translatedFormat('d F Y') }}</span>
                                </div>
                            @elseif($daysRemaining == 0 && !$now->isAfter($deadline))
                                <p class="text-xl font-black text-yellow-400 uppercase">Hari Terakhir!</p>
                                <p class="text-[10px] font-medium text-slate-500 mt-1">Berakhir pukul 23:59 malam ini</p>
                            @else
                                <p class="text-xl font-black text-red-500 uppercase">Deadline Selesai</p>
                                <p class="text-[10px] font-medium text-slate-500 mt-1">Pada {{ $deadline->format('d M Y') }}</p>
                            @endif
                        </div>
                    </div>
                </div>
                </div>
            </div>

        </div>
    </div>
</section>

<style>
    @keyframes fade-in {
        from { opacity: 0; transform: translateY(-10px); }
        to { opacity: 1; transform: translateY(0); }
    }
    .animate-fade-in {
        animation: fade-in 0.5s ease-out forwards;
    }
</style>
@endsection