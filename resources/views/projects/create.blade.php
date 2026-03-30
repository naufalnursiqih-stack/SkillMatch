@extends('layout')

@section('title', 'Buat Project - SkillMatch')

@section('content')
<div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
    
    <div class="mb-6">
        <h1 class="text-3xl font-bold text-gray-800">
            <i class="fas fa-plus-circle mr-2"></i>Buat Project Baru
        </h1>
        <p class="text-gray-600 mt-2">Buat project dan temukan anggota tim yang sesuai dengan skill yang dibutuhkan</p>
    </div>

    <div class="bg-white rounded-lg shadow-lg p-8">
        <form action="{{ route('projects.store') }}" method="POST">
            @csrf
            
            <!-- Title -->
            <div class="mb-6">
                <label class="block text-gray-700 text-sm font-semibold mb-2">
                    <i class="fas fa-heading mr-2"></i>Judul Project *
                </label>
                <input type="text" name="title" value="{{ old('title') }}" required
                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-600"
                    placeholder="Contoh: Aplikasi E-Commerce Toko Online">
                @error('title')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Category -->
            <div class="mb-6">
                <label class="block text-gray-700 text-sm font-semibold mb-2">
                    <i class="fas fa-tag mr-2"></i>Kategori *
                </label>
                <select name="category" required
                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-600">
                    <option value="">Pilih Kategori</option>
                    <option value="Web Development" {{ old('category') == 'Web Development' ? 'selected' : '' }}>Web Development</option>
                    <option value="Mobile App" {{ old('category') == 'Mobile App' ? 'selected' : '' }}>Mobile App</option>
                    <option value="Data Science" {{ old('category') == 'Data Science' ? 'selected' : '' }}>Data Science</option>
                    <option value="UI/UX Design" {{ old('category') == 'UI/UX Design' ? 'selected' : '' }}>UI/UX Design</option>
                    <option value="Game Development" {{ old('category') == 'Game Development' ? 'selected' : '' }}>Game Development</option>
                    <option value="IoT" {{ old('category') == 'IoT' ? 'selected' : '' }}>IoT</option>
                    <option value="Other" {{ old('category') == 'Other' ? 'selected' : '' }}>Lainnya</option>
                </select>
                @error('category')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Description -->
            <div class="mb-6">
                <label class="block text-gray-700 text-sm font-semibold mb-2">
                    <i class="fas fa-align-left mr-2"></i>Deskripsi Project *
                </label>
                <textarea name="description" rows="6" required
                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-600"
                    placeholder="Jelaskan detail project kamu, tujuan, fitur yang akan dibuat, dll.">{{ old('description') }}</textarea>
                @error('description')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Deadline & Max Members -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                <div>
                    <label class="block text-gray-700 text-sm font-semibold mb-2">
                        <i class="fas fa-calendar-alt mr-2"></i>Deadline *
                    </label>
                    <input type="date" name="deadline" value="{{ old('deadline') }}" required
                        min="{{ date('Y-m-d', strtotime('+1 day')) }}"
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-600">
                    @error('deadline')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-gray-700 text-sm font-semibold mb-2">
                        <i class="fas fa-users mr-2"></i>Maksimal Anggota *
                    </label>
                    <input type="number" name="max_members" value="{{ old('max_members', 5) }}" required
                        min="1" max="20"
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-600">
                    @error('max_members')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <!-- Required Skills -->
            <div class="mb-6">
                <label class="block text-gray-700 text-sm font-semibold mb-3">
                    <i class="fas fa-star mr-2 text-yellow-500"></i>Skill yang Dibutuhkan *
                </label>
                <p class="text-gray-600 text-sm mb-4">
                    Pilih skill yang dibutuhkan untuk project ini. Sistem akan merekomendasikan project kamu kepada mahasiswa dengan skill yang sesuai.
                </p>
                
                @error('skills')
                <p class="text-red-500 text-sm mb-2">{{ $message }}</p>
                @enderror

                @php
                    $categories = $skills->groupBy('category');
                @endphp

                @if($categories->isEmpty())
                    <div class="bg-red-100 border-l-4 border-red-500 p-4">
                        <p class="text-red-700">Data skill kosong di database. Jalankan SkillSeeder!</p>
                    </div>
                @else
                    @foreach($categories as $category => $categorySkills)
                    <div class="mb-5 bg-gray-50 p-4 rounded-lg">
                        <h3 class="font-semibold text-gray-700 mb-3">{{ $category }}</h3>
                        <div class="grid grid-cols-2 md:grid-cols-3 gap-3">
                            @foreach($categorySkills as $skill)
                            <label class="flex items-center space-x-2 cursor-pointer hover:bg-white p-2 rounded">
                                <input type="checkbox" name="skills[]" value="{{ $skill->id }}"
                                    {{ is_array(old('skills')) && in_array($skill->id, old('skills')) ? 'checked' : '' }}
                                    class="w-4 h-4 text-purple-600 border-gray-300 rounded focus:ring-purple-500">
                                <span class="text-sm text-gray-700">{{ $skill->name }}</span>
                            </label>
                            @endforeach
                        </div>
                    </div>
                    @endforeach
                @endif

            <!-- Submit Buttons -->
            <div class="flex items-center justify-between pt-6 border-t">
                <a href="{{ route('dashboard') }}" class="text-gray-600 hover:text-gray-800">
                    <i class="fas fa-arrow-left mr-2"></i>Kembali
                </a>
                <button type="submit" class="bg-purple-600 text-white px-8 py-3 rounded-lg hover:bg-purple-700 transition font-semibold">
                    <i class="fas fa-check mr-2"></i>Buat Project
                </button>
            </div>
        </form>
    </div>

    <!-- Tips -->
    <div class="mt-6 bg-blue-50 border-l-4 border-blue-400 p-4 rounded">
        <div class="flex">
            <div class="flex-shrink-0">
                <i class="fas fa-lightbulb text-blue-400 text-xl"></i>
            </div>
            <div class="ml-3">
                <h3 class="text-sm font-semibold text-blue-800 mb-1">Tips membuat project yang menarik:</h3>
                <ul class="text-sm text-blue-700 list-disc list-inside">
                    <li>Jelaskan tujuan dan manfaat project dengan jelas</li>
                    <li>Sebutkan fitur-fitur utama yang akan dibuat</li>
                    <li>Tentukan skill yang benar-benar dibutuhkan</li>
                    <li>Berikan deadline yang realistis</li>
                </ul>
            </div>
        </div>
    </div>

</div>
@endsection
