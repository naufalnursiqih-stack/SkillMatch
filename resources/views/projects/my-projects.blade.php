@extends('layout')

@section('title', 'Project Saya - SkillMatch')

@section('content')
<div class="bg-[#F9FAFB] dark:bg-slate-950 min-h-screen py-12 transition-colors duration-300">
    <div class="max-w-7xl mx-auto px-6 lg:px-12">
        
        <div class="flex flex-col md:flex-row md:items-center justify-between mb-12 gap-6">
            <div>
                <h1 class="text-4xl font-black text-slate-900 dark:text-white tracking-tight flex items-center">
                    <i class="fas fa-folder-open mr-4 text-blue-600"></i> Project Saya
                </h1>
                <p class="text-slate-500 dark:text-slate-400 mt-2 font-medium">Kelola proyek yang Anda rintis dan pantau perkembangan tim yang Anda ikuti.</p>
            </div>
            <a href="{{ route('projects.create') }}" class="inline-flex items-center justify-center bg-blue-600 hover:bg-blue-700 text-white px-6 py-3.5 rounded-2xl font-bold transition-all shadow-lg shadow-blue-100 dark:shadow-none group active:scale-95">
                <i class="fas fa-plus mr-2 group-hover:rotate-90 transition-transform"></i> Buat Project Baru
            </a>
        </div>

        <div class="mb-20">
            <div class="flex items-center mb-8">
                <div class="bg-blue-600 w-2 h-8 rounded-full mr-4 shadow-[0_0_10px_rgba(37,99,235,0.5)]"></div>
                <h2 class="text-2xl font-black text-slate-900 dark:text-white tracking-tight">Project yang Saya Buat</h2>
            </div>

            @if($ownedProjects->isEmpty())
            <div class="bg-white dark:bg-slate-900 rounded-[2.5rem] border border-dashed border-slate-200 dark:border-slate-800 p-16 text-center shadow-sm">
                <div class="w-20 h-20 bg-slate-50 dark:bg-slate-800 rounded-3xl flex items-center justify-center mx-auto mb-6 text-slate-300 dark:text-slate-600 text-3xl">
                    <i class="fas fa-rocket"></i>
                </div>
                <p class="text-slate-500 dark:text-slate-400 font-bold text-lg mb-6">Belum ada proyek yang Anda rintis.</p>
                <a href="{{ route('projects.create') }}" class="text-blue-600 dark:text-blue-400 font-black hover:underline underline-offset-8 transition-all inline-flex items-center">
                    Mulai proyek pertama Anda sekarang <i class="fas fa-arrow-right ml-2 text-xs"></i>
                </a>
            </div>
            @else
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                @foreach($ownedProjects as $project)
                <div class="group bg-white dark:bg-slate-900 rounded-[2rem] border border-slate-100 dark:border-slate-800 p-8 shadow-sm hover:shadow-2xl hover:shadow-blue-100/50 dark:hover:shadow-none hover:border-blue-500/30 transition-all duration-500 relative">
                    
                    <div class="flex items-center justify-between mb-6">
                        <span class="text-[10px] bg-blue-50 dark:bg-blue-900/30 text-blue-600 dark:text-blue-400 px-3 py-1.5 rounded-lg font-black uppercase tracking-widest">{{ $project->category }}</span>
                        <span class="text-[10px] font-black uppercase tracking-widest px-3 py-1.5 rounded-lg
                            {{ $project->status == 'open' ? 'bg-green-50 dark:bg-green-900/20 text-green-600 dark:text-green-400' : 'bg-slate-100 dark:bg-slate-800 text-slate-500 dark:text-slate-400' }}">
                            {{ $project->status }}
                        </span>
                    </div>

                    <h3 class="text-xl font-black text-slate-900 dark:text-white group-hover:text-blue-600 transition-colors mb-3 tracking-tight">{{ $project->title }}</h3>
                    
                    <p class="text-slate-500 dark:text-slate-400 text-sm mb-6 line-clamp-2 leading-relaxed">
                        {{ $project->description }}
                    </p>

                    <div class="flex items-center text-xs text-slate-400 dark:text-slate-500 font-bold mb-6 italic">
                        <i class="far fa-calendar-alt mr-2 text-blue-600"></i>
                        Deadline: {{ $project->deadline->format('d M Y') }}
                    </div>

                    <div class="mb-8">
                        <div class="flex items-center justify-between text-[10px] font-black uppercase tracking-tighter mb-2 text-slate-400 dark:text-slate-500">
                            <span>Progress Tim</span>
                            <span class="text-slate-900 dark:text-white">{{ $project->members->where('pivot.status', 'accepted')->count() }} / {{ $project->max_members }}</span>
                        </div>
                        <div class="w-full bg-slate-100 dark:bg-slate-800 rounded-full h-1.5 overflow-hidden">
                            @php
                                $acceptedCount = $project->members->where('pivot.status', 'accepted')->count();
                                $percentage = ($acceptedCount / $project->max_members) * 100;
                            @endphp
                            <div class="bg-blue-600 h-1.5 rounded-full transition-all duration-1000 shadow-[0_0_8px_rgba(37,99,235,0.4)]" style="width: {{ $percentage }}%"></div>
                        </div>
                    </div>

                    <div class="flex items-center gap-4">
                        <a href="{{ route('projects.detail', $project->id) }}" 
                           class="flex-1 text-center bg-slate-900 dark:bg-blue-600 text-white py-3.5 rounded-2xl text-xs font-black hover:bg-blue-600 dark:hover:bg-blue-700 transition-all shadow-lg shadow-slate-100 dark:shadow-none transform active:scale-95">
                            Kelola Project
                        </a>
                        
                        @php $pendingCount = $project->members->where('pivot.status', 'pending')->count(); @endphp
                        @if($pendingCount > 0)
                        <div class="relative group/tooltip">
                            <span class="absolute -top-2 -right-2 bg-red-500 text-white text-[10px] w-5 h-5 flex items-center justify-center rounded-full font-black animate-bounce z-10 border-2 border-white dark:border-slate-900">
                                {{ $pendingCount }}
                            </span>
                            <div class="w-12 h-12 bg-blue-50 dark:bg-blue-900/30 flex items-center justify-center rounded-2xl text-blue-600 dark:text-blue-400 border border-blue-100 dark:border-blue-800">
                                <i class="fas fa-bell text-lg"></i>
                            </div>
                        </div>
                        @endif
                    </div>
                </div>
                @endforeach
            </div>
            @endif
        </div>

        <div>
            <div class="flex items-center mb-8">
                <div class="bg-slate-300 dark:bg-slate-700 w-2 h-8 rounded-full mr-4"></div>
                <h2 class="text-2xl font-black text-slate-900 dark:text-white tracking-tight opacity-60">Project yang Saya Ikuti</h2>
            </div>

            @if($joinedProjects->isEmpty())
            <div class="bg-white dark:bg-slate-900 rounded-[2.5rem] border border-slate-100 dark:border-slate-800 p-16 text-center shadow-sm">
                <div class="w-20 h-20 bg-slate-50 dark:bg-slate-800 rounded-3xl flex items-center justify-center mx-auto mb-6 text-slate-200 dark:text-slate-700 text-3xl">
                    <i class="fas fa-user-friends"></i>
                </div>
                <p class="text-slate-400 dark:text-slate-500 font-bold mb-6">Anda belum tergabung dalam tim manapun.</p>
                <a href="{{ route('projects.index') }}" class="inline-flex items-center justify-center bg-blue-50 dark:bg-blue-900/20 text-blue-600 dark:text-blue-400 px-8 py-3.5 rounded-2xl font-black hover:bg-blue-600 hover:text-white transition-all transform active:scale-95">
                    Cari Project Menarik
                </a>
            </div>
            @else
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                @foreach($joinedProjects as $project)
                <div class="bg-white dark:bg-slate-900 rounded-[2rem] border border-slate-100 dark:border-slate-800 p-8 shadow-sm hover:shadow-xl dark:hover:shadow-none transition-all duration-500 group">
                    <div class="flex items-center justify-between mb-6">
                        <span class="text-[10px] bg-slate-50 dark:bg-slate-800 text-slate-400 dark:text-slate-500 px-3 py-1.5 rounded-lg font-black uppercase tracking-widest border border-slate-100 dark:border-slate-700">{{ $project->category }}</span>
                        <div class="flex items-center text-[10px] font-black text-blue-600 dark:text-blue-400 uppercase tracking-widest">
                            <i class="fas fa-check-circle mr-2"></i> Aktif
                        </div>
                    </div>

                    <h3 class="text-xl font-black text-slate-900 dark:text-white mb-2 tracking-tight">{{ $project->title }}</h3>
                    <p class="text-slate-400 text-sm mb-6 font-medium">Project Owner: <span class="text-blue-600 dark:text-blue-400 font-bold">{{ $project->owner->name }}</span></p>

                    <div class="flex flex-wrap gap-2 mb-8">
                        @foreach($project->skills->take(3) as $skill)
                        <span class="text-[9px] bg-white dark:bg-slate-800 border border-slate-100 dark:border-slate-700 text-slate-400 dark:text-slate-500 px-2 py-1 rounded-md font-bold uppercase transition-all group-hover:border-blue-200">{{ $skill->name }}</span>
                        @endforeach
                    </div>

                    <a href="{{ route('projects.detail', $project->id) }}" 
                       class="block w-full text-center bg-white dark:bg-transparent border-2 border-slate-100 dark:border-slate-800 text-slate-900 dark:text-slate-300 py-3.5 rounded-2xl text-xs font-black hover:bg-slate-900 dark:hover:bg-slate-800 hover:text-white dark:hover:text-white hover:border-slate-900 dark:hover:border-slate-700 transition-all transform active:scale-95">
                        Lihat Progress Detail
                    </a>
                </div>
                @endforeach
            </div>
            @endif
        </div>

    </div>
</div>
@endsection