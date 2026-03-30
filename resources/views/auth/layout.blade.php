<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'SkillMatch • Premium Team Matching')</title>
    
    <script src="https://cdn.tailwindcss.com"></script>
    
    <link href="https://cdnjs.cloudflare.com/ajax/libs/flowbite/2.2.1/flowbite.min.css" rel="stylesheet" />
    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    <script>
        // Script untuk menangani Dark Mode
        if (localStorage.getItem('color-theme') === 'dark' || (!('color-theme' in localStorage) && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
            document.documentElement.classList.add('dark');
        } else {
            document.documentElement.classList.remove('dark');
        }
    </script>

    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            @apply bg-slate-50 text-slate-900 transition-colors duration-300;
        }

        .dark body {
            @apply bg-[#0B0F1A] text-slate-100;
        }

        /* Glassmorphism Effect for Navbar */
        .glass-nav {
            @apply bg-white/70 backdrop-blur-md border-b border-slate-200/60 sticky top-0 z-50;
        }
        .dark .glass-nav {
            @apply bg-[#0B0F1A]/80 border-slate-800/60;
        }

        /* Luxury Button Animation */
        .btn-premium {
            @apply relative overflow-hidden px-6 py-3 rounded-xl font-semibold tracking-wide transition-all duration-300
                   bg-slate-900 text-white hover:bg-slate-800 hover:shadow-xl hover:shadow-slate-200/50
                   dark:bg-white dark:text-slate-900 dark:hover:bg-slate-100 dark:hover:shadow-white/10;
        }

        /* Border Gradient for Cards */
        .card-premium {
            @apply bg-white border border-slate-200 rounded-2xl p-6 transition-all duration-300
                   hover:border-slate-300 hover:shadow-2xl hover:shadow-slate-200/40;
        }
        .dark .card-premium {
            @apply bg-slate-900/50 border-slate-800 hover:border-slate-700 hover:shadow-none;
        }

        /* Animated Underline for Nav */
        .nav-link {
            @apply relative py-2 text-sm font-medium text-slate-600 hover:text-slate-900 transition-colors dark:text-slate-400 dark:hover:text-white;
        }
        .nav-link::after {
            content: '';
            @apply absolute bottom-0 left-0 w-0 h-0.5 bg-slate-900 transition-all duration-300 dark:bg-white;
        }
        .nav-link:hover::after { @apply w-full; }

        /* Custom Scrollbar */
        ::-webkit-scrollbar { width: 8px; }
        ::-webkit-scrollbar-track { @apply bg-transparent; }
        ::-webkit-scrollbar-thumb { @apply bg-slate-300 rounded-full border-4 border-transparent bg-clip-content dark:bg-slate-700; }
    </style>
    
    @stack('styles')
</head>
<body class="antialiased">
    
    
    <nav class="glass-nav">
        <div class="max-w-7xl mx-auto px-6 lg:px-8">
            <div class="flex justify-between items-center h-20">
                <a href="{{ url('/') }}" class="flex items-center space-x-3 group">
                    <div class="w-10 h-10 bg-slate-900 dark:bg-white rounded-xl flex items-center justify-center rotate-3 group-hover:rotate-0 transition-transform duration-300 shadow-lg">
                        <i class="fas fa-bolt text-white dark:text-slate-900"></i>
                    </div>
                    <span class="text-2xl font-extrabold tracking-tighter uppercase text-slate-900 dark:text-white">Skill<span class="text-slate-500">Match</span></span>
                </a>
                
                @auth
                <div class="hidden md:flex items-center space-x-10">
                    <a href="{{ route('dashboard') }}" class="nav-link {{ request()->routeIs('dashboard') ? 'text-slate-900 dark:text-white' : '' }}">Dashboard</a>
                    <a href="{{ route('projects.index') }}" class="nav-link">Explore Projects</a>
                    <a href="{{ route('projects.my') }}" class="nav-link">My Workspace</a>
                </div>
                @endauth
                
                <div class="flex items-center space-x-6">
                    <button id="theme-toggle" class="p-2.5 text-slate-500 dark:text-slate-400 hover:bg-slate-100 dark:hover:bg-slate-800 rounded-lg text-sm transition-all">
                        <i id="theme-toggle-dark-icon" class="hidden fas fa-moon text-lg"></i>
                        <i id="theme-toggle-light-icon" class="hidden fas fa-sun text-lg"></i>
                    </button>

                    @auth
                    <a href="{{ route('projects.create') }}" class="hidden lg:block btn-premium text-sm">
                        <i class="fas fa-plus mr-2"></i>Create Project
                    </a>
                    @endauth
                    
                    @auth
                    <div class="relative">
                        <button id="userMenuButton" class="flex items-center ring-2 ring-slate-100 dark:ring-slate-800 p-1.5 pr-3 rounded-full hover:bg-slate-50 dark:hover:bg-slate-800 transition-all">
                            <div class="w-8 h-8 rounded-full bg-gradient-to-tr from-slate-800 to-slate-600 flex items-center justify-center text-white text-xs font-bold">
                                {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                            </div>
                            <i class="fas fa-chevron-down ml-2 text-[10px] text-slate-400"></i>
                        </button>
                        
                        <div id="userMenuDropdown" class="hidden absolute right-0 top-16 w-56 bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 shadow-2xl rounded-2xl overflow-hidden z-50">
                            <div class="px-5 py-4 border-b border-slate-100 dark:border-slate-800">
                                <p class="text-xs font-medium text-slate-400 uppercase tracking-widest">Signed in as</p>
                                <p class="text-sm font-bold text-slate-900 dark:text-white truncate">{{ Auth::user()->name }}</p>
                            </div>
                            <div class="py-2">
                                <a href="{{ route('profile.edit') }}" class="flex items-center px-5 py-3 text-sm text-slate-600 dark:text-slate-400 hover:bg-slate-50 dark:hover:bg-slate-800">
                                    <i class="far fa-user mr-3"></i> My Profile
                                </a>
                                <form action="{{ route('logout') }}" method="POST">
                                    @csrf
                                    <button type="submit" class="w-full flex items-center px-5 py-3 text-sm text-red-500 hover:bg-red-50 dark:hover:bg-red-950/30 transition-colors">
                                        <i class="fas fa-sign-out-alt mr-3"></i> Sign Out
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                    @endauth

                    @guest
                    <a href="{{ route('login') }}" class="nav-link">Login</a>
                    <a href="{{ route('register') }}" class="btn-premium text-sm">Sign Up</a>
                    @endguest
                </div>
            </div>
        </div>
    </nav>
    
    <div class="max-w-7xl mx-auto px-6 lg:px-8 mt-6">
        @if(session('success'))
        <div class="flex items-center p-4 mb-4 text-emerald-800 rounded-2xl bg-emerald-50 dark:bg-emerald-900/20 dark:text-emerald-400 border border-emerald-100 dark:border-emerald-800/50" role="alert">
            <i class="fas fa-check-circle mr-3"></i>
            <span class="text-sm font-medium">{{ session('success') }}</span>
        </div>
        @endif
        
        @if(session('error'))
        <div class="flex items-center p-4 mb-4 text-red-800 rounded-2xl bg-red-50 dark:bg-red-900/20 dark:text-red-400 border border-red-100 dark:border-red-800/50" role="alert">
            <i class="fas fa-exclamation-circle mr-3"></i>
            <span class="text-sm font-medium">{{ session('error') }}</span>
        </div>
        @endif
    </div>

    <main class="min-h-screen py-10">
        <div class="max-w-7xl mx-auto px-6 lg:px-8">
            @yield('content')
        </div>
    </main>
    
    <footer class="bg-slate-900 dark:bg-black text-white pt-20 pb-10 border-t border-slate-800">
        <div class="max-w-7xl mx-auto px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-12 mb-16">
                <div class="col-span-1 md:col-span-2">
                    <div class="flex items-center space-x-3 mb-6">
                        <div class="w-8 h-8 bg-white rounded-lg flex items-center justify-center shadow-lg">
                            <i class="fas fa-bolt text-slate-900 text-sm"></i>
                        </div>
                        <span class="text-xl font-bold tracking-tight italic text-white">SKILLMATCH</span>
                    </div>
                    <p class="text-slate-400 text-sm leading-loose max-w-sm">
                        Membangun ekosistem kolaborasi masa depan. Menghubungkan potensi individu dengan peluang yang tepat melalui teknologi cerdas.
                    </p>
                </div>
                
                <div>
                    <h4 class="text-xs font-bold uppercase tracking-[0.2em] mb-6 text-slate-500">Platform</h4>
                    <ul class="space-y-4 text-sm text-slate-300">
                        <li><a href="#" class="hover:text-white transition-colors">Marketplace</a></li>
                        <li><a href="#" class="hover:text-white transition-colors">Talent Pool</a></li>
                        <li><a href="#" class="hover:text-white transition-colors">Success Stories</a></li>
                    </ul>
                </div>
                
                <div>
                    <h4 class="text-xs font-bold uppercase tracking-[0.2em] mb-6 text-slate-500">Contact</h4>
                    <p class="text-sm text-slate-300 mb-4">Butuh bantuan?</p>
                    <a href="mailto:hello@skillmatch.com" class="text-sm font-bold border-b border-slate-700 pb-1 hover:border-white transition-all">hello@skillmatch.com</a>
                </div>
            </div>
            
            <div class="pt-8 border-t border-slate-800 flex flex-col md:flex-row justify-between items-center opacity-60">
                <p class="text-[10px] tracking-widest uppercase">© 2026 SkillMatch Inc. All rights reserved.</p>
                <div class="flex space-x-6 mt-4 md:mt-0">
                    <a href="#" class="hover:text-white transition-colors"><i class="fab fa-linkedin"></i></a>
                    <a href="#" class="hover:text-white transition-colors"><i class="fab fa-instagram"></i></a>
                    <a href="#" class="hover:text-white transition-colors"><i class="fab fa-github"></i></a>
                </div>
            </div>
        </div>
    </footer>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/flowbite/2.2.1/flowbite.min.js"></script>
    <script>
        // Dark mode logic
        const themeToggleDarkIcon = document.getElementById('theme-toggle-dark-icon');
        const themeToggleLightIcon = document.getElementById('theme-toggle-light-icon');
        const themeToggleBtn = document.getElementById('theme-toggle');

        if (localStorage.getItem('color-theme') === 'dark' || (!('color-theme' in localStorage) && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
            themeToggleLightIcon.classList.remove('hidden');
        } else {
            themeToggleDarkIcon.classList.remove('hidden');
        }

        themeToggleBtn.addEventListener('click', function() {
            themeToggleDarkIcon.classList.toggle('hidden');
            themeToggleLightIcon.classList.toggle('hidden');

            if (localStorage.getItem('color-theme')) {
                if (localStorage.getItem('color-theme') === 'light') {
                    document.documentElement.classList.add('dark');
                    localStorage.setItem('color-theme', 'dark');
                } else {
                    document.documentElement.classList.remove('dark');
                    localStorage.setItem('color-theme', 'light');
                }
            } else {
                if (document.documentElement.classList.contains('dark')) {
                    document.documentElement.classList.remove('dark');
                    localStorage.setItem('color-theme', 'light');
                } else {
                    document.documentElement.classList.add('dark');
                    localStorage.setItem('color-theme', 'dark');
                }
            }
        });

        // Simple Profile Dropdown
        const userMenuButton = document.getElementById('userMenuButton');
        const userMenuDropdown = document.getElementById('userMenuDropdown');
        if (userMenuButton) {
            userMenuButton.onclick = (e) => {
                e.stopPropagation();
                userMenuDropdown.classList.toggle('hidden');
            };
            window.onclick = () => userMenuDropdown.classList.add('hidden');
        }
    </script>
    @stack('scripts')
</body>
</html>