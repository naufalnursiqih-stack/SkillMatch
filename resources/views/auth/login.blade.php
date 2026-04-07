<!DOCTYPE html>
<html lang="id" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk - SkillMatch</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <script>
        tailwind.config = { 
            darkMode: 'class',
            theme: {
                extend: {
                    colors: {
                        brand: {
                            50: '#f0f7ff',
                            600: '#2563eb',
                            700: '#1d4ed8',
                        }
                    }
                }
            }
        }
    </script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap');
        body { font-family: 'Plus Jakarta Sans', sans-serif; transition: background-color 0.3s ease; }
        .input-transition { @apply transition-all duration-200 focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none; }
    </style>
</head>
<body class="h-full bg-brand-50 dark:bg-slate-950">

    <div class="fixed top-6 right-6 z-50">
        <button onclick="toggleDarkMode()" class="w-12 h-12 bg-white dark:bg-slate-800 rounded-2xl shadow-xl flex items-center justify-center text-slate-600 dark:text-yellow-400 border border-slate-200 dark:border-slate-700 transition-all active:scale-90">
            <i class="fas fa-moon dark:hidden"></i>
            <i class="fas fa-sun hidden dark:block"></i>
        </button>
    </div>

    <div class="flex flex-col lg:flex-row min-h-full items-center justify-center p-6 lg:p-12 gap-12 lg:gap-24">
        
        <div class="hidden lg:block lg:w-1/2 max-w-xl" data-aos="fade-right">
            <h2 class="text-4xl font-extrabold text-slate-800 dark:text-white mb-10 leading-tight">Bangun Portofolio Hebat <br><span class="text-blue-600">Lewat Kolaborasi.</span></h2>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                <div class="space-y-3">
                    <div class="w-12 h-12 bg-blue-100 dark:bg-blue-900/30 rounded-xl flex items-center justify-center text-blue-600">
                        <i class="fas fa-id-card-clip text-xl"></i>
                    </div>
                    <h3 class="font-bold text-slate-900 dark:text-white">Profile Matching</h3>
                    <p class="text-xs text-slate-500 dark:text-slate-400 leading-relaxed">Rekomendasi proyek otomatis berdasarkan skill stack Anda.</p>
                </div>

                <div class="space-y-3">
                    <div class="w-12 h-12 bg-blue-100 dark:bg-blue-900/30 rounded-xl flex items-center justify-center text-blue-600">
                        <i class="fas fa-chart-line text-xl"></i>
                    </div>
                    <h3 class="font-bold text-slate-900 dark:text-white">Status Lamaran</h3>
                    <p class="text-xs text-slate-500 dark:text-slate-400 leading-relaxed">Pantau perkembangan tim dan proyek secara real-time.</p>
                </div>
            </div>
        </div>

        <div class="w-full lg:w-[460px]" data-aos="zoom-in">
            <div class="flex flex-col items-center mb-8">
                <img src="{{ asset('images/logo2.png') }}" alt="Logo" class="w-14 h-14 mb-4 drop-shadow-lg">
                <span class="text-2xl font-black text-blue-600 tracking-tighter">SkillMatch</span>
            </div>

            <div class="bg-white dark:bg-slate-900 p-8 lg:p-10 rounded-[2.5rem] shadow-2xl shadow-blue-200/50 dark:shadow-none border border-white dark:border-slate-800 relative overflow-hidden">
                <div class="mb-8 text-center">
                    <h1 class="text-2xl font-extrabold text-slate-900 dark:text-white tracking-tight">Selamat Datang Kembali</h1>
                    <p class="text-slate-500 dark:text-slate-400 text-sm mt-2">Masuk untuk melanjutkan progres karyamu</p>
                </div>

                <form action="{{ route('login.post') }}" method="POST" class="space-y-5">
                    @csrf
                    <div>
                        <label class="block text-[10px] font-bold text-slate-400 dark:text-slate-500 uppercase tracking-[0.2em] mb-2 ml-1">Email</label>
                        <div class="relative">
                            <span class="absolute inset-y-0 left-0 pl-4 flex items-center text-slate-400">
                                <i class="fas fa-envelope text-xs"></i>
                            </span>
                            <input type="email" name="email" required
                                class="w-full pl-11 pr-5 py-4 bg-slate-50 dark:bg-slate-800/50 border border-slate-200 dark:border-slate-700 rounded-2xl text-sm font-semibold input-transition dark:text-white"
                                placeholder="nim@mhs.uin-alauddin.ac.id">
                        </div>
                    </div>

                    <div>
                        <div class="flex justify-between items-center mb-2 ml-1">
                            <label class="block text-[10px] font-bold text-slate-400 dark:text-slate-500 uppercase tracking-[0.2em]">Password</label>
                            <a href="#" class="text-[10px] font-bold text-blue-600 hover:underline">Lupa Sandi?</a>
                        </div>
                        <div class="relative">
                            <span class="absolute inset-y-0 left-0 pl-4 flex items-center text-slate-400">
                                <i class="fas fa-lock text-xs"></i>
                            </span>
                            <input type="password" name="password" required
                                class="w-full pl-11 pr-5 py-4 bg-slate-50 dark:bg-slate-800/50 border border-slate-200 dark:border-slate-700 rounded-2xl text-sm font-semibold input-transition dark:text-white"
                                placeholder="••••••••">
                        </div>
                    </div>

                    <button type="submit" 
                        class="w-full bg-blue-600 hover:bg-blue-700 text-white py-4 rounded-2xl font-bold text-sm shadow-xl shadow-blue-500/20 transition-all active:scale-[0.98] flex items-center justify-center gap-2">
                        Masuk Sekarang <i class="fas fa-arrow-right text-xs"></i>
                    </button>
                </form>

                <div class="relative my-8 text-center">
                    <span class="absolute inset-x-0 top-1/2 h-px bg-slate-100 dark:bg-slate-800"></span>
                    <span class="relative bg-white dark:bg-slate-900 px-4 text-[10px] font-bold text-slate-400 uppercase tracking-widest">Atau</span>
                </div>

                <div class="mt-10 text-center">
                    <p class="text-slate-500 dark:text-slate-400 text-xs font-medium">
                        Baru di SkillMatch? 
                        <a href="{{ route('register') }}" class="text-blue-600 font-bold hover:underline ml-1">Daftar Akun</a>
                    </p>
                </div>
            </div>

            <p class="text-center text-[9px] text-slate-400 dark:text-slate-600 mt-8 font-medium uppercase tracking-[0.3em]">
                &copy; 2026 SkillMatch Engine &bull; Indonesia
            </p>
        </div>
    </div>

    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        AOS.init({ once: true });

        // Logic Dark Mode
        function toggleDarkMode() {
            const html = document.documentElement;
            if (html.classList.contains('dark')) {
                html.classList.remove('dark');
                localStorage.theme = 'light';
            } else {
                html.classList.add('dark');
                localStorage.theme = 'dark';
            }
        }

        // Cek preferensi user saat reload
        if (localStorage.theme === 'dark' || (!('theme' in localStorage) && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
            document.documentElement.classList.add('dark');
        } else {
            document.documentElement.classList.remove('dark');
        }
    </script>
</body>
</html>