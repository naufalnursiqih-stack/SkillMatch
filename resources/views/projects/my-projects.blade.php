@extends('layout')

@section('title', 'Project Saya - SkillMatch')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    
    <!-- Header -->
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-800">
            <i class="fas fa-folder-open mr-2"></i>Project Saya
        </h1>
        <p class="text-gray-600 mt-2">Kelola project yang kamu buat dan project yang kamu ikuti</p>
    </div>

    <!-- Owned Projects -->
    <div class="mb-12">
        <div class="flex items-center justify-between mb-6">
            <h2 class="text-2xl font-bold text-gray-800">
                <i class="fas fa-crown text-yellow-500 mr-2"></i>Project yang Saya Buat
            </h2>
            <a href="{{ route('projects.create') }}" class="bg-purple-600 text-white px-4 py-2 rounded-lg hover:bg-purple-700 transition">
                <i class="fas fa-plus mr-2"></i>Buat Project Baru
            </a>
        </div>

        @if($ownedProjects->isEmpty())
        <div class="bg-white rounded-lg shadow p-12 text-center">
            <i class="fas fa-inbox text-gray-300 text-6xl mb-4"></i>
            <p class="text-gray-500 text-lg mb-4">Kamu belum membuat project apapun</p>
            <a href="{{ route('projects.create') }}" class="inline-block bg-purple-600 text-white px-6 py-2 rounded-lg hover:bg-purple-700">
                Buat Project Pertama
            </a>
        </div>
        @else
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($ownedProjects as $project)
            <div class="bg-white rounded-lg shadow hover:shadow-xl transition-shadow">
                <div class="p-6">
                    <div class="flex items-center justify-between mb-3">
                        <span class="bg-blue-100 text-blue-800 text-xs font-semibold px-2 py-1 rounded">
                            {{ $project->category }}
                        </span>
                        <span class="text-xs px-2 py-1 rounded font-semibold
                            {{ $project->status == 'open' ? 'bg-green-100 text-green-800' : '' }}
                            {{ $project->status == 'closed' ? 'bg-red-100 text-red-800' : '' }}
                            {{ $project->status == 'completed' ? 'bg-gray-100 text-gray-800' : '' }}">
                            {{ ucfirst($project->status) }}
                        </span>
                    </div>

                    <h3 class="text-lg font-bold text-gray-800 mb-2">{{ $project->title }}</h3>
                    
                    <p class="text-gray-600 text-sm mb-4 line-clamp-2">
                        {{ Str::limit($project->description, 100) }}
                    </p>

                    <!-- Deadline -->
                    <div class="flex items-center text-sm text-gray-500 mb-3">
                        <i class="fas fa-calendar mr-2"></i>
                        <span>{{ $project->deadline->format('d M Y') }}</span>
                    </div>

                    <!-- Skills -->
                    <div class="mb-4">
                        <div class="flex flex-wrap gap-1">
                            @foreach($project->skills->take(3) as $skill)
                            <span class="bg-gray-100 text-gray-700 text-xs px-2 py-1 rounded">
                                {{ $skill->name }}
                            </span>
                            @endforeach
                            @if($project->skills->count() > 3)
                            <span class="bg-gray-100 text-gray-700 text-xs px-2 py-1 rounded">
                                +{{ $project->skills->count() - 3 }}
                            </span>
                            @endif
                        </div>
                    </div>

                    <!-- Members -->
                    <div class="mb-4">
                        <div class="flex items-center justify-between text-sm mb-1">
                            <span class="text-gray-500">
                                <i class="fas fa-users mr-1"></i>Anggota
                            </span>
                            <span class="font-semibold text-gray-700">
                                {{ $project->members->where('pivot.status', 'accepted')->count() }}/{{ $project->max_members }}
                            </span>
                        </div>
                        <div class="w-full bg-gray-200 rounded-full h-2">
                            @php
                                $acceptedCount = $project->members->where('pivot.status', 'accepted')->count();
                                $percentage = ($acceptedCount / $project->max_members) * 100;
                            @endphp
                            <div class="bg-purple-600 h-2 rounded-full" style="width: {{ $percentage }}%"></div>
                        </div>
                    </div>

                    <!-- Pending Requests Badge -->
                    @php
                        $pendingCount = $project->members->where('pivot.status', 'pending')->count();
                    @endphp
                    @if($pendingCount > 0)
                    <div class="mb-4">
                        <span class="bg-orange-100 text-orange-800 text-xs font-semibold px-2 py-1 rounded">
                            <i class="fas fa-clock mr-1"></i>{{ $pendingCount }} Request Pending
                        </span>
                    </div>
                    @endif

                    <a href="{{ route('projects.detail', $project->id) }}" 
                       class="block w-full text-center bg-purple-600 text-white py-2 rounded-lg hover:bg-purple-700 transition">
                        Kelola Project
                    </a>
                </div>
            </div>
            @endforeach
        </div>
        @endif
    </div>

    <!-- Joined Projects -->
    <div>
        <h2 class="text-2xl font-bold text-gray-800 mb-6">
            <i class="fas fa-users text-blue-500 mr-2"></i>Project yang Saya Ikuti
        </h2>

        @if($joinedProjects->isEmpty())
        <div class="bg-white rounded-lg shadow p-12 text-center">
            <i class="fas fa-user-friends text-gray-300 text-6xl mb-4"></i>
            <p class="text-gray-500 text-lg mb-4">Kamu belum bergabung dengan project apapun</p>
            <a href="{{ route('projects.index') }}" class="inline-block bg-blue-600 text-white px-6 py-2 rounded-lg hover:bg-blue-700">
                Cari Project
            </a>
        </div>
        @else
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($joinedProjects as $project)
            <div class="bg-white rounded-lg shadow hover:shadow-xl transition-shadow">
                <div class="p-6">
                    <div class="flex items-center justify-between mb-3">
                        <span class="bg-blue-100 text-blue-800 text-xs font-semibold px-2 py-1 rounded">
                            {{ $project->category }}
                        </span>
                        <span class="bg-green-100 text-green-800 text-xs font-semibold px-2 py-1 rounded">
                            <i class="fas fa-check-circle mr-1"></i>Member
                        </span>
                    </div>

                    <h3 class="text-lg font-bold text-gray-800 mb-2">{{ $project->title }}</h3>
                    
                    <p class="text-gray-600 text-sm mb-4 line-clamp-2">
                        {{ Str::limit($project->description, 100) }}
                    </p>

                    <!-- Owner -->
                    <div class="flex items-center text-sm text-gray-500 mb-3">
                        <i class="fas fa-user mr-2"></i>
                        <span>{{ $project->owner->name }}</span>
                    </div>

                    <!-- Deadline -->
                    <div class="flex items-center text-sm text-gray-500 mb-4">
                        <i class="fas fa-calendar mr-2"></i>
                        <span>{{ $project->deadline->format('d M Y') }}</span>
                    </div>

                    <!-- Skills -->
                    <div class="mb-4">
                        <div class="flex flex-wrap gap-1">
                            @foreach($project->skills->take(3) as $skill)
                            <span class="bg-gray-100 text-gray-700 text-xs px-2 py-1 rounded">
                                {{ $skill->name }}
                            </span>
                            @endforeach
                            @if($project->skills->count() > 3)
                            <span class="bg-gray-100 text-gray-700 text-xs px-2 py-1 rounded">
                                +{{ $project->skills->count() - 3 }}
                            </span>
                            @endif
                        </div>
                    </div>

                    <a href="{{ route('projects.detail', $project->id) }}" 
                       class="block w-full text-center bg-blue-600 text-white py-2 rounded-lg hover:bg-blue-700 transition">
                        Lihat Detail
                    </a>
                </div>
            </div>
            @endforeach
        </div>
        @endif
    </div>

</div>
@endsection
