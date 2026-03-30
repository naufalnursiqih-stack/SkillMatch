@extends('layout')

@section('title', 'Cari Project - SkillMatch')

@section('content')
<div class="bg-gray-50 min-h-screen">
    <section class="bg-blue-600 py-10">
        <div class="max-w-7xl mx-auto px-6 lg:px-12">
            <h1 class="text-3xl font-bold text-white mb-8">Temukan Partner Proyek Web-mu</h1>
            
            <form action="{{ route('projects.index') }}" method="GET" id="filterForm">
    
    <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari Judul Proyek...">

    <select name="skill" onchange="this.form.submit()">
        <option value="">Semua Tech Stack</option>
        @foreach($skills as $skill)
            <option value="{{ $skill->name }}" {{ request('skill') == $skill->name ? 'selected' : '' }}>
                {{ $skill->name }}
            </option>
        @endforeach
    </select>

    <div class="filter-sidebar">
        <h3 class="font-bold">Kategori Web</h3>
        <label>
            <input type="radio" name="category" value="Landing Page" onchange="this.form.submit()" {{ request('category') == 'Landing Page' ? 'checked' : '' }}> Landing Page
        </label>
        <label>
            <input type="radio" name="category" value="Web Application" onchange="this.form.submit()" {{ request('category') == 'Web Application' ? 'checked' : '' }}> Web Application
        </label>
        {{-- ... tambahkan kategori lainnya ... --}}
    </div>
    
    <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded">Cari Proyek</button>
</form>
        </div>
    </section>

    <div class="max-w-7xl mx-auto px-6 lg:px-12 py-10">
        <div class="flex flex-col lg:flex-row gap-8">
            
            <aside class="w-full lg:w-1/4 space-y-6">
                <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100">
                    <h3 class="font-bold text-gray-900 mb-4 flex items-center">
                        <i class="fas fa-filter mr-2 text-blue-600"></i> Filter Proyek
                    </h3>
                    
                    <div class="space-y-4">
                        <div>
                            <label class="text-xs font-semibold text-gray-500 uppercase tracking-wider">Status Tim</label>
                            <div class="mt-2 space-y-2">
                                <label class="flex items-center text-sm text-gray-600 cursor-pointer hover:text-blue-600">
                                    <input type="checkbox" class="rounded text-blue-600 mr-2"> Masih Butuh Tim
                                </label>
                                <label class="flex items-center text-sm text-gray-600 cursor-pointer hover:text-blue-600">
                                    <input type="checkbox" class="rounded text-blue-600 mr-2"> Hampir Penuh
                                </label>
                            </div>
                        </div>

                        <div class="pt-4 border-t border-gray-100">
                            <label class="text-xs font-semibold text-gray-500 uppercase tracking-wider">Kategori Web</label>
                            <div class="mt-2 space-y-2">
                                <label class="flex items-center text-sm text-gray-600 cursor-pointer hover:text-blue-600">
                                    <input type="radio" name="cat" class="text-blue-600 mr-2"> Landing Page
                                </label>
                                <label class="flex items-center text-sm text-gray-600 cursor-pointer hover:text-blue-600">
                                    <input type="radio" name="cat" class="text-blue-600 mr-2"> Web Application
                                </label>
                                <label class="flex items-center text-sm text-gray-600 cursor-pointer hover:text-blue-600">
                                    <input type="radio" name="cat" class="text-blue-600 mr-2"> E-Commerce
                                </label>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="bg-blue-50 p-6 rounded-2xl border border-blue-100">
                    <p class="text-sm text-blue-800 leading-relaxed">
                        Punya ide proyek web sendiri? <br>
                        <a href="{{ route('projects.create') }}" class="font-bold underline">Rekrut tim kamu sekarang!</a>
                    </p>
                </div>
            </aside>

            <main class="w-full lg:w-3/4">
                <div class="flex justify-between items-center mb-6">
                    <p class="text-gray-600">Menampilkan <span class="font-bold text-gray-900">{{ $projects->count() }} Proyek Web</span></p>
                    <select class="text-sm bg-transparent border-none focus:ring-0 font-semibold text-blue-600 cursor-pointer">
                        <option>Terbaru</option>
                        <option>Paling Relevan</option>
                    </select>
                </div>

                @if($projects->isEmpty())
                    <div class="bg-white rounded-3xl p-20 text-center border border-dashed border-gray-200">
                        <img src="https://cdn-icons-png.flaticon.com/512/7486/7486744.png" class="w-24 mx-auto opacity-20 mb-6" alt="empty">
                        <p class="text-gray-500 font-medium">Belum ada proyek web yang butuh tim.</p>
                    </div>
                @else
                    <div class="space-y-4">
                        @foreach($projects as $project)
                        <div class="group bg-white rounded-2xl border border-gray-100 p-6 hover:border-blue-300 hover:shadow-xl hover:shadow-blue-100/50 transition-all duration-300 relative overflow-hidden">
                            <div class="absolute top-0 right-0">
                                <span class="bg-green-100 text-green-700 text-[10px] font-bold px-3 py-1 rounded-bl-xl">
                                    {{ rand(70, 99) }}% Cocok Skill
                                </span>
                            </div>

                            <div class="flex flex-col md:flex-row gap-6">
                                <div class="w-16 h-16 bg-blue-50 rounded-2xl flex items-center justify-center flex-shrink-0 group-hover:bg-blue-600 transition-colors">
                                    <i class="fas fa-laptop-code text-2xl text-blue-600 group-hover:text-white"></i>
                                </div>

                                <div class="flex-1">
                                    <div class="mb-1 flex items-center gap-2">
                                        <h3 class="text-xl font-bold text-gray-900 group-hover:text-blue-600 transition-colors">
                                            {{ $project->title }}
                                        </h3>
                                        <span class="text-[10px] bg-gray-100 text-gray-500 px-2 py-0.5 rounded font-bold uppercase">{{ $project->category }}</span>
                                    </div>
                                    
                                    <p class="text-sm text-blue-600 font-medium mb-3">Oleh: {{ $project->owner->name }}</p>
                                    
                                    <p class="text-gray-500 text-sm line-clamp-2 mb-4 leading-relaxed">
                                        {{ $project->description }}
                                    </p>

                                    <div class="flex flex-wrap items-center justify-between gap-4 pt-4 border-t border-gray-50">
                                        <div class="flex flex-wrap gap-2">
                                            @foreach($project->skills->take(4) as $skill)
                                                <span class="text-[11px] bg-slate-50 text-slate-600 px-2 py-1 rounded border border-slate-100 uppercase font-semibold">
                                                    {{ $skill->name }}
                                                </span>
                                            @endforeach
                                        </div>

                                        <div class="flex items-center gap-4">
                                            <div class="text-right">
                                                <p class="text-[10px] text-gray-400 uppercase font-bold tracking-tighter">Sisa Slot</p>
                                                <p class="text-sm font-black text-gray-900">{{ $project->max_members - $project->acceptedMembers()->count() }} Orang</p>
                                            </div>
                                            <a href="{{ route('projects.detail', $project->id) }}" class="bg-gray-900 text-white px-6 py-2.5 rounded-xl text-sm font-bold hover:bg-blue-600 transition shadow-lg shadow-gray-200">
                                                Lamar / Join
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div> 
                        @endforeach
                    </div>

                    <div class="mt-10">
                        {{ $projects->links() }}
                    </div>
                @endif
            </main>
        </div>
    </div>
</div>
@endsection