@extends('layout')

@section('title', 'SkillMatch - Temukan Project & Tim Impianmu')

@section('content')

{{-- Hero Section --}}
<section class="bg-white dark:bg-slate-950 py-20 lg:py-32 border-b border-slate-100 dark:border-slate-900 transition-colors duration-300">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-16 items-center">
            <div class="text-center lg:text-left">
                <p class="text-lg text-blue-600 dark:text-blue-400 font-bold mb-3 tracking-wide">
                    #PlatformMahasiswaBerprestasi
                </p>
                <h1 class="text-5xl md:text-6xl lg:text-7xl font-extrabold text-slate-900 dark:text-white mb-6 leading-tight">
                    Bangun Karir Mahasiswa dengan <span class="text-blue-700 dark:text-blue-500">Project Nyata</span>
                </h1>
                <p class="text-xl text-slate-600 dark:text-slate-400 mb-10 max-w-2xl lg:max-w-none">
                    Temukan proyek kolaborasi yang sesuai dengan minat dan keahlianmu, atau rekrut tim terbaik untuk mewujudkan ide inovatifmu.
                </p>
                
                <div class="flex flex-col sm:flex-row gap-4 justify-center lg:justify-start">
                    <a href="{{ route('register') }}" class="bg-blue-700 dark:bg-blue-600 text-white px-8 py-4 rounded-2xl text-lg font-black hover:bg-blue-800 dark:hover:bg-blue-700 transition-all shadow-xl shadow-blue-200 dark:shadow-none flex items-center justify-center group">
                        <i class="fas fa-user-plus mr-3 group-hover:scale-110 transition-transform"></i>Gabung Sekarang
                    </a>
                    <a href="#features" class="bg-white dark:bg-slate-900 text-blue-700 dark:text-blue-400 border border-blue-200 dark:border-slate-800 px-8 py-4 rounded-2xl text-lg font-black hover:bg-blue-50 dark:hover:bg-slate-800 transition-all flex items-center justify-center">
                        <i class="fas fa-briefcase mr-3"></i>Cari Proyek
                    </a>
                </div>
            </div>
            
            <div class="hidden lg:block relative">
                <div class="relative w-full h-[500px] rounded-[3rem] overflow-hidden shadow-2xl bg-slate-100 dark:bg-slate-800 border border-slate-200 dark:border-slate-700">
                    <img src="{{ asset('images/foto kantor.jpg') }}" 
                         alt="Ilustrasi Kolaborasi Tim" 
                         class="w-full h-full object-cover">
                    
                    {{-- Floating Project Card --}}
                    <div class="absolute bottom-10 left-10 bg-white dark:bg-slate-900 p-6 rounded-[2rem] shadow-2xl border border-slate-100 dark:border-slate-800 max-w-xs transform hover:-translate-y-2 transition-transform duration-500">
                        <p class="text-[10px] font-black text-blue-600 uppercase tracking-widest mb-2">Project Terbaru</p>
                        <h3 class="text-lg font-black text-slate-800 dark:text-white mb-3">Pengembangan Web E-Commerce</h3>
                        <div class="flex flex-wrap gap-2">
                            <span class="bg-blue-50 dark:bg-blue-900/30 text-blue-700 dark:text-blue-400 text-[10px] font-bold px-3 py-1 rounded-full uppercase">Frontend</span>
                            <span class="bg-indigo-50 dark:bg-indigo-900/30 text-indigo-700 dark:text-indigo-400 text-[10px] font-bold px-3 py-1 rounded-full uppercase">UI/UX</span>
                        </div>
                    </div>

                    {{-- Floating User Card --}}
                    <div class="absolute top-10 right-10 bg-white dark:bg-slate-900 p-4 rounded-2xl shadow-2xl border border-slate-100 dark:border-slate-800 flex items-center gap-4 transform hover:scale-105 transition-transform duration-500">
                        <div class="relative">
                            <img src="{{ asset('images/orang.jpg') }}" alt="Profil" class="w-12 h-12 rounded-xl object-cover">
                            <div class="absolute -top-1 -right-1 w-3 h-3 bg-green-500 border-2 border-white dark:border-slate-900 rounded-full"></div>
                        </div>
                        <div>
                            <p class="font-black text-slate-800 dark:text-white text-sm">Joko Dwi</p>
                            <p class="text-[10px] font-bold text-slate-400 uppercase tracking-tight">Fullstack Developer</p>
                        </div>
                    </div>
                </div>
                {{-- Decorative element --}}
                <div class="absolute -z-10 -bottom-6 -right-6 w-full h-full border-2 border-blue-600/20 rounded-[3rem]"></div>
            </div>
        </div>
    </div>
</section>

{{-- Stats Section --}}
<section class="bg-slate-50 dark:bg-slate-900/50 py-16 border-b border-slate-100 dark:border-slate-800 transition-colors">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-8">
            <div class="text-center group">
                <p class="text-5xl font-black text-blue-700 dark:text-blue-500 mb-2 group-hover:scale-110 transition-transform">5.000+</p>
                <p class="text-xs font-black text-slate-500 dark:text-slate-400 uppercase tracking-widest">Mahasiswa Terdaftar</p>
            </div>
            <div class="text-center group">
                <p class="text-5xl font-black text-blue-700 dark:text-blue-500 mb-2 group-hover:scale-110 transition-transform">1.200+</p>
                <p class="text-xs font-black text-slate-500 dark:text-slate-400 uppercase tracking-widest">Proyek Aktif</p>
            </div>
            <div class="text-center group">
                <p class="text-5xl font-black text-blue-700 dark:text-blue-500 mb-2 group-hover:scale-110 transition-transform">800+</p>
                <p class="text-xs font-black text-slate-500 dark:text-slate-400 uppercase tracking-widest">Kolaborasi Selesai</p>
            </div>
            <div class="text-center group">
                <p class="text-5xl font-black text-blue-700 dark:text-blue-500 mb-2 group-hover:scale-110 transition-transform">97%</p>
                <p class="text-xs font-black text-slate-500 dark:text-slate-400 uppercase tracking-widest">Tingkat Kepuasan</p>
            </div>
        </div>
    </div>
</section>

{{-- Features Section --}}
<section id="features" class="py-24 bg-white dark:bg-slate-950 transition-colors">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-20">
            <h2 class="text-4xl md:text-5xl font-black text-slate-900 dark:text-white mb-6 tracking-tight">
                Mengapa SkillMatch Terbaik?
            </h2>
            <div class="w-24 h-1.5 bg-blue-600 mx-auto rounded-full mb-8"></div>
            <p class="text-xl text-slate-600 dark:text-slate-400 max-w-3xl mx-auto font-medium">
                Kami menghubungkan potensi mahasiswa dengan peluang industri melalui fitur-fitur inovatif yang dirancang khusus.
            </p>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            @php
                $features = [
                    ['icon' => 'fas fa-search', 'title' => 'Pencarian Cerdas', 'desc' => 'Temukan proyek atau talent dengan filter detail dan rekomendasi cerdas.'],
                    ['icon' => 'fas fa-handshake', 'title' => 'Kolaborasi Efisien', 'desc' => 'Alat komunikasi dan manajemen proyek terintegrasi untuk tim.'],
                    ['icon' => 'fas fa-award', 'title' => 'Pengembangan Skill', 'desc' => 'Dapatkan pengalaman dan bangun portofolio yang relevan untuk karirmu.'],
                    ['icon' => 'fas fa-chart-line', 'title' => 'Analitik Proyek', 'desc' => 'Pantau progres proyek dan kontribusi anggota tim secara real-time.'],
                    ['icon' => 'fas fa-users-cog', 'title' => 'Manajemen Tim', 'desc' => 'Kelola anggota tim, peran, dan alokasi tugas dengan mudah.'],
                    ['icon' => 'fas fa-certificate', 'title' => 'Sertifikasi Digital', 'desc' => 'Dapatkan sertifikat resmi setelah menyelesaikan proyek di platform.']
                ];
            @endphp

            @foreach($features as $feature)
            <div class="group bg-slate-50 dark:bg-slate-900 rounded-[2rem] p-10 hover:bg-white dark:hover:bg-slate-800 hover:shadow-2xl hover:shadow-blue-500/10 transition-all duration-300 border border-transparent hover:border-blue-100 dark:hover:border-slate-700">
                <div class="w-16 h-16 bg-white dark:bg-slate-800 text-blue-600 dark:text-blue-400 rounded-2xl flex items-center justify-center mb-8 shadow-sm group-hover:bg-blue-600 group-hover:text-white transition-all duration-500">
                    <i class="{{ $feature['icon'] }} text-2xl"></i>
                </div>
                <h3 class="text-xl font-black text-slate-900 dark:text-white mb-4">{{ $feature['title'] }}</h3>
                <p class="text-slate-500 dark:text-slate-400 leading-relaxed font-medium text-sm">{{ $feature['desc'] }}</p>
            </div>
            @endforeach
        </div>
    </div>
</section>

{{-- For Students Section --}}
<section class="py-24 bg-slate-50 dark:bg-slate-900/30 border-y border-slate-100 dark:border-slate-800 transition-colors">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-20 items-center">
            <div class="relative group">
                <div class="rounded-[3rem] overflow-hidden shadow-2xl border-4 border-white dark:border-slate-800">
                    <img src="{{ asset('images/mahasiswa belajar.jpg') }}" alt="Mahasiswa" class="w-full h-[450px] object-cover">
                </div>
                <div class="absolute -bottom-6 -right-6 bg-blue-700 text-white p-8 rounded-[2rem] shadow-xl">
                    <i class="fas fa-lightbulb text-3xl mb-3"></i>
                    <p class="font-black uppercase tracking-widest text-xs">Ide Brilian Dimulai Di Sini</p>
                </div>
            </div>
            
            <div class="text-center lg:text-left">
                <h2 class="text-4xl font-black text-slate-900 dark:text-white mb-8 leading-tight">
                    Untuk Mahasiswa: <br>
                    <span class="text-blue-700 dark:text-blue-500 italic">Temukan Proyek Impianmu!</span>
                </h2>
                <div class="space-y-6 mb-12">
                    @foreach(['Akses ribuan proyek dari berbagai industri.', 'Cocokkan skillmu dengan algoritma matching kami.', 'Dapatkan pengalaman kerja nyata sebelum lulus.', 'Perluas jaringan profesional dengan mentor.'] as $item)
                    <div class="flex items-start gap-4">
                        <div class="w-6 h-6 bg-blue-100 dark:bg-blue-900/40 rounded-full flex items-center justify-center flex-shrink-0 mt-1">
                            <i class="fas fa-check text-blue-600 dark:text-blue-400 text-[10px]"></i>
                        </div>
                        <p class="text-slate-600 dark:text-slate-400 font-medium text-lg text-left">{{ $item }}</p>
                    </div>
                    @endforeach
                </div>
                <a href="{{ route('register') }}" class="inline-block bg-slate-900 dark:bg-blue-600 text-white px-10 py-4 rounded-2xl font-black text-sm uppercase tracking-widest hover:bg-blue-600 transition-all shadow-xl">
                    Mulai Berkarir Sekarang
                </a>
            </div>
        </div>
    </div>
</section>

{{-- Testimonials --}}
<section class="py-24 bg-white dark:bg-slate-950 transition-colors">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <h2 class="text-4xl font-black text-slate-900 dark:text-white mb-16 text-center tracking-tight">
            Apa Kata Mereka?
        </h2>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-10">
            @php
                $testimonials = [
                    ['name' => 'Andi Pratama', 'role' => 'Mahasiswa ITB', 'img' => 'cowo1.jpg', 'text' => 'SkillMatch benar-benar mengubah cara saya mencari proyek. Rekomendasinya sangat akurat!'],
                    ['name' => 'Budi Santoso', 'role' => 'Dosen UGM', 'img' => 'cowo2.jpg', 'text' => 'Platform ini membantu saya menemukan tim riset mahasiswa yang kompeten dengan sangat cepat.'],
                    ['name' => 'Citra Sari', 'role' => 'Mahasiswa UI', 'img' => 'cewe1.jpg', 'text' => 'Game-changer untuk kolaborasi mahasiswa. Saya menemukan talenta hebat untuk start-up saya.']
                ];
            @endphp

            @foreach($testimonials as $t)
            <div class="bg-slate-50 dark:bg-slate-900 p-8 rounded-[2.5rem] border border-slate-100 dark:border-slate-800 hover:-translate-y-2 transition-all duration-300">
                <div class="flex items-center gap-4 mb-6">
                    <img src="{{ asset('images/'.$t['img']) }}" alt="User" class="w-14 h-14 rounded-2xl object-cover shadow-md">
                    <div>
                        <h4 class="font-black text-slate-900 dark:text-white text-sm">{{ $t['name'] }}</h4>
                        <p class="text-[10px] font-bold text-blue-600 uppercase tracking-widest">{{ $t['role'] }}</p>
                    </div>
                </div>
                <p class="text-slate-600 dark:text-slate-400 italic text-sm leading-relaxed font-medium">"{{ $t['text'] }}"</p>
                <div class="mt-6 flex text-blue-500 text-[10px]">
                    <i class="fas fa-star mr-1"></i><i class="fas fa-star mr-1"></i><i class="fas fa-star mr-1"></i><i class="fas fa-star mr-1"></i><i class="fas fa-star"></i>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>

{{-- CTA Section --}}
<section class="py-24 px-4">
    <div class="max-w-5xl mx-auto bg-blue-700 dark:bg-blue-600 rounded-[3rem] p-12 md:p-20 text-center relative overflow-hidden shadow-2xl shadow-blue-500/20">
        {{-- Background Decoration --}}
        <div class="absolute top-0 right-0 -mr-20 -mt-20 w-64 h-64 bg-blue-600 dark:bg-blue-500 rounded-full opacity-50"></div>
        <div class="absolute bottom-0 left-0 -ml-20 -mb-20 w-48 h-48 bg-blue-800 dark:bg-blue-700 rounded-full opacity-50"></div>
        
        <div class="relative z-10">
            <h2 class="text-4xl md:text-5xl font-black text-white mb-8 tracking-tight">
                Jangan Lewatkan Kesempatan Ini!
            </h2>
            <p class="text-xl text-blue-100 mb-12 font-medium">
                Mulai perjalanan karirmu atau temukan tim impianmu hari ini.
            </p>
            
            <div class="flex flex-col sm:flex-row gap-6 justify-center">
                <a href="{{ route('register') }}" class="bg-white text-blue-700 px-12 py-5 rounded-2xl font-black text-sm uppercase tracking-widest hover:bg-slate-100 transition-all shadow-xl shadow-black/10">
                    Buat Akun Sekarang
                </a>
                <a href="{{ route('login') }}" class="border-2 border-white/30 text-white px-12 py-5 rounded-2xl font-black text-sm uppercase tracking-widest hover:bg-white/10 transition-all">
                    Sudah Punya Akun?
                </a>
            </div>
        </div>
    </div>
</section>

@endsection

@push('styles')
<style>
    /* Smooth Scroll */
    html {
        scroll-behavior: smooth;
    }
    
    /* Custom Selection Color */
    ::selection {
        background: #2563eb;
        color: white;
    }
</style>
@endpush