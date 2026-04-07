<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'SkillMatch - Hubungkan Keahlianmu')</title>

    <link rel="icon" type="image/png" href="{{ asset('images/logo2.png') }}">
    
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    colors: { 
                        primary: '#2251D6', 
                        dark: '#0f172a' 
                    },
                    borderRadius: { '3xl': '1.5rem', '4xl': '2rem' }
                }
            }
        }
    </script>

    <style>
        * { font-family: 'Inter', sans-serif; }
        [x-cloak] { display: none !important; }
        
        .nav-link-active { 
            @apply bg-white text-blue-600 shadow-sm;
        }
        
        .dark .nav-link-active {
            @apply bg-slate-800 text-blue-400 shadow-none;
        }

        body {
            @apply transition-colors duration-300;
        }
    </style>
    
    <script>
        if (localStorage.getItem('theme') === 'dark' || (!('theme' in localStorage) && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
            document.documentElement.classList.add('dark');
        } else {
            document.documentElement.classList.remove('dark');
        }
    </script>
</head>
<body class="bg-[#F9FAFB] dark:bg-slate-950 text-slate-900 dark:text-slate-100 antialiased" x-data="{ userMenu: false, notifications: false, mobileMenu: false }">

    <nav class="bg-white/80 dark:bg-slate-900/80 backdrop-blur-md border-b border-gray-100 dark:border-slate-800 sticky top-0 z-50 transition-colors">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-20">
                
                <div class="flex items-center">
                    <a href="{{ url('/') }}" class="flex items-center space-x-3">
                        <img src="{{ asset('images/logo2.png') }}" alt="Logo" class="w-10 h-10 md:w-12 md:h-12">
                        <span class="text-xl md:text-2xl font-black tracking-tighter text-slate-900 dark:text-white">Skill<span class="text-blue-600">Match</span></span>
                    </a>
                </div>

                <div class="flex items-center space-x-2 md:space-x-5">
                    @auth
                        <div class="hidden md:flex items-center bg-gray-100/80 dark:bg-slate-800/50 p-1.5 rounded-full border border-gray-200 dark:border-slate-700">
                            <a href="{{ route('dashboard') }}" class="px-6 py-2 text-sm font-bold rounded-full transition-all {{ request()->routeIs('dashboard') ? 'nav-link-active' : 'text-slate-500 hover:text-slate-900 dark:hover:text-white' }}">Dashboard</a>
                            <a href="{{ route('projects.index') }}" class="px-6 py-2 text-sm font-bold rounded-full transition-all {{ request()->routeIs('projects.index') ? 'nav-link-active' : 'text-slate-500 hover:text-slate-900 dark:hover:text-white' }}">Cari Project</a>
                            <a href="{{ route('projects.my') }}" class="px-6 py-2 text-sm font-bold rounded-full transition-all {{ request()->routeIs('projects.my') ? 'nav-link-active' : 'text-slate-500 hover:text-slate-900 dark:hover:text-white' }}">Project Saya</a>
                        </div>

                        <div class="relative" x-data="{ open: false }">
                            <button @click="open = !open" class="p-2.5 text-slate-400 hover:text-blue-600 hover:bg-blue-50 dark:hover:bg-slate-800 rounded-xl transition-all relative">
                                <i class="fa-solid fa-bell text-xl"></i>
                                @if(Auth::user()->unread_notifications_count > 0)
                                    <span class="absolute top-2 right-2 w-5 h-5 bg-red-500 text-white text-[10px] font-bold flex items-center justify-center rounded-full border-2 border-white dark:border-slate-900">
                                        {{ Auth::user()->unread_notifications_count }}
                                    </span>
                                @endif
                            </button>

                            <div x-show="open" @click.away="open = false" x-cloak
                                x-transition:enter="transition ease-out duration-200"
                                x-transition:enter-start="opacity-0 scale-95"
                                x-transition:enter-end="opacity-100 scale-100"
                                class="absolute right-0 mt-3 w-80 bg-white dark:bg-slate-900 border border-gray-100 dark:border-slate-800 rounded-2xl shadow-xl py-4 z-50">
                                <div class="px-4 mb-2 flex justify-between items-center border-b border-gray-50 dark:border-slate-800 pb-2">
                                    <h3 class="font-bold text-slate-900 dark:text-white">Notifikasi</h3>
                                    <form action="{{ route('notifications.readAll') }}" method="POST">
                                        @csrf
                                        <button type="submit" class="text-xs text-blue-600 hover:underline font-bold">Tandai dibaca</button>
                                    </form>
                                </div>
                                <div class="max-h-80 overflow-y-auto">
                                    @forelse(Auth::user()->notifications()->latest()->take(5)->get() as $notif)
                                        <a href="{{ route('notifications.read', $notif->id) }}" 
                                        class="flex flex-col px-4 py-3 hover:bg-blue-50 dark:hover:bg-slate-800 transition-colors border-b border-gray-50 dark:border-slate-800 {{ !$notif->is_read ? 'bg-blue-50/50 dark:bg-blue-900/10' : '' }}">
                                            <div class="flex justify-between items-start mb-1">
                                                <span class="text-sm font-bold text-slate-900 dark:text-white">{{ $notif->title }}</span>
                                                @if(!$notif->is_read)
                                                    <span class="w-2 h-2 bg-blue-600 rounded-full"></span>
                                                @endif
                                            </div>
                                            <p class="text-xs text-slate-500 dark:text-slate-400 line-clamp-2">{{ $notif->message }}</p>
                                            <span class="text-[10px] text-slate-400 mt-2">{{ $notif->created_at->diffForHumans() }}</span>
                                        </a>
                                    @empty
                                        <div class="px-4 py-8 text-center">
                                            <i class="fa-solid fa-bell-slash text-slate-300 dark:text-slate-700 text-3xl mb-3"></i>
                                            <p class="text-sm text-slate-400">Tidak ada notifikasi baru</p>
                                        </div>
                                    @endforelse
                                </div>
                                <div class="px-4 mt-2">
                                    <a href="{{ route('notifications.index') }}" class="block text-center py-2 text-xs font-bold text-slate-500 hover:text-blue-600 transition-colors">
                                        Lihat Semua Notifikasi
                                    </a>
                                </div>
                            </div>
                        </div>

                        <div class="hidden md:block relative" x-data="{ open: false }">
                            <button @click="open = !open" class="flex items-center space-x-3 p-1 pr-3 hover:bg-gray-100 dark:hover:bg-slate-800 rounded-full transition-all focus:outline-none">
                                @if(Auth::user()->avatar)
                                    <img src="{{ asset('storage/' . Auth::user()->avatar) }}" 
                                        class="w-10 h-10 rounded-full border-2 border-white dark:border-slate-700 shadow-sm object-cover" alt="{{ Auth::user()->name }}">
                                @else
                                    <img src="https://ui-avatars.com/api/?name={{ urlencode(Auth::user()->name) }}&background=2563eb&color=fff" 
                                        class="w-10 h-10 rounded-full border-2 border-white dark:border-slate-700 shadow-sm" alt="User">
                                @endif
                                <i class="fa-solid fa-chevron-down text-[10px] text-slate-400 transition-transform" :class="open ? 'rotate-180' : ''"></i>
                            </button>

                            <div x-show="open" @click.away="open = false" x-cloak
                                 x-transition:enter="transition ease-out duration-200"
                                 x-transition:enter-start="opacity-0 scale-95"
                                 x-transition:enter-end="opacity-100 scale-100"
                                 class="absolute right-0 mt-3 w-56 bg-white dark:bg-slate-900 border border-gray-100 dark:border-slate-800 rounded-2xl shadow-xl py-2 z-50">
                                <div class="px-4 py-3 border-b border-gray-50 dark:border-slate-800 mb-1">
                                    <p class="text-xs text-slate-400 font-medium">Masuk sebagai</p>
                                    <p class="text-sm font-bold text-slate-900 dark:text-white truncate">{{ Auth::user()->name }}</p>
                                </div>
                                <a href="{{ route('profile.edit') }}" class="flex items-center px-4 py-2.5 text-sm text-slate-600 dark:text-slate-300 hover:bg-blue-50 dark:hover:bg-slate-800 hover:text-blue-600 transition-all">
                                    <i class="fa-solid fa-user-gear mr-3 opacity-50"></i> Edit Profil
                                </a>
                                <hr class="my-1 border-gray-50 dark:border-slate-800">
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="w-full flex items-center px-4 py-2.5 text-sm text-red-600 hover:bg-red-50 dark:hover:bg-red-900/20 transition-all font-semibold">
                                        <i class="fa-solid fa-right-from-bracket mr-3 opacity-50"></i> Keluar
                                    </button>
                                </form>
                            </div>
                        </div>
                    @else
                        <div class="hidden md:flex items-center space-x-3">
                            <a href="{{ route('login') }}" class="px-6 py-2.5 text-sm font-bold text-slate-600 dark:text-slate-400 hover:text-blue-600 transition-all">
                                Masuk
                            </a>
                            <a href="{{ route('register') }}" class="px-6 py-2.5 text-sm font-bold text-white bg-blue-600 hover:bg-blue-700 rounded-full shadow-lg shadow-blue-200 dark:shadow-none transition-all transform hover:scale-105 active:scale-95">
                                Daftar Sekarang
                            </a>
                        </div>
                    @endauth

                    <button id="themeToggle" class="w-12 h-6 bg-slate-200 dark:bg-slate-700 rounded-full relative transition-colors duration-300">
                        <div class="dot absolute left-1 top-1 bg-white dark:bg-blue-400 w-4 h-4 rounded-full transition-transform duration-300"></div>
                    </button>

                    <button @click="mobileMenu = !mobileMenu" class="md:hidden p-2.5 text-slate-600 dark:text-slate-300 hover:bg-gray-100 dark:hover:bg-slate-800 rounded-xl transition-all">
                        <i class="fa-solid text-xl" :class="mobileMenu ? 'fa-xmark' : 'fa-bars-staggered'"></i>
                    </button>
                </div>
            </div>
        </div>

        <div x-show="mobileMenu" 
             x-transition:enter="transition ease-out duration-200"
             x-transition:enter-start="opacity-0 -translate-y-4"
             x-transition:enter-end="opacity-100 translate-y-0"
             x-transition:leave="transition ease-in duration-150"
             x-transition:leave-start="opacity-100 translate-y-0"
             x-transition:leave-end="opacity-0 -translate-y-4"
             @click.away="mobileMenu = false"
             x-cloak
             class="md:hidden bg-white dark:bg-slate-900 border-b border-gray-100 dark:border-slate-800 px-4 pt-2 pb-6 space-y-2">
            
            @auth
                <div class="space-y-1 mb-4">
                    <a href="{{ route('dashboard') }}" class="block px-4 py-3 rounded-xl text-base font-bold {{ request()->routeIs('dashboard') ? 'bg-blue-50 text-blue-600 dark:bg-blue-900/20' : 'text-slate-600 dark:text-slate-400' }}">Dashboard</a>
                    <a href="{{ route('projects.index') }}" class="block px-4 py-3 rounded-xl text-base font-bold {{ request()->routeIs('projects.index') ? 'bg-blue-50 text-blue-600 dark:bg-blue-900/20' : 'text-slate-600 dark:text-slate-400' }}">Cari Project</a>
                    <a href="{{ route('projects.my') }}" class="block px-4 py-3 rounded-xl text-base font-bold {{ request()->routeIs('projects.my') ? 'bg-blue-50 text-blue-600 dark:bg-blue-900/20' : 'text-slate-600 dark:text-slate-400' }}">Project Saya</a>
                </div>
                
                <div class="pt-4 border-t border-gray-100 dark:border-slate-800">
                    <div class="flex items-center px-4 mb-4">
                        @if(Auth::user()->avatar)
                            <img src="{{ asset('storage/' . Auth::user()->avatar) }}" class="w-10 h-10 rounded-full object-cover mr-3" alt="User">
                        @else
                            <img src="https://ui-avatars.com/api/?name={{ urlencode(Auth::user()->name) }}&background=2563eb&color=fff" class="w-10 h-10 rounded-full mr-3" alt="User">
                        @endif
                        <div>
                            <p class="text-sm font-bold text-slate-900 dark:text-white">{{ Auth::user()->name }}</p>
                            <p class="text-xs text-slate-500">{{ Auth::user()->email }}</p>
                        </div>
                    </div>
                    <a href="{{ route('profile.edit') }}" class="block px-4 py-2 text-sm font-medium text-slate-600 dark:text-slate-400 italic">Edit Profil</a>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="w-full text-left px-4 py-3 text-red-600 font-bold">Keluar</button>
                    </form>
                </div>
            @else
                <div class="grid grid-cols-1 gap-2 pt-2">
                    <a href="{{ route('login') }}" class="w-full text-center py-3 font-bold text-slate-600 dark:text-slate-400">Masuk</a>
                    <a href="{{ route('register') }}" class="w-full text-center py-3 bg-blue-600 text-white font-bold rounded-xl shadow-lg shadow-blue-200 dark:shadow-none">Daftar Sekarang</a>
                </div>
            @endauth
        </div>
    </nav>

    <main class="min-h-screen">
        @yield('content')
    </main>

    <footer class="bg-white dark:bg-slate-900 border-t border-gray-200 dark:border-slate-800 pt-16 pb-8 mt-20 transition-colors">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-12">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-y-10">
                <div class="pr-8">
                    <div class="flex items-center space-x-3 mb-6">
                        <img src="{{ asset('images/logo2.png') }}" class="w-10 h-10" alt="Logo">
                        <span class="text-xl font-black tracking-tighter text-slate-900 dark:text-white">Skill<span class="text-[#2251D6]">Match</span></span>
                    </div>
                    <p class="text-slate-500 dark:text-slate-400 text-sm leading-relaxed">
                        Platform ekosistem kolaborasi mahasiswa IT terbesar di Indonesia. Menghubungkan bakat muda dengan proyek riil.
                    </p>
                </div>

                <div class="md:border-l md:border-gray-100 dark:md:border-slate-800 md:pl-10">
                    <h4 class="font-bold text-slate-900 dark:text-white mb-6 text-sm uppercase tracking-wide">Navigasi</h4>
                    <ul class="space-y-3 text-sm text-slate-500 dark:text-slate-400">
                        <li><a href="{{ route('dashboard') }}" class="hover:text-[#2251D6] transition-colors">Dashboard</a></li>
                        <li><a href="{{ route('projects.index') }}" class="hover:text-[#2251D6] transition-colors">Cari Project</a></li>
                        <li><a href="#" class="hover:text-[#2251D6] transition-colors">Tentang Kami</a></li>
                    </ul>
                </div>

                <div class="md:border-l md:border-gray-100 dark:md:border-slate-800 md:pl-10">
                    <h4 class="font-bold text-slate-900 dark:text-white mb-6 text-sm uppercase tracking-wide">Dukungan</h4>
                    <ul class="space-y-3 text-sm text-slate-500 dark:text-slate-400">
                        <li><a href="#" class="hover:text-[#2251D6] transition-colors">Pusat Bantuan</a></li>
                        <li><a href="#" class="hover:text-[#2251D6] transition-colors">Panduan Pengguna</a></li>
                        <li><a href="#" class="hover:text-[#2251D6] transition-colors">Kebijakan Privasi</a></li>
                    </ul>
                </div>

                <div class="md:border-l md:border-gray-100 dark:md:border-slate-800 md:pl-10">
                    <h4 class="font-bold text-slate-900 dark:text-white mb-6 text-sm uppercase tracking-wide">Ikuti Kami</h4>
                    <div class="flex space-x-3">
                        <a href="https://www.instagram.com/alfarezyyyy__/" class="w-9 h-9 rounded-full bg-[#2251D6] flex items-center justify-center text-white hover:bg-[#1a3fa8] transition-all shadow-sm">
                            <i class="fa-brands fa-instagram text-sm"></i>
                        </a>
                        <a href="https://www.linkedin.com/in/a-naufal-al-farezy-906470315?utm_source=share_via&utm_content=profile&utm_medium=member_android" class="w-9 h-9 rounded-full bg-[#2251D6] flex items-center justify-center text-white hover:bg-[#1a3fa8] transition-all shadow-sm">
                            <i class="fa-brands fa-linkedin-in text-sm"></i>
                        </a>
                    </div>
                    <div class="mt-6">
                        <p class="text-xs text-slate-400 font-medium italic">#MulaiBentukKarirmu</p>
                    </div>
                </div>
            </div>

            <div class="border-t border-gray-100 dark:border-slate-800 mt-16 pt-8 flex flex-col md:flex-row justify-between items-center text-center md:text-left">
                <p class="text-slate-400 text-xs font-medium">
                    &copy; 2026 <span class="text-slate-900 dark:text-white font-bold">SkillMatch Indonesia</span>. All rights reserved.
                </p>
                <p class="text-slate-400 text-xs mt-2 md:mt-0">
                    Dibuat dengan <i class="fa-solid fa-heart text-red-500 mx-1"></i> untuk Mahasiswa.
                </p>
            </div>
        </div>
    </footer>

    <script>
        const themeToggle = document.getElementById('themeToggle');
        const dot = themeToggle.querySelector('.dot');
        const html = document.documentElement;

        function updateToggleUI(isDark) {
            if (isDark) {
                themeToggle.classList.replace('bg-slate-200', 'bg-blue-600');
                dot.style.transform = 'translateX(24px)';
            } else {
                themeToggle.classList.replace('bg-blue-600', 'bg-slate-200');
                dot.style.transform = 'translateX(0px)';
            }
        }

        updateToggleUI(html.classList.contains('dark'));

        themeToggle.addEventListener('click', () => {
            const isDark = html.classList.toggle('dark');
            localStorage.setItem('theme', isDark ? 'dark' : 'light');
            updateToggleUI(isDark);
        });
    </script>
    @stack('scripts')
</body>
</html>