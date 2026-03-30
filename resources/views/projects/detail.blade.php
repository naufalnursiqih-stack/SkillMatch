@extends('layout')

@section('title', $project->title . ' - SkillMatch')

@section('content')
<section class="py-20 bg-white">
    <div class="max-w-7xl mx-auto px-6 lg:px-12">
        <a href="{{ route('projects.index') }}" class="group inline-flex items-center text-sm font-medium text-gray-500 hover:text-black transition-colors mb-10">
            <i class="fas fa-arrow-left mr-2 transition-transform group-hover:-translate-x-1"></i>
            Back to Projects
        </a>
        
        <div class="flex flex-wrap items-center gap-3 mb-6">
            <span class="text-sm uppercase tracking-widest text-purple-600 font-bold italic">
                {{ $project->category }}
            </span>
            @if(isset($matchPercentage) && $matchPercentage > 0)
            <span class="bg-green-50 text-green-700 text-xs font-bold px-3 py-1 rounded-full border border-green-100">
                <i class="fas fa-bolt mr-1"></i> {{ number_format($matchPercentage, 0) }}% MATCH
            </span>
            @endif
            <span class="text-xs font-bold px-3 py-1 rounded-full border {{ $project->status == 'open' ? 'border-blue-200 text-blue-600' : 'border-gray-200 text-gray-500' }} uppercase">
                {{ $project->status }}
            </span>
        </div>

        <h1 class="text-5xl md:text-7xl font-bold mb-8 tracking-tighter text-gray-900 leading-tight">
            {{ $project->title }}
        </h1>
        
        <div class="flex flex-wrap items-center gap-y-4 gap-x-8 text-gray-500">
            <div class="flex items-center">
                <div class="w-8 h-8 bg-gray-100 rounded-full flex items-center justify-center mr-3 text-xs font-bold text-gray-900 border border-gray-200">
                    {{ strtoupper(substr($project->owner->name, 0, 1)) }}
                </div>
                <a href="{{ route('user.profile', ['userId' => $project->owner_id]) }}" class="font-medium text-gray-900 hover:text-purple-600 transition-colors">
                    {{ $project->owner->name }}
                </a>
            </div>
            <div class="flex items-center">
                <i class="far fa-calendar-alt mr-2 text-gray-400"></i>
                <span>Deadline: <strong class="text-gray-900">{{ $project->deadline->format('M d, Y') }}</strong></span>
            </div>
            <div class="flex items-center">
                <i class="fas fa-users mr-2 text-gray-400"></i>
                <span>{{ $project->acceptedMembers()->count() }}/{{ $project->max_members }} Members</span>
            </div>
        </div>
    </div>
</section>

<section class="bg-gray-50 py-16 min-h-screen">
    <div class="max-w-7xl mx-auto px-6 lg:px-12">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-16">
            
            {{-- KOLOM KIRI: Konten Utama --}}
            <div class="lg:col-span-8 space-y-12">
                <div>
                    <h2 class="text-2xl font-bold mb-6 text-gray-900">Project Description</h2>
                    <div class="prose prose-purple max-w-none text-gray-600 leading-relaxed text-lg italic">
                        {{ $project->description }}
                    </div>
                </div>

                <div>
                    <h2 class="text-2xl font-bold mb-6 text-gray-900">Required Expertise</h2>
                    <div class="flex flex-wrap gap-3">
                        @foreach($project->skills as $skill)
                        <span class="px-5 py-3 bg-white border border-gray-200 rounded-2xl text-gray-700 font-medium shadow-sm">
                            #{{ $skill->name }}
                        </span>
                        @endforeach
                    </div>
                </div>

                <div>
                    <h2 class="text-2xl font-bold mb-6 text-gray-900">The Team</h2>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 italic">
                        <div class="flex items-center p-4 bg-white rounded-2xl border border-gray-100 shadow-sm">
                            <div class="w-12 h-12 bg-black text-white rounded-xl flex items-center justify-center font-bold mr-4">
                                {{ strtoupper(substr($project->owner->name, 0, 1)) }}
                            </div>
                            <div>
                                <a href="{{ route('user.profile', ['userId' => $project->owner_id]) }}" class="font-bold text-gray-900 hover:text-purple-600">
                                    {{ $project->owner->name }}
                                </a>
                                <p class="text-xs text-purple-600 font-medium uppercase tracking-wider">Project Owner</p>
                            </div>
                        </div>

                        @foreach($project->acceptedMembers as $member)
                        <div class="flex items-center p-4 bg-white rounded-2xl border border-gray-100 shadow-sm">
                            <div class="w-12 h-12 bg-gray-100 text-gray-900 rounded-xl flex items-center justify-center font-bold mr-4">
                                {{ strtoupper(substr($member->name, 0, 1)) }}
                            </div>
                            <div>
                                <a href="{{ route('user.profile', ['userId' => $member->id]) }}" class="font-bold text-gray-900 hover:text-purple-600">
                                    {{ $member->name }}
                                </a>
                                <p class="text-xs text-gray-500">{{ $member->prodi }}</p>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>

                @if(Auth::id() == $project->owner_id && $project->pendingMembers()->count() > 0)
                <div class="pt-8 border-t border-gray-200">
                    <h2 class="text-2xl font-bold mb-6 flex items-center">
                        Incoming Requests 
                        <span class="ml-3 px-3 py-1 bg-purple-600 text-white text-xs rounded-full">{{ $project->pendingMembers()->count() }}</span>
                    </h2>
                    <div class="space-y-4">
                        @foreach($project->pendingMembers as $member)
                        <div class="flex items-center justify-between p-6 bg-purple-50 rounded-3xl border border-purple-100">
                            <div class="flex items-center italic">
                                <div class="w-10 h-10 bg-purple-200 text-purple-700 rounded-full flex items-center justify-center font-bold mr-4">
                                    {{ strtoupper(substr($member->name, 0, 1)) }}
                                </div>
                                <div>
                                    <a href="{{ route('user.profile', ['userId' => $member->id]) }}" class="font-bold text-gray-900 hover:underline hover:text-purple-700">
                                        {{ $member->name }}
                                    </a>
                                    <p class="text-sm text-purple-600">{{ $member->prodi }}</p>
                                </div>
                            </div>
                            <div class="flex gap-2">
                                <form action="{{ route('projects.accept', [$project->id, $member->id]) }}" method="POST">
                                    @csrf
                                    <button class="px-4 py-2 bg-black text-white text-sm font-bold rounded-xl hover:bg-gray-800 transition">Accept</button>
                                </form>
                                <form action="{{ route('projects.reject', [$project->id, $member->id]) }}" method="POST">
                                    @csrf
                                    <button class="px-4 py-2 border border-gray-300 text-gray-600 text-sm font-bold rounded-xl hover:bg-white transition">Decline</button>
                                </form>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
                @endif
            </div>

            {{-- KOLOM KANAN: Sidebar Aksi & Chat --}}
            <div class="lg:col-span-4">
                <div class="sticky top-10 space-y-6">
                    <div class="bg-white rounded-3xl border border-gray-100 p-8 shadow-xl shadow-gray-200/50">
                        
                        @if(Auth::id() == $project->owner_id)
                            {{-- TAMPILAN UNTUK OWNER --}}
                            <p class="text-center text-sm font-bold text-purple-600 mb-4 uppercase tracking-widest italic">Project Control</p>
                            
                            {{-- TOMBOL CHAT OWNER --}}
                            <a href="{{ route('chat.index', $project->id) }}" class="flex items-center justify-center w-full bg-blue-600 text-white py-4 rounded-2xl font-bold hover:bg-blue-700 transition shadow-lg mb-6">
                                <i class="fas fa-comments mr-2 text-xl"></i> Ruang Chat Tim
                            </a>

                            <form action="{{ route('projects.status', $project->id) }}" method="POST" class="space-y-4 border-t pt-6">
                                @csrf
                                <div>
                                    <label class="block text-xs font-bold text-gray-400 mb-2 uppercase">Update Status</label>
                                    <select name="status" class="w-full bg-gray-50 border-none rounded-xl px-4 py-4 text-gray-900 font-bold focus:ring-2 focus:ring-purple-600">
                                        <option value="open" {{ $project->status == 'open' ? 'selected' : '' }}>Open</option>
                                        <option value="closed" {{ $project->status == 'closed' ? 'selected' : '' }}>Closed</option>
                                        <option value="completed" {{ $project->status == 'completed' ? 'selected' : '' }}>Completed</option>
                                    </select>
                                </div>
                                <button type="submit" class="w-full bg-black text-white py-4 rounded-2xl font-bold hover:bg-gray-800 transition shadow-lg">
                                    Save Changes
                                </button>
                            </form>

                        @elseif($alreadyJoined)
                            {{-- TAMPILAN UNTUK USER YANG SUDAH APPLY --}}
                            <div class="text-center py-6 italic">
                                @if($joinStatus == 'pending')
                                    <div class="w-16 h-16 bg-orange-50 text-orange-500 rounded-full flex items-center justify-center mx-auto mb-4">
                                        <i class="fas fa-hourglass-half text-2xl"></i>
                                    </div>
                                    <h3 class="text-xl font-bold text-gray-900 mb-2">Request Pending</h3>
                                    <p class="text-gray-500 text-sm">Harap tunggu persetujuan dari owner project.</p>
                                @elseif($joinStatus == 'accepted')
                                    <div class="w-16 h-16 bg-green-50 text-green-500 rounded-full flex items-center justify-center mx-auto mb-4">
                                        <i class="fas fa-check-double text-2xl"></i>
                                    </div>
                                    <h3 class="text-xl font-bold text-gray-900 mb-2">You're In!</h3>
                                    <p class="text-gray-500 text-sm mb-6">Kamu adalah anggota aktif project ini.</p>
                                    
                                    {{-- TOMBOL CHAT MEMBER --}}
                                    <a href="{{ route('chat.index', $project->id) }}" class="flex items-center justify-center w-full bg-blue-600 text-white py-4 rounded-2xl font-bold hover:bg-blue-700 transition shadow-lg">
                                        <i class="fas fa-comments mr-2 text-xl"></i> Buka Chat Tim
                                    </a>
                                @endif
                            </div>
                        @else
                            {{-- TAMPILAN UNTUK USER YANG BELUM JOIN --}}
                            @if($project->status == 'open' && !$project->isFull())
                                <div class="bg-purple-50 p-6 rounded-2xl border border-purple-100">
                                    <h4 class="font-bold text-gray-900 mb-4 italic">Join Application</h4>
                                    <form action="{{ route('projects.join', $project->id) }}" method="POST" class="space-y-4">
                                        @csrf
                                        <div>
                                            <label class="block text-[10px] font-bold text-gray-500 mb-1 uppercase">Role</label>
                                            <input type="text" name="role" required placeholder="Contoh: Designer" class="w-full border-none rounded-xl px-4 py-2 text-sm focus:ring-purple-600">
                                        </div>
                                        <div>
                                            <label class="block text-[10px] font-bold text-gray-500 mb-1 uppercase">Kontribusi</label>
                                            <textarea name="contribution" required placeholder="Apa tugasmu?" class="w-full border-none rounded-xl px-4 py-2 text-sm focus:ring-purple-600"></textarea>
                                        </div>
                                        <div>
                                            <label class="block text-[10px] font-bold text-gray-500 mb-1 uppercase">Jam/Minggu</label>
                                            <input type="number" name="commitment_hours" required min="1" class="w-full border-none rounded-xl px-4 py-2 text-sm focus:ring-purple-600">
                                        </div>
                                        <button type="submit" class="w-full bg-black text-white py-4 rounded-2xl font-bold hover:bg-gray-800 transition shadow-xl">
                                            Join This Project
                                        </button>
                                    </form>
                                </div>
                            @else
                                <div class="text-center py-6 opacity-50 italic">
                                    <i class="fas fa-lock text-3xl mb-4"></i>
                                    <h3 class="text-xl font-bold text-gray-900">{{ $project->isFull() ? 'Fully Staffed' : 'Project Closed' }}</h3>
                                </div>
                            @endif
                        @endif
                    </div>

                    {{-- Progress Card --}}
                    <div class="bg-gray-900 rounded-3xl p-8 text-white italic">
                        <h3 class="text-lg font-bold mb-6">Project Progress</h3>
                        <div class="space-y-6">
                            <div>
                                <div class="flex justify-between text-xs font-bold uppercase tracking-widest text-gray-400 mb-2">
                                    <span>Slots Filled</span>
                                    <span>{{ $project->acceptedMembers()->count() }}/{{ $project->max_members }}</span>
                                </div>
                                <div class="w-full bg-white/10 rounded-full h-1.5">
                                    <div class="bg-purple-500 h-1.5 rounded-full transition-all duration-700" 
                                         style="width: {{ ($project->max_members > 0) ? ($project->acceptedMembers()->count() / $project->max_members) * 100 : 0 }}%"></div>
                                </div>
                             </div>
                            <div class="pt-4 border-t border-white/10 space-y-3">
                                <div class="flex justify-between text-sm">
                                    <span class="text-gray-400">Published</span>
                                    <span class="font-bold">{{ $project->created_at->diffForHumans() }}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>
@endsection