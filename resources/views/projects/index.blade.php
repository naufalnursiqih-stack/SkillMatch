@extends('layout')

@section('title', 'Cari Project - SkillMatch')

@section('content')
<div class="bg-slate-50 dark:bg-slate-950 min-h-screen transition-colors duration-300">
    {{-- Hero Section --}}
    {{-- Menambah padding-bottom agar background biru lebih panjang --}}
    <section class="bg-blue-600 pt-20 pb-48 relative overflow-hidden">
        <div class="absolute top-0 right-0 -mt-20 -mr-20 w-96 h-96 bg-blue-500 rounded-full opacity-20 animate-pulse"></div>
        <div class="absolute bottom-0 left-0 -mb-20 -ml-20 w-72 h-72 bg-blue-400 rounded-full opacity-10"></div>

        <div class="max-w-7xl mx-auto px-6 lg:px-12 relative z-10 text-center">
            <h1 class="text-4xl md:text-5xl font-black text-white mb-6 tracking-tight leading-tight">
                Temukan Partner <span class="text-blue-200">Proyek Impian</span>
            </h1>
            <p class="text-blue-100 text-lg mb-12 max-w-2xl mx-auto font-medium leading-relaxed">
                Jelajahi berbagai proyek menarik dan bangun portofolio profesionalmu bersama mahasiswa IT terbaik lainnya.
            </p>
            
            {{-- Search Form dengan Z-Index Tinggi --}}
            <form action="{{ route('projects.index') }}" method="GET" class="max-w-4xl mx-auto relative z-30">
                <div class="bg-white dark:bg-slate-900 p-3 rounded-2xl md:rounded-full shadow-2xl flex flex-col md:flex-row items-center gap-3 border border-white/20">
                    <div class="flex-1 flex items-center px-5 w-full">
                        <i class="fas fa-search text-blue-500 mr-3"></i>
                        <input type="text" name="search" value="{{ request('search') }}" 
                               class="w-full py-3 text-sm border-none focus:ring-0 bg-transparent text-slate-700 dark:text-slate-200 placeholder:text-slate-400 font-medium" 
                               placeholder="Cari judul proyek atau teknologi...">
                    </div>
                    
                    <div class="h-8 w-px bg-slate-100 dark:bg-slate-800 hidden md:block"></div>

                    <div class="flex items-center px-5 w-full md:w-auto">
                        <i class="fas fa-layer-group text-blue-500 mr-3"></i>
                        <select name="skill" onchange="this.form.submit()" class="bg-transparent border-none focus:ring-0 text-sm font-bold text-slate-700 dark:text-slate-200 cursor-pointer">
                            <option value="" class="dark:bg-slate-900">Semua Tech Stack</option>
                            @foreach($skills as $skill)
                                <option value="{{ $skill->name }}" {{ request('skill') == $skill->name ? 'selected' : '' }}
                                    class="dark:bg-slate-900">
                                    {{ $skill->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <button type="submit" class="w-full md:w-auto bg-blue-600 hover:bg-blue-700 text-white px-10 py-4 rounded-xl md:rounded-full font-black transition-all shadow-lg shadow-blue-500/30 active:scale-95">
                        Cari Sekarang
                    </button>
                </div>
                <input type="hidden" name="category" value="{{ request('category') }}">
            </form>
        </div>
    </section>

    {{-- Main Content --}}
    {{-- Mengatur ulang Margin-Top dan Padding-Top agar tidak menimpa --}}
    <div class="max-w-7xl mx-auto px-6 lg:px-12 -mt-12 pb-24 relative z-20">
        {{-- Container Flex Utama --}}
        <div class="flex flex-col lg:flex-row gap-10 pt-16">
            
            {{-- Sidebar Filter --}}
            <aside class="w-full lg:w-1/4">
                {{-- Menambahkan margin top pada sidebar agar turun sedikit --}}
                <div class="bg-white dark:bg-slate-900 p-8 rounded-[2rem] shadow-xl shadow-slate-200/50 dark:shadow-none border border-slate-100 dark:border-slate-800 sticky top-24 transition-all">
                    <h3 class="font-black text-slate-900 dark:text-white mb-8 flex items-center text-lg tracking-tight">
                        <span class="w-8 h-8 bg-blue-50 dark:bg-blue-900/30 rounded-lg flex items-center justify-center mr-3">
                            <i class="fas fa-sliders-h text-sm text-blue-600"></i>
                        </span> 
                        Kategori
                    </h3>
                    
                    <form action="{{ route('projects.index') }}" method="GET" id="categoryForm">
                        <input type="hidden" name="search" value="{{ request('search') }}">
                        <input type="hidden" name="skill" value="{{ request('skill') }}">

                        <div class="space-y-2">
                            @php
                                $categories = ['Semua', 'Landing Page', 'Web Application', 'E-Commerce', 'Mobile App'];
                            @endphp

                            @foreach($categories as $cat)
                            <label class="group flex items-center justify-between p-4 rounded-2xl cursor-pointer transition-all border border-transparent {{ (request('category', 'Semua') == $cat || (request('category') == '' && $cat == 'Semua')) ? 'bg-blue-600 text-white shadow-lg shadow-blue-200 dark:shadow-none' : 'hover:bg-blue-50 dark:hover:bg-slate-800 text-slate-500 dark:text-slate-400' }}">
                                <div class="flex items-center gap-3">
                                    <input type="radio" name="category" value="{{ $cat == 'Semua' ? '' : $cat }}" 
                                           onchange="this.form.submit()" 
                                           class="hidden" 
                                           {{ (request('category') == $cat || (request('category') == '' && $cat == 'Semua')) ? 'checked' : '' }}>
                                    <span class="text-sm font-black">{{ $cat }}</span>
                                </div>
                                <i class="fas fa-arrow-right text-[10px] {{ (request('category', 'Semua') == $cat) ? 'opacity-100' : 'opacity-0' }} group-hover:opacity-100 transition-all"></i>
                            </label>
                            @endforeach
                        </div>
                    </form>

                    {{-- Card CTA --}}
                    <div class="mt-10 pt-8 border-t border-slate-100 dark:border-slate-800">
                        <div class="bg-gradient-to-br from-blue-700 to-blue-900 p-6 rounded-[1.5rem] text-white shadow-xl">
                            <p class="text-sm font-bold leading-relaxed mb-4">
                                Punya ide proyek web sendiri?
                            </p>
                            <a href="{{ route('projects.create') }}" class="flex items-center justify-center w-full bg-white/10 hover:bg-white/20 py-3 rounded-xl text-xs font-black uppercase tracking-wider transition-all border border-white/20">
                                Rekrut Tim <i class="fas fa-plus-circle ml-2"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </aside>

            {{-- Projects List --}}
            <main class="w-full lg:w-3/4">
                {{-- Header List --}}
                <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center mb-10 px-2 gap-4">
                    <div>
                        <h2 class="text-2xl font-black text-slate-900 dark:text-white tracking-tight">Eksplorasi Proyek</h2>
                        <p class="text-sm text-slate-400 font-medium">Ditemukan <span class="text-blue-600 font-bold">{{ $projects->total() }} unit</span> karya mahasiswa</p>
                    </div>
                    
                    <div class="flex items-center space-x-3 bg-white dark:bg-slate-900 px-5 py-3 rounded-2xl border border-slate-100 dark:border-slate-800 shadow-sm">
                        <span class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Urutkan:</span>
                        <select class="text-xs font-black text-slate-900 dark:text-slate-200 bg-transparent border-none focus:ring-0 cursor-pointer">
                            <option class="dark:bg-slate-900">Terbaru</option>
                            <option class="dark:bg-slate-900"> Paling Relevan</option>
                        </select>
                    </div>
                </div>

                @if($projects->isEmpty())
                    <div class="bg-white dark:bg-slate-900 rounded-[3rem] p-24 text-center border-2 border-dashed border-slate-100 dark:border-slate-800">
                        <div class="w-24 h-24 bg-blue-50 dark:bg-blue-900/20 rounded-full flex items-center justify-center mx-auto mb-8">
                            <i class="fas fa-search text-3xl text-blue-300 dark:text-blue-700"></i>
                        </div>
                        <h3 class="text-xl font-black text-slate-900 dark:text-white mb-2">Proyek Tidak Ditemukan</h3>
                        <p class="text-slate-400 font-medium max-w-xs mx-auto">Coba gunakan kata kunci lain atau ubah filter kategori pencarianmu.</p>
                    </div>
                @else
                    <div class="grid grid-cols-1 gap-6">
                        @foreach($projects as $project)
                        <div class="group bg-white dark:bg-slate-900 rounded-[2.5rem] border border-slate-100 dark:border-slate-800 p-8 hover:border-blue-500/40 hover:shadow-2xl hover:shadow-blue-200/30 dark:hover:shadow-none transition-all duration-500 relative overflow-hidden">
                            {{-- Match Badge --}}
                            <div class="absolute top-0 right-0">
                                <div class="bg-blue-600 text-white text-[10px] font-black px-5 py-2.5 rounded-bl-[1.5rem] shadow-lg shadow-blue-500/20 uppercase tracking-widest">
                                    {{ rand(85, 99) }}% MATCH
                                </div>
                            </div>

                            <div class="flex flex-col md:flex-row gap-8 items-start">
                                <div class="w-20 h-20 bg-slate-50 dark:bg-slate-800 rounded-[1.5rem] flex items-center justify-center flex-shrink-0 group-hover:bg-blue-600 group-hover:scale-110 transition-all duration-500 shadow-inner">
                                    <i class="fas fa-laptop-code text-3xl text-slate-400 dark:text-slate-500 group-hover:text-white transition-colors"></i>
                                </div>

                                <div class="flex-1 w-full">
                                    <div class="flex items-center gap-3 mb-3">
                                        <span class="text-[9px] bg-blue-100 dark:bg-blue-900/40 text-blue-600 dark:text-blue-400 px-3 py-1.5 rounded-full font-black uppercase tracking-widest">
                                            {{ $project->category }}
                                        </span>
                                        <span class="text-xs text-slate-300 dark:text-slate-700 font-medium">|</span>
                                        <span class="text-xs text-slate-400 dark:text-slate-500 font-bold italic">Oleh {{ $project->owner->name }}</span>
                                    </div>
                                    
                                    <h3 class="text-2xl font-black text-slate-900 dark:text-white group-hover:text-blue-600 transition-colors mb-4 tracking-tight leading-snug">
                                        {{ $project->title }}
                                    </h3>
                                    
                                    <p class="text-slate-500 dark:text-slate-400 text-sm line-clamp-2 mb-8 leading-relaxed font-medium">
                                        {{ $project->description }}
                                    </p>

                                    <div class="flex flex-wrap items-center justify-between gap-6 pt-8 border-t border-slate-50 dark:border-slate-800/50">
                                        <div class="flex flex-wrap gap-2">
                                            @foreach($project->skills->take(4) as $skill)
                                                <span class="text-[10px] bg-slate-50 dark:bg-slate-800 text-slate-500 dark:text-slate-400 px-4 py-2 rounded-xl border border-slate-100 dark:border-slate-700 font-black uppercase tracking-tighter group-hover:border-blue-100 dark:group-hover:border-slate-600 transition-all">
                                                    {{ $skill->name }}
                                                </span>
                                            @endforeach
                                        </div>

                                        <div class="flex items-center gap-8 ml-auto">
                                            <div class="hidden sm:block text-right">
                                                <p class="text-[9px] text-slate-400 uppercase font-black tracking-[0.2em] mb-1">Status Slot</p>
                                                <div class="flex items-center font-black text-slate-900 dark:text-white">
                                                    <span class="w-2 h-2 rounded-full bg-green-500 animate-pulse mr-2"></span>
                                                    <span class="text-lg">{{ $project->max_members - ($project->accepted_members_count ?? $project->acceptedMembers()->count()) }}</span>
                                                    <span class="text-slate-300 dark:text-slate-700 mx-1.5 font-light">/</span>
                                                    <span class="text-slate-400">{{ $project->max_members }}</span>
                                                </div>
                                            </div>
                                            <a href="{{ route('projects.detail', $project->id) }}" class="bg-blue-600 text-white px-10 py-4 rounded-[1.2rem] text-xs font-black uppercase tracking-widest hover:bg-blue-700 transition-all shadow-xl shadow-blue-500/20 active:scale-95">
                                                Detail
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div> 
                        @endforeach
                    </div>

                    <div class="mt-16 flex justify-center">
                        {{ $projects->appends(request()->query())->links() }}
                    </div>
                @endif
            </main>
        </div>
    </div>
</div>

<style>
    .line-clamp-2 {
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }
</style>
@endsection