@extends('layout')

@section('title', 'Dashboard - Temukan Project Impianmu')

@section('content')

<section class="bg-gray-50 dark:bg-slate-950 text-gray-900 dark:text-slate-100 py-16 md:py-24 border-b border-gray-200 dark:border-slate-800 transition-colors">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-12 items-center">
            <div>
                <h1 class="text-4xl md:text-5xl font-extrabold mb-6 text-gray-900 dark:text-white leading-tight">
                    Temukan <span class="text-blue-600 dark:text-blue-500">Project Impianmu</span> <br> dengan SkillMatch
                </h1>
                <p class="text-xl text-gray-600 dark:text-slate-400 mb-8">
                    Dapatkan project yang cocok sesuai dengan skill Anda hari ini dan mulai berkolaborasi.
                </p>
                
                <div class="flex flex-col sm:flex-row gap-4">
                    <a href="{{ route('projects.index') }}" class="bg-blue-600 text-white px-8 py-3 rounded-full text-lg font-semibold hover:bg-blue-700 transition duration-300 text-center shadow-lg shadow-blue-500/30 dark:shadow-blue-900/20">
                        Cari Project
                    </a>
                    <a href="{{ route('projects.create') }}" class="bg-white dark:bg-slate-900 text-blue-600 dark:text-blue-400 border border-blue-600 dark:border-blue-500/50 px-8 py-3 rounded-full text-lg font-semibold hover:bg-blue-50 dark:hover:bg-slate-800 transition duration-300 text-center">
                        Buat Project
                    </a>
                </div>
            </div>

            <div class="relative">
                <img src="https://images.unsplash.com/photo-1522071820081-009f0129c71c?q=80&w=600&auto=format&fit=crop" 
                     alt="Team Collaboration" 
                     class="rounded-3xl shadow-2xl w-full h-auto object-cover transform rotate-2 hover:rotate-0 transition duration-500 dark:opacity-80">
                <div class="absolute -bottom-6 -left-6 bg-white dark:bg-slate-900 p-4 rounded-2xl shadow-xl flex items-center gap-4 border border-gray-100 dark:border-slate-800">
                    <div class="bg-blue-100 dark:bg-blue-900/30 text-blue-600 dark:text-blue-400 p-3 rounded-full text-2xl">
                        <i class="fas fa-rocket"></i>
                    </div>
                    <div>
                        <p class="font-bold text-gray-900 dark:text-white">Project Aktif</p>
                        <p class="text-sm text-gray-500 dark:text-slate-400">{{ $totalProjects }} Terbuka untuk Anda</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="py-12 bg-white dark:bg-slate-950 transition-colors">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 -mt-24">
            <div class="bg-white dark:bg-slate-900 rounded-3xl p-8 shadow-xl border border-gray-100 dark:border-slate-800 flex items-center gap-6">
                <div class="bg-purple-100 dark:bg-purple-900/30 text-purple-600 dark:text-purple-400 w-16 h-16 rounded-full flex items-center justify-center text-3xl">
                    <i class="fas fa-briefcase"></i>
                </div>
                <div>
                    <p class="text-4xl font-extrabold text-gray-900 dark:text-white">{{ $totalProjects }}</p>
                    <p class="text-lg text-gray-600 dark:text-slate-400 font-medium">Project Aktif</p>
                </div>
            </div>
            <div class="bg-white dark:bg-slate-900 rounded-3xl p-8 shadow-xl border border-gray-100 dark:border-slate-800 flex items-center gap-6">
                <div class="bg-blue-100 dark:bg-blue-900/30 text-blue-600 dark:text-blue-400 w-16 h-16 rounded-full flex items-center justify-center text-3xl">
                    <i class="fas fa-user-tie"></i>
                </div>
                <div>
                    <p class="text-4xl font-extrabold text-gray-900 dark:text-white">{{ $myProjects }}</p>
                    <p class="text-lg text-gray-600 dark:text-slate-400 font-medium">Project Saya</p>
                </div>
            </div>
            <div class="bg-white dark:bg-slate-900 rounded-3xl p-8 shadow-xl border border-gray-100 dark:border-slate-800 flex items-center gap-6">
                <div class="bg-green-100 dark:bg-green-900/30 text-green-600 dark:text-green-400 w-16 h-16 rounded-full flex items-center justify-center text-3xl">
                    <i class="fas fa-handshake"></i>
                </div>
                <div>
                    <p class="text-4xl font-extrabold text-gray-900 dark:text-white">{{ $joinedProjects }}</p>
                    <p class="text-lg text-gray-600 dark:text-slate-400 font-medium">Bergabung</p>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="py-16 bg-white dark:bg-slate-950 transition-colors">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16">
            <h2 class="text-4xl font-extrabold text-gray-900 dark:text-white mb-4">
                Mengapa <span class="text-blue-600 dark:text-blue-500">SkillMatch</span>?
            </h2>
            <p class="text-lg text-gray-600 dark:text-slate-400 max-w-2xl mx-auto">Platform terbaik untuk menemukan rekan tim yang tepat dan mengerjakan project menarik.</p>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
            @foreach([
                ['icon' => 'fa-user-check', 'title' => 'Profile Matching', 'desc' => 'Dapatkan rekomendasi project yang cocok dengan skill Anda.'],
                ['icon' => 'fa-bell', 'title' => 'Status Real-time', 'desc' => 'Pantau status join project dari awal hingga akhir.'],
                ['icon' => 'fa-filter', 'title' => 'Preferensi Project', 'desc' => 'Cari project sesuai preferensi dalam hitungan detik.'],
                ['icon' => 'fa-users', 'title' => 'Team Collaboration', 'desc' => 'Bergabung dengan tim yang memiliki visi sama.']
            ] as $feature)
            <div class="bg-gray-50 dark:bg-slate-900 rounded-3xl p-8 text-center border border-gray-100 dark:border-slate-800 hover:shadow-lg transition">
                <div class="w-16 h-16 bg-blue-100 dark:bg-blue-900/30 text-blue-600 dark:text-blue-400 rounded-full flex items-center justify-center mx-auto mb-6 text-3xl">
                    <i class="fas {{ $feature['icon'] }}"></i>
                </div>
                <h3 class="text-xl font-bold text-gray-900 dark:text-white mb-3">{{ $feature['title'] }}</h3>
                <p class="text-gray-600 dark:text-slate-400">
                    {{ $feature['desc'] }}
                </p>
            </div>
            @endforeach
        </div>
    </div>
</section>

<section class="py-12 bg-gray-50 dark:bg-slate-950 transition-colors">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        @if(Auth::user()->skills->isEmpty())
        <div class="bg-white dark:bg-slate-900 border border-yellow-200 dark:border-yellow-900/30 p-8 rounded-3xl shadow-sm">
            <div class="flex flex-col sm:flex-row items-center gap-6">
                <div class="bg-yellow-100 dark:bg-yellow-900/30 text-yellow-600 dark:text-yellow-500 w-20 h-20 rounded-full flex items-center justify-center text-4xl flex-shrink-0">
                    <i class="fas fa-lightbulb"></i>
                </div>
                <div class="flex-1 text-center sm:text-left">
                    <h3 class="text-2xl font-bold text-gray-900 dark:text-white mb-2">Lengkapi Skill Anda!</h3>
                    <p class="text-gray-600 dark:text-slate-400 mb-4">
                        Tambahkan skill agar sistem kami bisa mencarikan project yang paling tepat untuk Anda.
                    </p>
                    <a href="{{ route('profile.edit') }}" class="bg-yellow-500 text-white px-6 py-3 rounded-full text-sm font-semibold inline-block hover:bg-yellow-600 transition">
                        <i class="fas fa-plus mr-2"></i>Tambah Skill Sekarang
                    </a>
                </div>
            </div>
        </div>
        @else
        <div class="bg-white dark:bg-slate-900 rounded-3xl p-8 shadow-sm border border-gray-100 dark:border-slate-800">
            <div class="flex items-center justify-between mb-6">
                <h3 class="text-2xl font-bold text-gray-900 dark:text-white">
                    <i class="fas fa-star text-yellow-400 mr-2"></i>Skill Anda
                </h3>
                <a href="{{ route('profile.edit') }}" class="text-blue-600 dark:text-blue-400 hover:text-blue-800 dark:hover:text-blue-300 font-semibold flex items-center gap-2 transition">
                    Edit Skill <i class="fas fa-edit"></i>
                </a>
            </div>
            <div class="flex flex-wrap gap-3">
                @foreach(Auth::user()->skills as $skill)
                <span class="px-5 py-2.5 bg-blue-50 dark:bg-blue-900/20 text-blue-700 dark:text-blue-400 rounded-full text-sm font-semibold border border-blue-100 dark:border-blue-800/30">
                    {{ $skill->name }}
                </span>
                @endforeach
            </div>
        </div>
        @endif
    </div>
</section>

<section class="py-16 bg-gray-50 dark:bg-slate-950 transition-colors">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between mb-10">
            <div>
                <h2 class="text-4xl font-extrabold text-gray-900 dark:text-white mb-2">
                    {{ Auth::user()->skills->isEmpty() ? 'Project Terbaru' : 'Rekomendasi Project' }}
                </h2>
                <p class="text-lg text-gray-600 dark:text-slate-400">Temukan kesempatan berkarya di sini</p>
            </div>
            <a href="{{ route('projects.index') }}" class="bg-white dark:bg-slate-900 border border-gray-200 dark:border-slate-800 text-gray-700 dark:text-slate-300 px-6 py-3 rounded-full font-semibold hover:bg-gray-100 dark:hover:bg-slate-800 transition hidden md:block">
                Lihat Semua <i class="fas fa-arrow-right ml-2"></i>
            </a>
        </div>
        
        @if($recommendedProjects->isEmpty())
        <div class="bg-white dark:bg-slate-900 rounded-3xl p-12 text-center shadow-sm border border-gray-100 dark:border-slate-800">
            <i class="fas fa-inbox text-gray-300 dark:text-slate-700 text-7xl mb-6"></i>
            <p class="text-2xl text-gray-600 dark:text-slate-400 mb-6">Belum ada project tersedia saat ini.</p>
            <a href="{{ route('projects.create') }}" class="bg-blue-600 text-white px-8 py-3 rounded-full font-semibold hover:bg-blue-700 transition">
                <i class="fas fa-plus mr-2"></i>Buat Project Pertama
            </a>
        </div>
        @else
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            @foreach($recommendedProjects as $project)
            <div class="bg-white dark:bg-slate-900 rounded-3xl overflow-hidden shadow-sm border border-gray-100 dark:border-slate-800 hover:shadow-xl transition-all duration-300 flex flex-col">
                <a href="{{ route('projects.detail', $project->id) }}" class="block flex-1">
                    <div class="p-6 pb-0">
                        @if(isset($matchPercentages[$project->id]) && $matchPercentages[$project->id] > 0)
                        <span class="bg-green-100 dark:bg-green-900/30 text-green-700 dark:text-green-400 px-3 py-1 rounded-full text-xs font-semibold">
                            <i class="fas fa-check-circle mr-1"></i>{{ number_format($matchPercentages[$project->id], 0) }}% Match
                        </span>
                        @else
                        <span class="bg-blue-100 dark:bg-blue-900/30 text-blue-700 dark:text-blue-400 px-3 py-1 rounded-full text-xs font-semibold">
                            <i class="fas fa-tag mr-1"></i>{{ $project->category }}
                        </span>
                        @endif
                    </div>
                    
                    <div class="p-6">
                        <h3 class="text-xl font-bold text-gray-900 dark:text-white mb-3 line-clamp-2 hover:text-blue-600 dark:hover:text-blue-400">
                            {{ $project->title }}
                        </h3>
                        
                        <p class="text-gray-600 dark:text-slate-400 text-sm mb-5 line-clamp-2">
                            {{ Str::limit($project->description, 100) }}
                        </p>
                        
                        <div class="flex flex-wrap gap-2 mb-5">
                            @foreach($project->skills->take(3) as $skill)
                            <span class="px-3 py-1 bg-gray-100 dark:bg-slate-800 rounded-full text-xs text-gray-700 dark:text-slate-300 font-medium">
                                {{ $skill->name }}
                            </span>
                            @endforeach
                            @if($project->skills->count() > 3)
                            <span class="px-3 py-1 bg-gray-100 dark:bg-slate-800 rounded-full text-xs text-gray-700 dark:text-slate-300 font-medium">
                                +{{ $project->skills->count() - 3 }}
                            </span>
                            @endif
                        </div>
                    </div>
                </a>

                <div class="px-6 py-4 bg-gray-50 dark:bg-slate-900/50 border-t border-gray-100 dark:border-slate-800 flex items-center justify-between text-sm text-gray-600">
                    <div class="flex items-center gap-2">
                        <img src="https://ui-avatars.com/api/?name={{ urlencode($project->owner->name) }}&background=random" alt="Avatar" class="w-8 h-8 rounded-full border border-white dark:border-slate-700">
                        <span class="font-medium text-gray-900 dark:text-slate-300">{{ $project->owner->name }}</span>
                    </div>
                    <div class="flex items-center gap-1.5 dark:text-slate-400">
                        <i class="fas fa-users text-blue-500"></i>
                        <span>{{ $project->acceptedMembers()->count() }}/{{ $project->max_members }}</span>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
        
        <div class="text-center mt-12">
            <a href="{{ route('projects.index') }}" class="inline-flex items-center gap-2 bg-blue-600 text-white px-8 py-3 rounded-full font-semibold hover:bg-blue-700 transition shadow-lg shadow-blue-500/20">
                Lihat Semua Project <i class="fas fa-arrow-right"></i>
            </a>
        </div>
        @endif
    </div>
</section>

<section class="py-16 bg-white dark:bg-slate-950 transition-colors">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16">
            <h2 class="text-4xl font-extrabold text-gray-900 dark:text-white mb-4">
                4 Langkah Mendapatkan Project
            </h2>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
            @php
                $steps = [
                    ['icon' => 'fa-search', 'title' => 'Temukan', 'desc' => 'Cari project impian berdasarkan skill.'],
                    ['icon' => 'fa-user-edit', 'title' => 'Lengkapi', 'desc' => 'Update profil agar lebih menarik.'],
                    ['icon' => 'fa-handshake', 'title' => 'Join', 'desc' => 'Kirim lamaran ke project.'],
                    ['icon' => 'fa-rocket', 'title' => 'Mulai', 'desc' => 'Berkolaborasi dengan tim baru.'],
                ];
            @endphp

            @foreach($steps as $index => $step)
            <div class="text-center bg-gray-50 dark:bg-slate-900 p-8 rounded-3xl border border-gray-100 dark:border-slate-800 relative group hover:border-blue-500/50 transition-all">
                <div class="absolute -top-6 left-1/2 -translate-x-1/2 w-12 h-12 bg-blue-600 text-white rounded-full flex items-center justify-center font-bold text-lg shadow-lg shadow-blue-500/30">
                    {{ $index + 1 }}
                </div>
                <div class="w-16 h-16 bg-white dark:bg-slate-800 text-blue-600 dark:text-blue-400 rounded-full flex items-center justify-center mx-auto mb-6 text-3xl shadow-inner border border-gray-100 dark:border-slate-700">
                    <i class="fas {{ $step['icon'] }}"></i>
                </div>
                <h3 class="text-xl font-bold text-gray-900 dark:text-white mb-3">{{ $step['title'] }}</h3>
                <p class="text-gray-600 dark:text-slate-400 text-sm">{{ $step['desc'] }}</p>
            </div>
            @endforeach
        </div>
    </div>
</section>

<section class="py-20 bg-blue-600 dark:bg-blue-700 text-white transition-colors">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <h2 class="text-4xl md:text-5xl font-extrabold mb-6 leading-tight">
            Tunggu apa lagi?
        </h2>
        <p class="text-xl text-blue-100 mb-10 max-w-2xl mx-auto">
            Buat project Anda sendiri dan dapatkan tim impian untuk mewujudkan ide Anda hari ini.
        </p>
        <a href="{{ route('projects.create') }}" class="bg-white text-blue-600 px-10 py-4 rounded-full text-lg font-bold inline-block hover:bg-gray-100 transition shadow-xl hover:shadow-blue-700/50">
            <i class="fas fa-plus mr-2"></i>Buat Project Sekarang
        </a>
    </div>
</section>

@endsection

@push('styles')
<style>
    .line-clamp-2 {
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }
    .card-hover:hover {
        transform: translateY(-5px);
        transition: transform 0.3s ease;
    }
</style>
@endpush