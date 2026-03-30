<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'SkillMatch - Hubungkan Keahlianmu')</title>
    
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: { primary: '#2563eb', dark: '#0f172a' },
                    borderRadius: { '3xl': '1.5rem', '4xl': '2rem' }
                }
            }
        }
    </script>

    <style>
        * { font-family: 'Inter', sans-serif; }
        [x-cloak] { display: none !important; }
        
        /* Dark Mode Filter */
        html[data-theme="dark"] { filter: invert(1) hue-rotate(180deg); }
        html[data-theme="dark"] img, 
        html[data-theme="dark"] .no-invert,
        html[data-theme="dark"] video { filter: invert(1) hue-rotate(180deg); }

        .nav-link-active { background: white; color: #2563eb; box-shadow: 0 4px 6px -1px rgb(0 0 0 / 0.1); }
    </style>
</head>
<body class="bg-[#F9FAFB] text-slate-900 antialiased" x-data="{ userMenu: false, notifications: false }">

    <nav class="bg-white/80 backdrop-blur-md border-b border-gray-100 sticky top-0 z-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center h-20">
            
            <div class="flex items-center">
                <a href="{{ url('/') }}" class="flex items-center space-x-3 no-invert">
                    <img src="{{ asset('images/logo2.png') }}" alt="Logo" class="w-12 h-12">
                    <span class="text-2xl font-black tracking-tighter text-slate-900">Skill<span class="text-blue-600">Match</span></span>
                </a>
            </div>

            <div class="flex items-center space-x-5">
                @auth
                    <div class="hidden md:flex items-center bg-gray-100/80 p-1.5 rounded-full border border-gray-200">
                        <a href="{{ route('dashboard') }}" class="px-6 py-2 text-sm font-bold rounded-full transition-all {{ request()->routeIs('dashboard') ? 'nav-link-active' : 'text-slate-500 hover:text-slate-900' }}">Dashboard</a>
                        <a href="{{ route('projects.index') }}" class="px-6 py-2 text-sm font-bold rounded-full transition-all {{ request()->routeIs('projects.index') ? 'nav-link-active' : 'text-slate-500 hover:text-slate-900' }}">Cari Project</a>
                    </div>

                    <div class="relative">
                        <button @click="notifications = !notifications" class="p-2.5 text-slate-400 hover:text-blue-600 hover:bg-blue-50 rounded-xl transition-all relative">
                            <i class="fa-solid fa-bell text-xl"></i>
                            @if(Auth::user()->unread_notifications_count > 0)
                                <span class="absolute top-2 right-2 w-5 h-5 bg-red-500 text-white text-[10px] font-bold flex items-center justify-center rounded-full border-2 border-white">
                                    {{ Auth::user()->unread_notifications_count }}
                                </span>
                            @endif
                        </button>
                        </div>

                    <div class="relative">
                        <button @click="userMenu = !userMenu" class="flex items-center space-x-3 p-1 pr-3 hover:bg-gray-100 rounded-full transition-all">
                            <img src="https://ui-avatars.com/api/?name={{ urlencode(Auth::user()->name) }}&background=2563eb&color=fff" 
                                 class="w-10 h-10 rounded-full border-2 border-white shadow-sm no-invert" alt="User">
                            <i class="fa-solid fa-chevron-down text-[10px] text-slate-400"></i>
                        </button>
                        </div>
                @else
                    <div class="flex items-center space-x-3">
                        <a href="{{ route('login') }}" class="px-6 py-2.5 text-sm font-bold text-slate-600 hover:text-blue-600 transition-all">
                            Masuk
                        </a>
                        <a href="{{ route('register') }}" class="px-6 py-2.5 text-sm font-bold text-white bg-blue-600 hover:bg-blue-700 rounded-full shadow-lg shadow-blue-200 transition-all transform hover:scale-105 active:scale-95">
                            Daftar Sekarang
                        </a>
                    </div>
                @endauth

                <button id="themeToggle" class="w-12 h-6 bg-slate-200 rounded-full relative transition-colors duration-300">
                    <div class="dot absolute left-1 top-1 bg-white w-4 h-4 rounded-full transition-transform duration-300"></div>
                </button>
            </div>
        </div>
    </div>
</nav>

    <main class="min-h-screen">
        @yield('content')
    </main>

    <footer class="bg-white border-t border-gray-100 pt-20 pb-10 mt-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-12 mb-16">
                <div class="col-span-1 md:col-span-1">
                    <div class="flex items-center space-x-3 mb-6 no-invert">
                        <img src="{{ asset('images/logo2.png') }}" class="w-10 h-10" alt="Logo">
                        <span class="text-xl font-black">SkillMatch</span>
                    </div>
                    <p class="text-slate-500 text-sm leading-relaxed">
                        Platform terbaik bagi mahasiswa IT untuk membangun portofolio melalui proyek riil dan kolaborasi industri.
                    </p>
                </div>
                <div>
                    <h4 class="font-bold text-slate-900 mb-6">Navigasi</h4>
                    <ul class="space-y-4 text-sm text-slate-500">
                        <li><a href="{{ route('dashboard') }}" class="hover:text-blue-600">Dashboard</a></li>
                        <li><a href="{{ route('projects.index') }}" class="hover:text-blue-600">Cari Project</a></li>
                        <li><a href="#" class="hover:text-blue-600">Tentang Kami</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="font-bold text-slate-900 mb-6">Dukungan</h4>
                    <ul class="space-y-4 text-sm text-slate-500">
                        <li><a href="#" class="hover:text-blue-600">Pusat Bantuan</a></li>
                        <li><a href="#" class="hover:text-blue-600">Panduan Pengguna</a></li>
                        <li><a href="#" class="hover:text-blue-600">Kebijakan Privasi</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="font-bold text-slate-900 mb-6">Ikuti Kami</h4>
                    <div class="flex space-x-4">
                        <a href="#" class="w-10 h-10 rounded-full bg-slate-50 flex items-center justify-center text-slate-400 hover:bg-blue-600 hover:text-white transition-all"><i class="fa-brands fa-instagram"></i></a>
                        <a href="#" class="w-10 h-10 rounded-full bg-slate-50 flex items-center justify-center text-slate-400 hover:bg-blue-600 hover:text-white transition-all"><i class="fa-brands fa-linkedin-in"></i></a>
                        <a href="#" class="w-10 h-10 rounded-full bg-slate-50 flex items-center justify-center text-slate-400 hover:bg-blue-600 hover:text-white transition-all"><i class="fa-brands fa-github"></i></a>
                    </div>
                </div>
            </div>
            <div class="border-t border-gray-50 pt-10 text-center">
                <p class="text-slate-400 text-xs font-medium">
                    &copy; 2026 SkillMatch Indonesia. Dibuat dengan <i class="fa-solid fa-heart text-red-500 mx-1"></i> untuk Mahasiswa IT.
                </p>
            </div>
        </div>
    </footer>

    <script>
        // Dark Mode Logic
        const themeToggle = document.getElementById('themeToggle');
        const dot = themeToggle.querySelector('.dot');
        const html = document.documentElement;

        if (localStorage.getItem('theme') === 'dark') {
            html.setAttribute('data-theme', 'dark');
            themeToggle.classList.replace('bg-slate-200', 'bg-blue-600');
            dot.style.transform = 'translateX(24px)';
        }

        themeToggle.addEventListener('click', () => {
            const isDark = html.getAttribute('data-theme') === 'dark';
            if (isDark) {
                html.removeAttribute('data-theme');
                localStorage.setItem('theme', 'light');
                themeToggle.classList.replace('bg-blue-600', 'bg-slate-200');
                dot.style.transform = 'translateX(0px)';
            } else {
                html.setAttribute('data-theme', 'dark');
                localStorage.setItem('theme', 'dark');
                themeToggle.classList.replace('bg-slate-200', 'bg-blue-600');
                dot.style.transform = 'translateX(24px)';
            }
        });
    </script>
    @stack('scripts')
</body>
</html>