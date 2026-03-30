@extends('layout')

@section('title', 'Edit Profil')

@section('content')
<div class="container mx-auto px-4 py-8">
    <h1 class="text-3xl font-bold mb-8">Edit Profil</h1>
    
    <!-- Tabs -->
    <div class="mb-6 border-b">
        <nav class="-mb-px flex space-x-8">
            <button onclick="showTab('profil')" id="tab-profil" class="tab-button border-b-2 border-blue-500 py-4 px-1 font-medium text-blue-600">
                Profil Dasar
            </button>
            <button onclick="showTab('skills')" id="tab-skills" class="tab-button border-b-2 border-transparent py-4 px-1 font-medium text-gray-500 hover:text-gray-700">
                Skills
            </button>
            <button onclick="showTab('interests')" id="tab-interests" class="tab-button border-b-2 border-transparent py-4 px-1 font-medium text-gray-500 hover:text-gray-700">
                Minat
            </button>
            <button onclick="showTab('portfolio')" id="tab-portfolio" class="tab-button border-b-2 border-transparent py-4 px-1 font-medium text-gray-500 hover:text-gray-700">
                Portfolio
            </button>
            <button onclick="showTab('experience')" id="tab-experience" class="tab-button border-b-2 border-transparent py-4 px-1 font-medium text-gray-500 hover:text-gray-700">
                Pengalaman
            </button>
            <button onclick="showTab('badges')" id="tab-badges" class="tab-button border-b-2 border-transparent py-4 px-1 font-medium text-gray-500 hover:text-gray-700">
                Badges
            </button>
        </nav>
    </div>

    <!-- Tab: Profil Dasar -->
    <div id="content-profil" class="tab-content">
        <div class="bg-white p-6 rounded-lg shadow">
            <form action="{{ route('profile.update') }}" method="POST">
                @csrf
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block mb-2">Nama</label>
                        <input type="text" name="name" value="{{ $user->name }}" class="w-full border rounded px-3 py-2" required>
                    </div>
                    <div>
                        <label class="block mb-2">NIM</label>
                        <input type="text" name="nim" value="{{ $user->nim }}" class="w-full border rounded px-3 py-2" required>
                    </div>
                    <div>
                        <label class="block mb-2">Prodi</label>
                        <input type="text" name="prodi" value="{{ $user->prodi }}" class="w-full border rounded px-3 py-2" required>
                    </div>
                    <div>
                        <label class="block mb-2">Phone</label>
                        <input type="text" name="phone" value="{{ $user->phone }}" class="w-full border rounded px-3 py-2">
                    </div>
                    <div>
                        <label class="block mb-2">GitHub Username</label>
                        <input type="text" name="github_username" value="{{ $user->github_username }}" class="w-full border rounded px-3 py-2">
                    </div>
                    <div>
                        <label class="block mb-2">LinkedIn URL</label>
                        <input type="url" name="linkedin_url" value="{{ $user->linkedin_url }}" class="w-full border rounded px-3 py-2">
                    </div>
                    <div class="col-span-2">
                        <label class="block mb-2">Bio</label>
                        <textarea name="bio" rows="3" class="w-full border rounded px-3 py-2">{{ $user->bio }}</textarea>
                    </div>
                </div>
                <button type="submit" class="mt-4 bg-blue-600 text-white px-6 py-2 rounded">Simpan</button>
            </form>
        </div>
    </div>

    <!-- Tab: Skills -->
    <div id="content-skills" class="tab-content hidden">
        <div class="bg-white p-6 rounded-lg shadow">
            <form action="{{ route('profile.skills') }}" method="POST">
                @csrf
                <div class="grid grid-cols-3 gap-4">
                    @foreach(\App\Models\Skill::all()->groupBy('category') as $category => $skills)
                    <div>
                        <h3 class="font-bold mb-2">{{ $category }}</h3>
                        @foreach($skills as $skill)
                        <label class="flex items-center mb-2">
                            <input type="checkbox" name="skills[]" value="{{ $skill->id }}" 
                                {{ $user->skills->contains($skill->id) ? 'checked' : '' }} class="mr-2">
                            {{ $skill->name }}
                        </label>
                        @endforeach
                    </div>
                    @endforeach
                </div>
                <button type="submit" class="mt-4 bg-blue-600 text-white px-6 py-2 rounded">Simpan Skills</button>
            </form>
        </div>
    </div>

    <!-- Tab: Interests -->
    <div id="content-interests" class="tab-content hidden">
        <div class="bg-white p-6 rounded-lg shadow">
            <form action="{{ route('interests.update') }}" method="POST">
                @csrf
                <div class="grid grid-cols-2 gap-4">
                    @foreach($interests as $interest)
                    <label class="flex items-center">
                        <input type="checkbox" name="interests[]" value="{{ $interest->id }}" 
                            {{ $user->interests->contains($interest->id) ? 'checked' : '' }} class="mr-2">
                        <span>{{ $interest->name }}</span>
                    </label>
                    @endforeach
                </div>
                <button type="submit" class="mt-4 bg-blue-600 text-white px-6 py-2 rounded">Simpan Minat</button>
            </form>
        </div>
    </div>

    <!-- Tab: Portfolio -->
    <div id="content-portfolio" class="tab-content hidden">
        <div class="bg-white p-6 rounded-lg shadow">
            <button onclick="toggleForm('portfolio')" class="mb-4 bg-green-600 text-white px-4 py-2 rounded">+ Tambah Portfolio</button>
            
            <div id="portfolio-form" class="hidden mb-6 p-4 border rounded">
                <h3 class="font-bold mb-4">Portfolio Baru</h3>
                <form action="{{ route('portfolio.store') }}" method="POST">
                    @csrf
                    <div class="space-y-3">
                        <input type="text" name="title" placeholder="Judul Project" class="w-full border rounded px-3 py-2" required>
                        <textarea name="description" placeholder="Deskripsi" rows="3" class="w-full border rounded px-3 py-2" required></textarea>
                        <input type="url" name="url" placeholder="Live Demo URL" class="w-full border rounded px-3 py-2">
                        <input type="url" name="github_url" placeholder="GitHub URL" class="w-full border rounded px-3 py-2">
                        <input type="text" name="technologies[]" placeholder="Technologies (pisahkan dengan koma)" class="w-full border rounded px-3 py-2">
                        <div class="grid grid-cols-2 gap-2">
                            <input type="date" name="start_date" class="border rounded px-3 py-2">
                            <input type="date" name="end_date" class="border rounded px-3 py-2">
                        </div>
                    </div>
                    <button type="submit" class="mt-3 bg-blue-600 text-white px-4 py-2 rounded">Simpan</button>
                </form>
            </div>

            <div class="space-y-4">
                @forelse($user->portfolios as $portfolio)
                <div class="border rounded p-4">
                    <h4 class="font-bold">{{ $portfolio->title }}</h4>
                    <p class="text-sm text-gray-600">{{ $portfolio->description }}</p>
                    @if($portfolio->url)
                    <a href="{{ $portfolio->url }}" target="_blank" class="text-blue-600 text-sm">Live Demo</a>
                    @endif
                    @if($portfolio->github_url)
                    <a href="{{ $portfolio->github_url }}" target="_blank" class="text-blue-600 text-sm ml-4">GitHub</a>
                    @endif
                    <form action="{{ route('portfolio.destroy', $portfolio->id) }}" method="POST" class="inline">
                        @csrf @method('DELETE')
                        <button type="submit" class="text-red-600 text-sm ml-4">Hapus</button>
                    </form>
                </div>
                @empty
                <p class="text-gray-500">Belum ada portfolio</p>
                @endforelse
            </div>
        </div>
    </div>

    <!-- Tab: Experience -->
    <div id="content-experience" class="tab-content hidden">
        <div class="bg-white p-6 rounded-lg shadow">
            <button onclick="toggleForm('experience')" class="mb-4 bg-green-600 text-white px-4 py-2 rounded">+ Tambah Pengalaman</button>
            
            <div id="experience-form" class="hidden mb-6 p-4 border rounded">
                <h3 class="font-bold mb-4">Pengalaman Baru</h3>
                <form action="{{ route('experience.store') }}" method="POST">
                    @csrf
                    <div class="space-y-3">
                        <input type="text" name="position" placeholder="Posisi/Role" class="w-full border rounded px-3 py-2" required>
                        <input type="text" name="company_or_project" placeholder="Perusahaan/Project" class="w-full border rounded px-3 py-2" required>
                        <textarea name="description" placeholder="Deskripsi pekerjaan" rows="3" class="w-full border rounded px-3 py-2" required></textarea>
                        <div class="grid grid-cols-2 gap-2">
                            <input type="date" name="start_date" class="border rounded px-3 py-2" required>
                            <input type="date" name="end_date" class="border rounded px-3 py-2">
                        </div>
                        <label class="flex items-center">
                            <input type="checkbox" name="is_current" value="1" class="mr-2">
                            Masih berlangsung
                        </label>
                    </div>
                    <button type="submit" class="mt-3 bg-blue-600 text-white px-4 py-2 rounded">Simpan</button>
                </form>
            </div>

            <div class="space-y-4">
                @forelse($user->experiences as $exp)
                <div class="border rounded p-4">
                    <h4 class="font-bold">{{ $exp->position }}</h4>
                    <p class="text-sm text-gray-600">{{ $exp->company_or_project }}</p>
                    <p class="text-xs text-gray-500">{{ $exp->start_date->format('M Y') }} - {{ $exp->is_current ? 'Sekarang' : $exp->end_date->format('M Y') }}</p>
                    <p class="text-sm mt-2">{{ $exp->description }}</p>
                    <form action="{{ route('experience.destroy', $exp->id) }}" method="POST" class="inline">
                        @csrf @method('DELETE')
                        <button type="submit" class="text-red-600 text-sm mt-2">Hapus</button>
                    </form>
                </div>
                @empty
                <p class="text-gray-500">Belum ada pengalaman</p>
                @endforelse
            </div>
        </div>
    </div>

    <!-- Tab: Badges -->
    <div id="content-badges" class="tab-content hidden">
        <div class="bg-white p-6 rounded-lg shadow">
            <div class="grid grid-cols-3 gap-4">
                @forelse($user->badges as $badge)
                <div class="border rounded p-4 text-center">
                    <i class="fas {{ $badge->icon }} text-4xl text-yellow-500 mb-2"></i>
                    <h4 class="font-bold">{{ $badge->name }}</h4>
                    <p class="text-sm text-gray-600">{{ $badge->description }}</p>
                    <p class="text-xs text-gray-500 mt-2">{{ $badge->pivot->awarded_at->format('d M Y') }}</p>
                </div>
                @empty
                <p class="text-gray-500 col-span-3">Belum ada badge</p>
                @endforelse
            </div>
        </div>
    </div>
</div>

<script>
function showTab(tab) {
    // Hide all
    document.querySelectorAll('.tab-content').forEach(el => el.classList.add('hidden'));
    document.querySelectorAll('.tab-button').forEach(el => {
        el.classList.remove('border-blue-500', 'text-blue-600');
        el.classList.add('border-transparent', 'text-gray-500');
    });
    
    // Show selected
    document.getElementById('content-' + tab).classList.remove('hidden');
    const btn = document.getElementById('tab-' + tab);
    btn.classList.add('border-blue-500', 'text-blue-600');
    btn.classList.remove('border-transparent', 'text-gray-500');
}

function toggleForm(type) {
    const form = document.getElementById(type + '-form');
    form.classList.toggle('hidden');
}
</script>
@endsection