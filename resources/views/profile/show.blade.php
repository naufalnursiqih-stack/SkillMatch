@extends('layout')

@section('title', $user->name . ' - Profil')

@section('content')
<div class="container mx-auto px-4 py-8 max-w-6xl">
    @if(Auth::id() !== $user->id)
    <a href="{{ route('chat.personal', $user->id) }}" class="inline-flex items-center bg-blue-600 text-white px-6 py-3 rounded-full font-bold hover:bg-blue-700 transition shadow-lg">
    <i class="fas fa-paper-plane mr-2"></i> Kirim Pesan Pribadi
    </a>
    @endif
    <!-- Header Profile -->
    <div class="bg-white rounded-lg shadow-lg p-8 mb-6">
        <div class="flex items-start gap-6">
            <!-- Avatar -->
            <div class="w-24 h-24 bg-gradient-to-r from-purple-600 to-blue-600 rounded-full flex items-center justify-center text-white text-4xl font-bold flex-shrink-0">
                {{ strtoupper(substr($user->name, 0, 1)) }}
            </div>

            
            <!-- User Info -->
            <div class="flex-1">
                <h1 class="text-3xl font-bold mb-2">{{ $user->name }}</h1>
                <p class="text-gray-600 text-lg">{{ $user->prodi }}</p>
                <p class="text-sm text-gray-500">NIM: {{ $user->nim }}</p>
                
                @if($user->bio)
                <p class="mt-4 text-gray-700">{{ $user->bio }}</p>
                @endif
                
                <!-- Social Links -->
                <div class="flex gap-4 mt-4">
                    @if($user->github_username)
                    <a href="https://github.com/{{ $user->github_username }}" target="_blank" 
                       class="flex items-center gap-2 text-gray-600 hover:text-gray-900 transition">
                        <i class="fab fa-github text-2xl"></i>
                        <span class="text-sm">GitHub</span>
                    </a>
                    @endif
                    
                    @if($user->linkedin_url)
                    <a href="{{ $user->linkedin_url }}" target="_blank" 
                       class="flex items-center gap-2 text-gray-600 hover:text-blue-600 transition">
                        <i class="fab fa-linkedin text-2xl"></i>
                        <span class="text-sm">LinkedIn</span>
                    </a>
                    @endif

                    @if($user->phone)
                    <div class="flex items-center gap-2 text-gray-600">
                        <i class="fas fa-phone text-xl"></i>
                        <span class="text-sm">{{ $user->phone }}</span>
                    </div>
                    @endif
                </div>

                <!-- Rating -->
                @if($user->ratingsReceived->count() > 0)
                <div class="mt-4 flex items-center gap-2">
                    <div class="flex text-yellow-400">
                        @for($i = 1; $i <= 5; $i++)
                            @if($i <= round($user->average_rating))
                            <i class="fas fa-star"></i>
                            @else
                            <i class="far fa-star"></i>
                            @endif
                        @endfor
                    </div>
                    <span class="font-semibold">{{ number_format($user->average_rating, 1) }}</span>
                    <span class="text-sm text-gray-500">({{ $user->ratingsReceived->count() }} reviews)</span>
                </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Stats Cards -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-6">
        <div class="bg-white rounded-lg shadow p-6 text-center">
            <p class="text-4xl font-bold text-blue-600 mb-2">{{ $user->ownedProjects->count() }}</p>
            <p class="text-sm text-gray-600">Project Dibuat</p>
        </div>
        <div class="bg-white rounded-lg shadow p-6 text-center">
            <p class="text-4xl font-bold text-green-600 mb-2">{{ $user->joinedProjects->count() }}</p>
            <p class="text-sm text-gray-600">Project Bergabung</p>
        </div>
        <div class="bg-white rounded-lg shadow p-6 text-center">
            <p class="text-4xl font-bold text-purple-600 mb-2">{{ $user->completed_projects_count }}</p>
            <p class="text-sm text-gray-600">Project Selesai</p>
        </div>
        <div class="bg-white rounded-lg shadow p-6 text-center">
            <p class="text-4xl font-bold text-orange-600 mb-2">{{ $user->badges->count() }}</p>
            <p class="text-sm text-gray-600">Badges</p>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Left Column (2/3) -->
        <div class="lg:col-span-2 space-y-6">
            <!-- Skills -->
            <div class="bg-white rounded-lg shadow p-6">
                <h2 class="text-xl font-bold mb-4 flex items-center">
                    <i class="fas fa-code text-blue-600 mr-2"></i>
                    Skills
                </h2>
                <div class="flex flex-wrap gap-2">
                    @forelse($user->skills as $skill)
                    <span class="px-4 py-2 bg-blue-100 text-blue-700 rounded-full text-sm font-medium">
                        {{ $skill->name }}
                    </span>
                    @empty
                    <p class="text-gray-500">Belum ada skill yang ditambahkan</p>
                    @endforelse
                </div>
            </div>

            <!-- Interests -->
            @if($user->interests->count() > 0)
            <div class="bg-white rounded-lg shadow p-6">
                <h2 class="text-xl font-bold mb-4 flex items-center">
                    <i class="fas fa-heart text-red-500 mr-2"></i>
                    Bidang Minat
                </h2>
                <div class="flex flex-wrap gap-2">
                    @foreach($user->interests as $interest)
                    <span class="px-4 py-2 bg-green-100 text-green-700 rounded-full text-sm font-medium">
                        {{ $interest->name }}
                    </span>
                    @endforeach
                </div>
            </div>
            @endif

            <!-- Portfolio -->
            @if($user->portfolios->count() > 0)
            <div class="bg-white rounded-lg shadow p-6">
                <h2 class="text-xl font-bold mb-4 flex items-center">
                    <i class="fas fa-folder-open text-purple-600 mr-2"></i>
                    Portfolio
                </h2>
                <div class="space-y-4">
                    @foreach($user->portfolios as $portfolio)
                    <div class="border-l-4 border-purple-500 pl-4 py-2">
                        <h3 class="font-bold text-lg">{{ $portfolio->title }}</h3>
                        <p class="text-gray-600 text-sm mt-1">{{ $portfolio->description }}</p>
                        
                        @if($portfolio->technologies)
                        <div class="flex flex-wrap gap-2 mt-2">
                            @foreach($portfolio->technologies as $tech)
                            <span class="px-2 py-1 bg-gray-200 text-gray-700 rounded text-xs">{{ $tech }}</span>
                            @endforeach
                        </div>
                        @endif

                        <div class="flex gap-4 mt-3 text-sm">
                            @if($portfolio->url)
                            <a href="{{ $portfolio->url }}" target="_blank" class="text-blue-600 hover:underline">
                                <i class="fas fa-external-link-alt mr-1"></i> Live Demo
                            </a>
                            @endif
                            
                            @if($portfolio->github_url)
                            <a href="{{ $portfolio->github_url }}" target="_blank" class="text-blue-600 hover:underline">
                                <i class="fab fa-github mr-1"></i> GitHub
                            </a>
                            @endif
                        </div>

                        @if($portfolio->start_date)
                        <p class="text-xs text-gray-500 mt-2">
                            {{ $portfolio->start_date->format('M Y') }} - {{ $portfolio->end_date ? $portfolio->end_date->format('M Y') : 'Present' }}
                        </p>
                        @endif
                    </div>
                    @endforeach
                </div>
            </div>
            @endif

            <!-- Experience -->
            @if($user->experiences->count() > 0)
            <div class="bg-white rounded-lg shadow p-6">
                <h2 class="text-xl font-bold mb-4 flex items-center">
                    <i class="fas fa-briefcase text-green-600 mr-2"></i>
                    Pengalaman
                </h2>
                <div class="space-y-4">
                    @foreach($user->experiences as $exp)
                    <div class="border-l-4 border-green-500 pl-4 py-2">
                        <h3 class="font-bold text-lg">{{ $exp->position }}</h3>
                        <p class="text-gray-700 font-medium">{{ $exp->company_or_project }}</p>
                        <p class="text-sm text-gray-500 mt-1">
                            {{ $exp->start_date->format('M Y') }} - 
                            {{ $exp->is_current ? 'Sekarang' : $exp->end_date->format('M Y') }}
                            ({{ $exp->duration }} bulan)
                        </p>
                        <p class="text-gray-600 mt-2">{{ $exp->description }}</p>
                    </div>
                    @endforeach
                </div>
            </div>
            @endif
        </div>

        <!-- Right Column (1/3) -->
        <div class="space-y-6">
            <!-- Badges -->
            @if($user->badges->count() > 0)
            <div class="bg-white rounded-lg shadow p-6">
                <h2 class="text-xl font-bold mb-4 flex items-center">
                    <i class="fas fa-award text-yellow-500 mr-2"></i>
                    Badges
                </h2>
                <div class="space-y-3">
                    @foreach($user->badges as $badge)
                    <div class="flex items-center gap-3 p-3 border rounded-lg hover:shadow-md transition">
                        <div class="w-12 h-12 bg-yellow-100 rounded-full flex items-center justify-center flex-shrink-0">
                            <i class="fas {{ $badge->icon }} text-2xl text-yellow-500"></i>
                        </div>
                        <div class="flex-1">
                            <h4 class="font-semibold text-sm">{{ $badge->name }}</h4>
                            <p class="text-xs text-gray-600">{{ $badge->description }}</p>
                            <p class="text-xs text-gray-400 mt-1">{{ $badge->pivot->awarded_at->format('d M Y') }}</p>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
            @endif

            <!-- Reviews -->
            @if($user->ratingsReceived->count() > 0)
            <div class="bg-white rounded-lg shadow p-6">
                <h2 class="text-xl font-bold mb-4 flex items-center">
                    <i class="fas fa-star text-yellow-500 mr-2"></i>
                    Reviews ({{ $user->ratingsReceived->count() }})
                </h2>
                <div class="space-y-4">
                    @foreach($user->ratingsReceived->take(5) as $rating)
                    <div class="pb-3 {{ !$loop->last ? 'border-b' : '' }}">
                        <div class="flex items-center gap-2 mb-2">
                            <div class="flex text-yellow-400 text-sm">
                                @for($i = 1; $i <= $rating->rating; $i++)
                                <i class="fas fa-star"></i>
                                @endfor
                                @for($i = $rating->rating + 1; $i <= 5; $i++)
                                <i class="far fa-star"></i>
                                @endfor
                            </div>
                            <span class="text-sm text-gray-600">oleh {{ $rating->fromUser->name }}</span>
                        </div>
                        @if($rating->review)
                        <p class="text-sm text-gray-700">{{ $rating->review }}</p>
                        @endif
                        <p class="text-xs text-gray-400 mt-1">{{ $rating->created_at->diffForHumans() }}</p>
                    </div>
                    @endforeach
                </div>
            </div>
            @endif
        </div>
    </div>
</div>
@endsection