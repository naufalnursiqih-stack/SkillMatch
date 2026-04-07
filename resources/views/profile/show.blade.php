@extends('layout')

@section('title', $user->name . ' - Profil')

@section('content')
<style>
    @keyframes fadeInUp {
        from { opacity: 0; transform: translateY(20px); }
        to { opacity: 1; transform: translateY(0); }
    }
    .animate-profile { animation: fadeInUp 0.6s ease-out forwards; }
    
    .profile-ring {
        border-radius: 9999px;
    }
    
    .stat-card:hover { 
        transform: translateY(-3px); 
        border-color: #3b82f6;
    }

    /* Support for Smooth Dark Mode Transition */
    .dark .bg-slate-50 { background-color: #0f172a; }
    .dark .bg-white { background-color: #1e293b; border-color: #334155; }
    .dark .text-slate-900 { color: #f8fafc; }
    .dark .text-slate-500 { color: #94a3b8; }
    .dark .border-slate-200 { border-color: #334155; }
    .dark .bg-slate-50.p-6 { background-color: #1e293b; }
</style>

<div class="bg-slate-50 min-h-screen py-12 transition-colors duration-300 dark:bg-slate-900">
    <div class="container mx-auto px-4 max-w-6xl animate-profile">
        
        {{-- Navigation & Actions --}}
        <div class="flex justify-between items-center mb-8">
            <a href="javascript:history.back()" class="text-slate-500 hover:text-blue-600 dark:text-slate-400 dark:hover:text-blue-400 transition flex items-center gap-2 font-medium">
                <i class="fas fa-arrow-left"></i> Kembali
            </a>
            @if(Auth::id() !== $user->id)
            <a href="{{ route('chat.personal', $user->id) }}" class="inline-flex items-center bg-blue-600 text-white px-6 py-3 rounded-full font-bold hover:bg-blue-700 transition shadow-lg shadow-blue-500/20">
                <i class="fas fa-paper-plane mr-2"></i> Kirim Pesan Pribadi
            </a>
            @endif
        </div>

        {{-- Header Profile Card --}}
        <div class="bg-white dark:bg-slate-800 rounded-3xl shadow-sm border border-slate-200 dark:border-slate-700 p-8 md:p-12 mb-8 relative overflow-hidden">
            {{-- Decorative Background Element --}}
            <div class="absolute top-0 right-0 -mr-16 -mt-16 w-64 h-64 bg-blue-50 dark:bg-blue-900/10 rounded-full blur-3xl opacity-50"></div>
            
            <div class="flex flex-col md:flex-row items-center md:items-start gap-8 relative z-10">
                
                {{-- Avatar --}}
                <div class="relative">
                    <div class="w-32 h-32 md:w-40 md:h-40 rounded-full overflow-hidden border-4 border-white dark:border-slate-700 shadow-md ring-1 ring-slate-200 dark:ring-slate-600">
                        @if($user->avatar)
                            <img src="{{ asset('storage/' . $user->avatar) }}" class="w-full h-full object-cover" alt="{{ $user->name }}">
                        @else
                            <div class="w-full h-full bg-slate-100 dark:bg-slate-700 flex items-center justify-center text-blue-600 dark:text-blue-400 text-5xl font-bold">
                                {{ strtoupper(substr($user->name, 0, 1)) }}
                            </div>
                        @endif
                    </div>
                    <div class="absolute bottom-2 right-4 bg-green-500 w-5 h-5 rounded-full border-4 border-white dark:border-slate-800 shadow-sm" title="Online"></div>
                </div>

                {{-- User Info --}}
                <div class="flex-1 text-center md:text-left">
                    <h1 class="text-4xl font-extrabold text-slate-900 dark:text-white mb-2 tracking-tight">{{ $user->name }}</h1>
                    <div class="flex flex-wrap justify-center md:justify-start items-center gap-3 mb-4 text-slate-500 dark:text-slate-400 font-medium">
                        <span class="text-blue-600 dark:text-blue-400 font-semibold">{{ $user->prodi }}</span>
                        <span class="text-slate-300 dark:text-slate-600">•</span>
                        <span class="text-sm font-mono tracking-wider">NIM: {{ $user->nim }}</span>
                    </div>
                    
                    @if($user->bio)
                    <p class="text-slate-500 dark:text-slate-400 leading-relaxed max-w-2xl italic">"{{ $user->bio }}"</p>
                    @endif
                    
                    {{-- Social Links --}}
                    <div class="flex flex-wrap justify-center md:justify-start gap-3 mt-6">
                        @if($user->github_username)
                        <a href="https://github.com/{{ $user->github_username }}" target="_blank" class="w-10 h-10 flex items-center justify-center bg-slate-50 dark:bg-slate-700 border border-slate-200 dark:border-slate-600 rounded-full text-slate-400 hover:text-blue-600 hover:border-blue-600 transition-all">
                            <i class="fab fa-github text-xl"></i>
                        </a>
                        @endif
                        
                        @if($user->linkedin_url)
                        <a href="{{ $user->linkedin_url }}" target="_blank" class="w-10 h-10 flex items-center justify-center bg-slate-50 dark:bg-slate-700 border border-slate-200 dark:border-slate-600 rounded-full text-slate-400 hover:text-blue-600 hover:border-blue-600 transition-all">
                            <i class="fab fa-linkedin-in text-xl"></i>
                        </a>
                        @endif

                        @if($user->phone)
                        <div class="h-10 px-4 flex items-center bg-slate-50 dark:bg-slate-700 border border-slate-200 dark:border-slate-600 rounded-full text-slate-500 dark:text-slate-300 font-medium text-sm">
                            <i class="fas fa-phone-alt mr-2 text-blue-600"></i> {{ $user->phone }}
                        </div>
                        @endif
                    </div>
                </div>

                {{-- Rating Summary --}}
                @if($user->ratingsReceived->count() > 0)
                <div class="bg-slate-50 dark:bg-slate-900/50 p-6 rounded-2xl border border-slate-100 dark:border-slate-700 text-center min-w-[140px]">
                    <div class="text-3xl font-black text-blue-600 dark:text-blue-400">{{ number_format($user->average_rating, 1) }}</div>
                    <div class="flex text-blue-600 dark:text-blue-400 my-1 justify-center">
                        @for($i = 1; $i <= 5; $i++)
                            <i class="{{ $i <= round($user->average_rating) ? 'fas' : 'far' }} fa-star text-xs"></i>
                        @endfor
                    </div>
                    <div class="text-[10px] uppercase font-bold text-slate-400 tracking-widest mt-1">{{ $user->ratingsReceived->count() }} REVIEWS</div>
                </div>
                @endif
            </div>
        </div>

        {{-- Stats Cards --}}
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-8">
            @php 
                $stats = [
                    ['label' => 'Created', 'value' => $user->ownedProjects->count(), 'icon' => 'fa-layer-group'],
                    ['label' => 'Joined', 'value' => $user->joinedProjects->count(), 'icon' => 'fa-handshake'],
                    ['label' => 'Completed', 'value' => $user->completed_projects_count ?? 0, 'icon' => 'fa-check-circle'],
                    ['label' => 'Badges', 'value' => $user->badges->count(), 'icon' => 'fa-award']
                ]; 
            @endphp

            @foreach($stats as $stat)
            <div class="bg-white dark:bg-slate-800 rounded-2xl border border-slate-200 dark:border-slate-700 p-6 text-center stat-card transition-all">
                <div class="text-blue-600 dark:text-blue-400 mb-2">
                    <i class="fas {{ $stat['icon'] }} text-xl"></i>
                </div>
                <p class="text-2xl font-black text-slate-900 dark:text-white">{{ $stat['value'] }}</p>
                <p class="text-xs font-bold text-slate-400 uppercase tracking-widest">{{ $stat['label'] }}</p>
            </div>
            @endforeach
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <div class="lg:col-span-2 space-y-8">
                
                {{-- Skills --}}
                <div class="bg-white dark:bg-slate-800 rounded-3xl shadow-sm border border-slate-200 dark:border-slate-700 p-8">
                    <h2 class="text-xl font-bold mb-6 flex items-center text-slate-900 dark:text-white">
                        <span class="w-1.5 h-6 bg-blue-600 rounded-full mr-3"></span>
                        Expertise & Skills
                    </h2>
                    
                    <div class="flex flex-wrap gap-2">
                        @forelse($user->skills as $skill)
                        <span class="px-4 py-2 bg-slate-50 dark:bg-slate-700 text-slate-700 dark:text-slate-300 border border-slate-200 dark:border-slate-600 rounded-full text-sm font-medium hover:border-blue-600 hover:text-blue-600 transition-colors">
                            {{ $skill->name }}
                        </span>
                        @empty
                        <p class="text-slate-400 text-sm italic">Belum ada skill yang ditambahkan</p>
                        @endforelse
                    </div>
                </div>

                {{-- Portfolio --}}
                @if($user->portfolios->count() > 0)
                <div class="bg-white dark:bg-slate-800 rounded-3xl shadow-sm border border-slate-200 dark:border-slate-700 p-8">
                    <h2 class="text-xl font-bold mb-6 flex items-center text-slate-900 dark:text-white">
                        <span class="w-1.5 h-6 bg-blue-600 rounded-full mr-3"></span>
                        Featured Portfolios
                    </h2>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        @foreach($user->portfolios as $portfolio)
                        <div class="p-6 bg-white dark:bg-slate-900/40 rounded-2xl border border-slate-200 dark:border-slate-700 hover:border-blue-300 dark:hover:border-blue-900 transition-all group">
                            <h3 class="font-bold text-slate-900 dark:text-white group-hover:text-blue-600 dark:group-hover:text-blue-400 transition-colors">{{ $portfolio->title }}</h3>
                            <p class="text-slate-500 dark:text-slate-400 text-sm mt-2 mb-4 line-clamp-2">{{ $portfolio->description }}</p>
                            
                            <div class="flex gap-4 border-t border-slate-100 dark:border-slate-700 pt-4">
                                @if($portfolio->url)
                                <a href="{{ $portfolio->url }}" target="_blank" class="text-xs font-bold text-blue-600 dark:text-blue-400 flex items-center hover:underline">
                                    <i class="fas fa-link mr-1"></i> VIEW PROJECT
                                </a>
                                @endif
                                @if($portfolio->github_url)
                                <a href="{{ $portfolio->github_url }}" target="_blank" class="text-xs font-bold text-slate-400 hover:text-slate-900 dark:hover:text-slate-200 flex items-center">
                                    <i class="fab fa-github mr-1"></i> SOURCE CODE
                                </a>
                                @endif
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
                @endif
            </div>

            {{-- Sidebar Area --}}
            <div class="space-y-8">
                {{-- Badges --}}
                @if($user->badges->count() > 0)
                <div class="bg-white dark:bg-slate-800 rounded-3xl shadow-sm border border-slate-200 dark:border-slate-700 p-8">
                    <h2 class="text-xl font-bold mb-6 flex items-center text-slate-900 dark:text-white">
                        <i class="fas fa-award text-blue-600 mr-3"></i> Achievements
                    </h2>
                    <div class="space-y-4">
                        @foreach($user->badges as $badge)
                        <div class="flex items-center gap-4 p-4 bg-slate-50 dark:bg-slate-900/50 rounded-2xl border border-slate-100 dark:border-slate-700">
                            <div class="w-10 h-10 bg-blue-600 rounded-full flex items-center justify-center text-white flex-shrink-0 shadow-sm shadow-blue-500/20">
                                <i class="fas {{ $badge->icon }} text-sm"></i>
                            </div>
                            <div>
                                <h4 class="font-bold text-sm text-slate-900 dark:text-white">{{ $badge->name }}</h4>
                                <p class="text-[10px] text-slate-400 uppercase tracking-tight">{{ $badge->description }}</p>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
                @endif

                {{-- Recent Reviews --}}
                <div class="bg-white dark:bg-slate-800 rounded-3xl shadow-sm border border-slate-200 dark:border-slate-700 p-8">
                    <h2 class="text-xl font-bold mb-6 flex items-center text-slate-900 dark:text-white">
                        <i class="fas fa-comment-dots text-blue-600 mr-3"></i> Peers Review
                    </h2>
                    <div class="space-y-6">
                        @forelse($user->ratingsReceived->take(3) as $rating)
                        <div class="relative pl-6 border-l-2 border-blue-100 dark:border-blue-900">
                            <div class="flex text-blue-600 dark:text-blue-400 text-[10px] mb-1">
                                @for($i = 1; $i <= 5; $i++)
                                    <i class="{{ $i <= $rating->rating ? 'fas' : 'far' }} fa-star"></i>
                                @endfor
                            </div>
                            <p class="text-sm text-slate-600 dark:text-slate-400 mb-2 leading-relaxed italic">"{{ $rating->review }}"</p>
                            <p class="text-[10px] font-bold text-slate-400 dark:text-slate-500 uppercase tracking-widest">— {{ $rating->fromUser->name }}</p>
                        </div>
                        @empty
                        <div class="text-center py-6">
                            <i class="fas fa-quote-left text-slate-200 dark:text-slate-700 text-3xl mb-2"></i>
                            <p class="text-slate-400 text-sm italic">Belum ada review dari rekan tim.</p>
                        </div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection