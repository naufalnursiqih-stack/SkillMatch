@extends('layout')

@section('title', 'SkillMatch - Temukan Project & Tim Impianmu')

@section('content')

<section class="bg-white py-20 lg:py-32 border-b border-slate-100">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-16 items-center">
            <div class="text-center lg:text-left">
                <p class="text-lg text-blue-600 font-semibold mb-3">
                    #PlatformMahasiswaBerprestasi
                </p>
                <h1 class="text-5xl md:text-6xl lg:text-7xl font-extrabold text-slate-900 mb-6 leading-tight">
                    Bangun Karir Mahasiswa dengan <span class="text-blue-700">Project Nyata</span>
                </h1>
                <p class="text-xl text-slate-600 mb-10 max-w-2xl lg:max-w-none">
                    Temukan proyek kolaborasi yang sesuai dengan minat dan keahlianmu, atau rekrut tim terbaik untuk mewujudkan ide inovatifmu.
                </p>
                
                <div class="flex flex-col sm:flex-row gap-4 justify-center lg:justify-start">
                    <a href="{{ route('register') }}" class="bg-blue-700 text-white px-8 py-4 rounded-xl text-lg font-bold hover:bg-blue-800 transition shadow-lg flex items-center justify-center">
                        <i class="fas fa-user-plus mr-3"></i>Gabung Sekarang
                    </a>
                    <a href="#explore-projects" class="bg-white text-blue-700 border border-blue-200 px-8 py-4 rounded-xl text-lg font-bold hover:bg-blue-50 transition flex items-center justify-center">
                        <i class="fas fa-briefcase mr-3"></i>Cari Proyek
                    </a>
                </div>
            </div>
            
            <div class="hidden lg:block">
                <div class="relative w-full h-96 rounded-3xl overflow-hidden shadow-2xl bg-slate-100 border border-slate-200">
                    {{-- Placeholder untuk Gambar Ilustrasi Utama --}}
                    <img src="{{ asset('images/foto kantor.jpg') }}" 
                         alt="Ilustrasi Kolaborasi Tim" 
                         class="w-full h-full object-cover">
                    
                    {{-- Overlay card - untuk detail project --}}
                    <div class="absolute bottom-6 left-6 bg-white p-5 rounded-2xl shadow-xl border border-slate-100 max-w-xs">
                        <p class="text-xs text-slate-500 mb-1">Project Terbaru</p>
                        <h3 class="text-lg font-semibold text-slate-800 mb-2">Pengembangan Web E-Commerce</h3>
                        <div class="flex flex-wrap gap-2 text-sm">
                            <span class="bg-green-100 text-green-700 px-3 py-1 rounded-full">Frontend</span>
                            <span class="bg-orange-100 text-orange-700 px-3 py-1 rounded-full">Backend</span>
                            <span class="bg-blue-100 text-blue-700 px-3 py-1 rounded-full">UI/UX</span>
                        </div>
                    </div>

                    {{-- Overlay card - untuk user profile --}}
                    <div class="absolute top-10 right-6 bg-white p-4 rounded-2xl shadow-xl border border-slate-100 flex items-center gap-3">
                        <img src="{{ asset('images/orang.jpg') }}"
                             alt="Profil Pengguna" 
                             class="w-12 h-12 rounded-full object-cover">
                        <div>
                            <p class="font-semibold text-slate-800">Joko Dwi</p>
                            <p class="text-sm text-slate-500">Fullstack Developer</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="bg-slate-50 py-12 border-b border-slate-100">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">
            <div class="text-center">
                <p class="text-5xl font-extrabold text-blue-700 mb-2">5.000+</p>
                <p class="text-lg text-slate-700 font-medium">Mahasiswa Terdaftar</p>
            </div>
            <div class="text-center">
                <p class="text-5xl font-extrabold text-blue-700 mb-2">1.200+</p>
                <p class="text-lg text-slate-700 font-medium">Proyek Aktif</p>
            </div>
            <div class="text-center">
                <p class="text-5xl font-extrabold text-blue-700 mb-2">800+</p>
                <p class="text-lg text-slate-700 font-medium">Kolaborasi Selesai</p>
            </div>
            <div class="text-center">
                <p class="text-5xl font-extrabold text-blue-700 mb-2">97%</p>
                <p class="text-lg text-slate-700 font-medium">Tingkat Kepuasan</p>
            </div>
        </div>
    </div>
</section>

<section id="features" class="py-20 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16">
            <h2 class="text-4xl md:text-5xl font-extrabold text-slate-900 mb-4">
                Mengapa SkillMatch Adalah Pilihan Terbaik?
            </h2>
            <p class="text-xl text-slate-600 max-w-3xl mx-auto">
                Kami menghubungkan potensi mahasiswa dengan peluang industri melalui fitur-fitur inovatif.
            </p>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-10">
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
            <div class="bg-slate-50 rounded-2xl p-8 hover:shadow-lg transition-shadow duration-300 border border-slate-100">
                <div class="w-16 h-16 bg-blue-100 text-blue-700 rounded-full flex items-center justify-center mb-6">
                    <i class="{{ $feature['icon'] }} text-3xl"></i>
                </div>
                <h3 class="text-xl font-bold text-slate-900 mb-3">{{ $feature['title'] }}</h3>
                <p class="text-slate-600 leading-relaxed">{{ $feature['desc'] }}</p>
            </div>
            @endforeach
        </div>
    </div>
</section>

<section class="py-20 bg-slate-50 border-t border-slate-100">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-16 items-center">
            <div class="order-2 lg:order-1 relative w-full h-80 lg:h-96 rounded-3xl overflow-hidden shadow-xl bg-slate-100 border border-slate-200">
                <img src="{{ asset('images/mahasiswa belajar.jpg') }}"
                     alt="Mahasiswa mencari proyek" 
                     class="w-full h-full object-cover">
                <div class="absolute top-6 right-6 bg-white p-4 rounded-xl shadow-lg border border-slate-100 flex items-center gap-3">
                    <i class="fas fa-lightbulb text-blue-600 text-2xl"></i>
                    <p class="font-semibold text-slate-800">Ide Brilian</p>
                </div>
            </div>
            
            <div class="order-1 lg:order-2 text-center lg:text-left">
                <h2 class="text-4xl font-extrabold text-slate-900 mb-6">
                    Untuk Mahasiswa: <br class="hidden md:inline">
                    Temukan Proyek Impianmu!
                </h2>
                <ul class="space-y-4 text-left inline-block lg:block">
                    <li class="flex items-start text-slate-700">
                        <i class="fas fa-check-circle text-blue-600 mr-3 mt-1 text-xl flex-shrink-0"></i>
                        <span>Akses ribuan proyek dari berbagai industri dan kategori.</span>
                    </li>
                    <li class="flex items-start text-slate-700">
                        <i class="fas fa-check-circle text-blue-600 mr-3 mt-1 text-xl flex-shrink-0"></i>
                        <span>Cocokkan skillmu dengan proyek yang paling relevan.</span>
                    </li>
                    <li class="flex items-start text-slate-700">
                        <i class="fas fa-check-circle text-blue-600 mr-3 mt-1 text-xl flex-shrink-0"></i>
                        <span>Dapatkan pengalaman kerja yang berharga sebelum lulus.</span>
                    </li>
                    <li class="flex items-start text-slate-700">
                        <i class="fas fa-check-circle text-blue-600 mr-3 mt-1 text-xl flex-shrink-0"></i>
                        <span>Perluas jaringan profesional dengan rekan sesama mahasiswa dan mentor.</span>
                    </li>
                </ul>
                <a href="{{ route('register') }}" class="mt-10 inline-block bg-blue-700 text-white px-8 py-4 rounded-xl text-lg font-bold hover:bg-blue-800 transition shadow-md">
                    <i class="fas fa-graduation-cap mr-3"></i>Mulai Berkarir Sekarang
                </a>
            </div>
        </div>
    </div>
</section>

<section class="py-20 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-16 items-center">
            <div class="text-center lg:text-left">
                <h2 class="text-4xl font-extrabold text-slate-900 mb-6">
                    Untuk Perusahaan/Dosen: <br class="hidden md:inline">
                    Rekrut Talenta Terbaik!
                </h2>
                <ul class="space-y-4 text-left inline-block lg:block">
                    <li class="flex items-start text-slate-700">
                        <i class="fas fa-check-circle text-blue-600 mr-3 mt-1 text-xl flex-shrink-0"></i>
                        <span>Akses database mahasiswa berbakat dengan beragam keahlian.</span>
                    </li>
                    <li class="flex items-start text-slate-700">
                        <i class="fas fa-check-circle text-blue-600 mr-3 mt-1 text-xl flex-shrink-0"></i>
                        <span>Sistem matching yang akurat untuk menemukan kandidat ideal.</span>
                    </li>
                    <li class="flex items-start text-slate-700">
                        <i class="fas fa-check-circle text-blue-600 mr-3 mt-1 text-xl flex-shrink-0"></i>
                        <span>Hemat waktu dan biaya dalam proses rekrutmen.</span>
                    </li>
                    <li class="flex items-start text-slate-700">
                        <i class="fas fa-check-circle text-blue-600 mr-3 mt-1 text-xl flex-shrink-0"></i>
                        <span>Berkontribusi pada pengembangan talenta muda Indonesia.</span>
                    </li>
                </ul>
                <a href="{{ route('register') }}" class="mt-10 inline-block bg-blue-700 text-white px-8 py-4 rounded-xl text-lg font-bold hover:bg-blue-800 transition shadow-md">
                    <i class="fas fa-briefcase mr-3"></i>Posting Proyek Sekarang
                </a>
            </div>

            <div class="relative w-full h-80 lg:h-96 rounded-3xl overflow-hidden shadow-xl bg-slate-100 border border-slate-200">
                <img src="{{ asset('images/dosen dan perusahaan.jpg') }}" 
                     alt="Dosen merekrut mahasiswa" 
                     class="w-full h-full object-cover">
                <div class="absolute bottom-6 left-6 bg-white p-4 rounded-xl shadow-lg border border-slate-100 flex items-center gap-3">
                    <i class="fas fa-users text-blue-600 text-2xl"></i>
                    <p class="font-semibold text-slate-800">Tim Ideal</p>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="bg-slate-50 py-20 border-t border-slate-100">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <h2 class="text-4xl md:text-5xl font-extrabold text-slate-900 mb-12">
            Apa Kata Mereka Tentang SkillMatch?
        </h2>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            <div class="bg-white p-8 rounded-2xl shadow-lg border border-slate-100 text-left">
                <div class="flex items-center mb-4">
                    <img src="{{ asset('images/cowo1.jpg') }}" alt="Avatar Pengguna" class="w-14 h-14 rounded-full object-cover mr-4">
                    <div>
                        <p class="font-bold text-slate-900">Andi Pratama</p>
                        <p class="text-sm text-slate-500">Mahasiswa ITB</p>
                    </div>
                </div>
                <p class="text-slate-700 italic leading-relaxed">
                    "SkillMatch benar-benar mengubah cara saya mencari proyek. Dengan rekomendasi yang akurat, saya bisa fokus mengembangkan skill dan membangun portofolio tanpa kesulitan."
                </p>
            </div>
            <div class="bg-white p-8 rounded-2xl shadow-lg border border-slate-100 text-left">
                <div class="flex items-center mb-4">
                    <img src="{{ asset('images/cowo2.jpg') }}" alt="Avatar Pengguna" class="w-14 h-14 rounded-full object-cover mr-4">
                    <div>
                        <p class="font-bold text-slate-900">Budi Santoso</p>
                        <p class="text-sm text-slate-500">Dosen Pembimbing UGM</p>
                    </div>
                </div>
                <p class="text-slate-700 italic leading-relaxed">
                    "Platform ini sangat membantu saya dalam menemukan tim mahasiswa yang kompeten untuk proyek riset. Prosesnya cepat dan hasilnya memuaskan."
                </p>
            </div>
            <div class="bg-white p-8 rounded-2xl shadow-lg border border-slate-100 text-left">
                <div class="flex items-center mb-4">
                    <img src="{{ asset('images/cewe1.jpg') }}" alt="Avatar Pengguna" class="w-14 h-14 rounded-full object-cover mr-4">
                    <div>
                        <p class="font-bold text-slate-900">Citra Sari</p>
                        <p class="text-sm text-slate-500">Mahasiswa UI</p>
                    </div>
                </div>
                <p class="text-slate-700 italic leading-relaxed">
                    "Sebagai project owner, saya tidak menyangka bisa menemukan talenta-talenta hebat dari berbagai kampus. SkillMatch adalah game-changer untuk kolaborasi mahasiswa!"
                </p>
            </div>
        </div>
    </div>
</section>

<section class="py-20 bg-blue-700 text-white">
    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <h2 class="text-4xl md:text-5xl font-extrabold mb-6">
            Jangan Lewatkan Kesempatan Ini!
        </h2>
        <p class="text-xl text-blue-100 mb-10">
            Mulai perjalanan karirmu atau temukan tim impianmu hari ini.
        </p>
        
        <div class="flex flex-col sm:flex-row gap-4 justify-center">
            <a href="{{ route('register') }}" class="bg-white text-blue-700 px-10 py-4 rounded-xl text-lg font-bold hover:bg-slate-100 transition shadow-lg">
                <i class="fas fa-plus-circle mr-3"></i>Buat Akun Sekarang
            </a>
            <a href="{{ route('login') }}" class="border-2 border-white text-white px-10 py-4 rounded-xl text-lg font-bold hover:bg-white/20 transition">
                <i class="fas fa-sign-in-alt mr-3"></i>Sudah Punya Akun?
            </a>
        </div>
    </div>
</section>

@endsection

@push('styles')
<style>
    /* Styling tambahan jika diperlukan */
    /* Contoh: font kustom jika ingin meniru Karir.com lebih detail */
    /* @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap'); */
    /* body { font-family: 'Inter', sans-serif; } */
</style>
@endpush