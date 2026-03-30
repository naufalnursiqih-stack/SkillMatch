@extends('layout')

@section('title', 'Beri Rating - ' . $project->title)

@section('content')
<div class="container mx-auto px-4 py-8 max-w-4xl">
    <!-- Header -->
    <div class="mb-8">
        <h1 class="text-3xl font-bold mb-2">Beri Rating Team Members</h1>
        <p class="text-gray-600">Project: <span class="font-semibold">{{ $project->title }}</span></p>
    </div>

    <!-- Info Alert -->
    <div class="bg-blue-50 border-l-4 border-blue-500 p-4 mb-6 rounded">
        <div class="flex">
            <div class="flex-shrink-0">
                <i class="fas fa-info-circle text-blue-600 text-xl"></i>
            </div>
            <div class="ml-3">
                <p class="text-sm text-blue-800">
                    Berikan rating untuk setiap anggota tim berdasarkan kontribusi mereka dalam project ini.
                    Rating kamu akan membantu meningkatkan kredibilitas member di platform.
                </p>
            </div>
        </div>
    </div>

    <!-- Members Rating List -->
    <div class="space-y-6">
        @foreach($members as $member)
        @if($member->id != Auth::id())
        <div class="bg-white rounded-lg shadow-lg overflow-hidden">
            <!-- Member Header -->
            <div class="bg-gradient-to-r from-purple-600 to-blue-600 text-white p-6">
                <div class="flex items-center justify-between">
                    <div class="flex items-center gap-4">
                        <div class="w-16 h-16 bg-white/20 backdrop-blur rounded-full flex items-center justify-center text-2xl font-bold">
                            {{ strtoupper(substr($member->name, 0, 1)) }}
                        </div>
                        <div>
                            <h3 class="text-2xl font-bold">{{ $member->name }}</h3>
                            <p class="text-blue-100">{{ $member->pivot->role }}</p>
                            <p class="text-sm text-blue-200 mt-1">
                                <i class="fas fa-clock mr-1"></i>
                                {{ $member->pivot->commitment_hours }} jam/minggu
                            </p>
                        </div>
                    </div>

                    @if(in_array($member->id, $existingRatings))
                    <div class="text-right">
                        <span class="bg-green-500 text-white px-4 py-2 rounded-full text-sm font-medium">
                            <i class="fas fa-check-circle mr-1"></i> Sudah Diberi Rating
                        </span>
                    </div>
                    @endif
                </div>

                @if($member->pivot->contribution)
                <div class="mt-4 bg-white/10 backdrop-blur rounded-lg p-3">
                    <p class="text-sm text-blue-100 mb-1">Kontribusi:</p>
                    <p class="text-white">{{ $member->pivot->contribution }}</p>
                </div>
                @endif
            </div>

            <!-- Rating Form -->
            @if(!in_array($member->id, $existingRatings))
            <div class="p-6">
                <form action="{{ route('rating.store', [$project->id, $member->id]) }}" method="POST" class="rating-form">
                    @csrf
                    
                    <!-- Star Rating -->
                    <div class="mb-6">
                        <label class="block text-sm font-medium mb-3">
                            Rating <span class="text-red-500">*</span>
                        </label>
                        <div class="flex gap-2 items-center">
                            @for($i = 1; $i <= 5; $i++)
                            <label class="cursor-pointer rating-label">
                                <input 
                                    type="radio" 
                                    name="rating" 
                                    value="{{ $i }}" 
                                    class="hidden rating-input"
                                    required
                                >
                                <i class="fas fa-star text-4xl text-gray-300 hover:text-yellow-400 rating-star transition"></i>
                            </label>
                            @endfor
                            <span class="ml-4 text-2xl font-bold text-gray-400 rating-text">0/5</span>
                        </div>
                        <p class="text-xs text-gray-500 mt-2">Klik bintang untuk memberi rating</p>
                    </div>

                    <!-- Review Text -->
                    <div class="mb-6">
                        <label class="block text-sm font-medium mb-2">
                            Review (Opsional)
                        </label>
                        <textarea 
                            name="review" 
                            rows="4" 
                            placeholder="Tulis review singkat tentang kontribusi {{ $member->name }} dalam project ini..."
                            class="w-full border rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-blue-500"
                            maxlength="500"
                        ></textarea>
                        <p class="text-xs text-gray-500 mt-1">Maksimal 500 karakter</p>
                    </div>

                    <!-- Submit Button -->
                    <div class="flex gap-3">
                        <button 
                            type="submit" 
                            class="bg-blue-600 text-white px-8 py-3 rounded-lg hover:bg-blue-700 font-medium transition flex items-center gap-2"
                        >
                            <i class="fas fa-star"></i>
                            Kirim Rating
                        </button>
                        <button 
                            type="button" 
                            onclick="this.closest('form').reset(); updateStars(this.closest('form'), 0);"
                            class="bg-gray-200 text-gray-700 px-6 py-3 rounded-lg hover:bg-gray-300 transition"
                        >
                            Reset
                        </button>
                    </div>
                </form>
            </div>
            @else
            <div class="p-6 bg-gray-50">
                <p class="text-center text-gray-600">
                    <i class="fas fa-check-circle text-green-600 mr-2"></i>
                    Kamu sudah memberikan rating untuk {{ $member->name }}
                </p>
            </div>
            @endif
        </div>
        @endif
        @endforeach
    </div>

    <!-- Back Button -->
    <div class="mt-8 text-center">
        <a href="{{ route('projects.detail', $project->id) }}" class="inline-flex items-center gap-2 text-blue-600 hover:underline">
            <i class="fas fa-arrow-left"></i>
            Kembali ke Project
        </a>
    </div>

    <!-- Progress Info -->
    <div class="mt-8 bg-gray-50 rounded-lg p-6 border">
        <h4 class="font-bold mb-3">Progress Rating</h4>
        <div class="flex items-center gap-4">
            <div class="flex-1">
                <div class="w-full bg-gray-200 rounded-full h-3">
                    @php
                        $totalMembers = $members->where('id', '!=', Auth::id())->count();
                        $ratedMembers = count($existingRatings);
                        $progress = $totalMembers > 0 ? ($ratedMembers / $totalMembers) * 100 : 0;
                    @endphp
                    <div class="bg-green-600 h-3 rounded-full transition-all" style="width: {{ $progress }}%"></div>
                </div>
            </div>
            <span class="text-sm font-medium text-gray-700">
                {{ $ratedMembers }}/{{ $totalMembers }} Diberi Rating
            </span>
        </div>
    </div>
</div>

<script>
// Star rating interaction
document.querySelectorAll('.rating-form').forEach(form => {
    const stars = form.querySelectorAll('.rating-star');
    const inputs = form.querySelectorAll('.rating-input');
    const ratingText = form.querySelector('.rating-text');
    
    stars.forEach((star, index) => {
        star.addEventListener('click', function() {
            updateStars(form, index + 1);
        });
        
        star.addEventListener('mouseenter', function() {
            highlightStars(form, index + 1);
        });
    });
    
    form.addEventListener('mouseleave', function() {
        const checkedInput = form.querySelector('.rating-input:checked');
        const rating = checkedInput ? parseInt(checkedInput.value) : 0;
        updateStars(form, rating);
    });
});

function updateStars(form, rating) {
    const stars = form.querySelectorAll('.rating-star');
    const inputs = form.querySelectorAll('.rating-input');
    const ratingText = form.querySelector('.rating-text');
    
    stars.forEach((star, index) => {
        if (index < rating) {
            star.classList.remove('text-gray-300');
            star.classList.add('text-yellow-400');
        } else {
            star.classList.remove('text-yellow-400');
            star.classList.add('text-gray-300');
        }
    });
    
    if (rating > 0) {
        inputs[rating - 1].checked = true;
        ratingText.textContent = rating + '/5';
        ratingText.classList.remove('text-gray-400');
        ratingText.classList.add('text-yellow-500');
    } else {
        ratingText.textContent = '0/5';
        ratingText.classList.remove('text-yellow-500');
        ratingText.classList.add('text-gray-400');
    }
}

function highlightStars(form, rating) {
    const stars = form.querySelectorAll('.rating-star');
    stars.forEach((star, index) => {
        if (index < rating) {
            star.classList.remove('text-gray-300');
            star.classList.add('text-yellow-400');
        } else {
            star.classList.remove('text-yellow-400');
            star.classList.add('text-gray-300');
        }
    });
}

// Form validation
document.querySelectorAll('.rating-form').forEach(form => {
    form.addEventListener('submit', function(e) {
        const ratingInput = this.querySelector('.rating-input:checked');
        if (!ratingInput) {
            e.preventDefault();
            alert('Pilih rating terlebih dahulu!');
            return false;
        }
    });
});
</script>
@endsection