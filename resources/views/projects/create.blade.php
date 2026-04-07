@extends('layout')

@section('title', 'Buat Project - SkillMatch')

@section('content')
<style>
    /* Custom style untuk checkbox agar lebih premium */
    input[type="checkbox"]:checked + span {
        color: #2563eb;
    }
    
    /* Support Dark Mode Transitions */
    .dark .bg-slate-50 { background-color: #1e293b; }
    .dark .bg-white { background-color: #0f172a; border-color: #1e293b; }
</style>

<div class="bg-[#F9FAFB] dark:bg-slate-950 min-h-screen py-12 transition-colors duration-300">
    <div class="max-w-4xl mx-auto px-6 lg:px-8">
        
        {{-- Header Section --}}
        <div class="mb-10 text-center md:text-left">
            <h1 class="text-4xl font-black text-slate-900 dark:text-white tracking-tight flex items-center justify-center md:justify-start">
                <span class="bg-blue-600 text-white w-12 h-12 rounded-2xl flex items-center justify-center mr-4 shadow-lg shadow-blue-500/20">
                    <i class="fas fa-plus text-xl"></i>
                </span>
                Buat Project Baru
            </h1>
            <p class="text-slate-500 dark:text-slate-400 mt-3 font-medium ml-0 md:ml-16">Rancang visi Anda dan temukan kolaborator terbaik dari seluruh fakultas.</p>
        </div>

        {{-- Form Container --}}
        <div class="bg-white dark:bg-slate-900 rounded-[2.5rem] border border-gray-100 dark:border-slate-800 shadow-xl shadow-slate-200/50 dark:shadow-none overflow-hidden transition-all">
            <form action="{{ route('projects.store') }}" method="POST" class="p-8 md:p-12">
                @csrf
                
                {{-- Input Judul --}}
                <div class="grid grid-cols-1 md:grid-cols-2 gap-8 mb-10">
                    <div class="md:col-span-2">
                        <label class="block text-slate-800 dark:text-slate-200 text-xs font-black uppercase tracking-widest mb-3 ml-1">
                            Judul Project <span class="text-blue-600">*</span>
                        </label>
                        <input type="text" name="title" value="{{ old('title') }}" required
                            class="w-full px-5 py-4 bg-slate-50 dark:bg-slate-800 border-none rounded-2xl focus:ring-2 focus:ring-blue-600 dark:text-white transition-all font-medium placeholder:text-slate-300 dark:placeholder:text-slate-600"
                            placeholder="Misal: Redesain Sistem Akademik Terintegrasi">
                        @error('title')
                            <p class="text-red-500 text-[10px] font-bold mt-2 ml-1 italic">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Kategori --}}
                    <div>
                        <label class="block text-slate-800 dark:text-slate-200 text-xs font-black uppercase tracking-widest mb-3 ml-1">
                            Kategori Utama <span class="text-blue-600">*</span>
                        </label>
                        <div class="relative">
                            <select name="category" required
                                class="w-full px-5 py-4 bg-slate-50 dark:bg-slate-800 border-none rounded-2xl focus:ring-2 focus:ring-blue-600 appearance-none transition-all font-medium text-slate-700 dark:text-slate-300 cursor-pointer">
                                <option value="">Pilih Sektor</option>
                                <option value="Web Development" {{ old('category') == 'Web Development' ? 'selected' : '' }}>Web Development</option>
                                <option value="Mobile App" {{ old('category') == 'Mobile App' ? 'selected' : '' }}>Mobile App</option>
                                <option value="Data Science" {{ old('category') == 'Data Science' ? 'selected' : '' }}>Data Science</option>
                                <option value="UI/UX Design" {{ old('category') == 'UI/UX Design' ? 'selected' : '' }}>UI/UX Design</option>
                                <option value="IoT" {{ old('category') == 'IoT' ? 'selected' : '' }}>Internet of Things</option>
                                <option value="Other" {{ old('category') == 'Other' ? 'selected' : '' }}>Lainnya</option>
                            </select>
                            <div class="absolute inset-y-0 right-5 flex items-center pointer-events-none text-slate-400">
                                <i class="fas fa-chevron-down text-xs"></i>
                            </div>
                        </div>
                    </div>

                    {{-- Kuota --}}
                    <div>
                        <label class="block text-slate-800 dark:text-slate-200 text-xs font-black uppercase tracking-widest mb-3 ml-1">
                            Kuota Anggota <span class="text-blue-600">*</span>
                        </label>
                        <div class="relative">
                            <input type="number" name="max_members" value="{{ old('max_members', 5) }}" required min="1" max="20"
                                class="w-full px-5 py-4 bg-slate-50 dark:bg-slate-800 border-none rounded-2xl focus:ring-2 focus:ring-blue-600 transition-all font-bold text-slate-700 dark:text-slate-300">
                            <div class="absolute inset-y-0 right-5 flex items-center pointer-events-none text-slate-400 font-bold text-[10px]">ORANG</div>
                        </div>
                    </div>
                </div>

                {{-- Deskripsi --}}
                <div class="mb-10">
                    <label class="block text-slate-800 dark:text-slate-200 text-xs font-black uppercase tracking-widest mb-3 ml-1">
                        Narasi & Tujuan Project <span class="text-blue-600">*</span>
                    </label>
                    <textarea name="description" rows="5" required
                        class="w-full px-5 py-4 bg-slate-50 dark:bg-slate-800 border-none rounded-2xl focus:ring-2 focus:ring-blue-600 dark:text-white transition-all font-medium placeholder:text-slate-300 dark:placeholder:text-slate-600 leading-relaxed"
                        placeholder="Ceritakan apa yang ingin Anda bangun, masalah yang ingin diselesaikan, dan teknologi yang akan digunakan...">{{ old('description') }}</textarea>
                </div>

                {{-- Deadline --}}
                <div class="mb-12 max-w-xs">
                    <label class="block text-slate-800 dark:text-slate-200 text-xs font-black uppercase tracking-widest mb-3 ml-1">
                        Batas Waktu Pendaftaran <span class="text-blue-600">*</span>
                    </label>
                    <input type="date" name="deadline" value="{{ old('deadline') }}" required
                        min="{{ date('Y-m-d', strtotime('+1 day')) }}"
                        class="w-full px-5 py-4 bg-slate-50 dark:bg-slate-800 border-none rounded-2xl focus:ring-2 focus:ring-blue-600 transition-all font-bold text-blue-600 dark:text-blue-400 cursor-pointer">
                </div>

                {{-- Skills Selection --}}
                <div class="mb-12 border-t border-slate-50 dark:border-slate-800 pt-10">
                    <div class="flex flex-col md:flex-row md:items-center justify-between mb-8 gap-4">
                        <div>
                            <h3 class="text-xl font-black text-slate-900 dark:text-white tracking-tight">Kebutuhan Spesialisasi</h3>
                            <p class="text-slate-400 text-xs mt-1 font-bold italic underline decoration-blue-500/30">Pilih skill yang relevan untuk algoritma matching.</p>
                        </div>
                    </div>

                    @php $categories = $skills->groupBy('category'); @endphp

                    @if($categories->isEmpty())
                        <div class="bg-red-50 dark:bg-red-900/20 text-red-500 p-6 rounded-2xl font-bold text-center border border-red-100 dark:border-red-900/30 italic">
                            <i class="fas fa-exclamation-triangle mr-2"></i> Database skill belum siap. Silakan hubungi admin.
                        </div>
                    @else
                        <div class="space-y-8">
                            @foreach($categories as $category => $categorySkills)
                            <div>
                                <h4 class="text-[10px] font-black text-blue-600 dark:text-blue-400 uppercase tracking-widest mb-4 flex items-center">
                                    <span class="w-1.5 h-1.5 bg-blue-600 rounded-full mr-2"></span> {{ $category }}
                                </h4>
                                <div class="grid grid-cols-2 md:grid-cols-4 gap-3">
                                    @foreach($categorySkills as $skill)
                                    <label class="group relative flex items-center p-3 rounded-xl border border-slate-100 dark:border-slate-800 hover:border-blue-500 hover:bg-blue-50 dark:hover:bg-blue-900/20 transition-all cursor-pointer">
                                        <input type="checkbox" name="skills[]" value="{{ $skill->id }}"
                                            {{ is_array(old('skills')) && in_array($skill->id, old('skills')) ? 'checked' : '' }}
                                            class="w-4 h-4 text-blue-600 border-slate-300 dark:border-slate-700 rounded focus:ring-blue-500 transition-colors bg-white dark:bg-slate-800">
                                        <span class="ml-3 text-xs font-bold text-slate-600 dark:text-slate-400 group-hover:text-blue-700 dark:group-hover:text-blue-300 transition-colors">{{ $skill->name }}</span>
                                    </label>
                                    @endforeach
                                </div>
                            </div>
                            @endforeach
                        </div>
                    @endif
                </div>

                {{-- Action Buttons --}}
                <div class="flex flex-col md:flex-row items-center justify-between gap-6 pt-10 border-t border-slate-50 dark:border-slate-800">
                    <a href="{{ route('dashboard') }}" class="text-slate-400 hover:text-slate-900 dark:hover:text-white font-black text-xs uppercase tracking-widest transition-colors flex items-center group">
                        <i class="fas fa-arrow-left mr-3 group-hover:-translate-x-1 transition-transform"></i> Kembali ke Dashboard
                    </a>
                    <button type="submit" class="w-full md:w-auto bg-slate-900 dark:bg-blue-600 text-white px-12 py-4 rounded-2xl font-black text-xs uppercase tracking-[0.2em] hover:bg-blue-600 dark:hover:bg-blue-700 transition-all shadow-xl shadow-slate-200 dark:shadow-none hover:shadow-blue-200">
                        Publikasi Project <i class="fas fa-paper-plane ml-3"></i>
                    </button>
                </div>
            </form>
        </div>

        {{-- Footer Tips Card --}}
        <div class="mt-12 bg-white dark:bg-slate-900 rounded-3xl border border-blue-100 dark:border-slate-800 p-8 flex items-start shadow-sm">
            <div class="w-12 h-12 bg-blue-50 dark:bg-blue-900/30 rounded-2xl flex items-center justify-center flex-shrink-0 text-blue-600 dark:text-blue-400 shadow-inner">
                <i class="fas fa-lightbulb"></i>
            </div>
            <div class="ml-6">
                <h4 class="text-slate-900 dark:text-white font-black text-sm mb-3">Tips Rekrutmen Berhasil:</h4>
                <ul class="grid grid-cols-1 md:grid-cols-2 gap-x-10 gap-y-2">
                    <li class="text-slate-500 dark:text-slate-400 text-xs font-medium flex items-center leading-relaxed">
                        <i class="fas fa-check text-blue-500 mr-2 text-[10px]"></i> Deskripsikan tantangan teknis dengan jujur.
                    </li>
                    <li class="text-slate-500 dark:text-slate-400 text-xs font-medium flex items-center leading-relaxed">
                        <i class="fas fa-check text-blue-500 mr-2 text-[10px]"></i> Pilih maksimal 5-7 skill inti agar lebih fokus.
                    </li>
                    <li class="text-slate-500 dark:text-slate-400 text-xs font-medium flex items-center leading-relaxed">
                        <i class="fas fa-check text-blue-500 mr-2 text-[10px]"></i> Tambahkan link referensi jika ada.
                    </li>
                    <li class="text-slate-500 dark:text-slate-400 text-xs font-medium flex items-center leading-relaxed">
                        <i class="fas fa-check text-blue-500 mr-2 text-[10px]"></i> Berikan waktu pendaftaran minimal 1 minggu.
                    </li>
                </ul>
            </div>
        </div>

    </div>
</div>
@endsection