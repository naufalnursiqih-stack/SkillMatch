<!DOCTYPE html>
<html lang="id" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Akun - SkillMatch</title>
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
        ::-webkit-scrollbar { width: 5px; }
        ::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 10px; }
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
            <span class="inline-block px-4 py-2 rounded-full bg-blue-100 dark:bg-blue-900/30 text-blue-600 dark:text-blue-400 text-xs font-bold uppercase tracking-widest mb-6">
                Gabung Komunitas IT Terbesar
            </span>
            <h2 class="text-4xl font-extrabold text-slate-800 dark:text-white mb-6 leading-tight">
                Ubah Skill Menjadi <br><span class="text-blue-600 italic">Portofolio Nyata.</span>
            </h2>
            <p class="text-slate-500 dark:text-slate-400 text-lg mb-10 leading-relaxed">
                Jangan biarkan codinganmu hanya berakhir di folder lokal. Temukan tim, bangun proyek keren, dan jadilah mahasiwa yang dicari industri sebelum lulus.
            </p>

            <div class="space-y-6">
                <div class="flex items-center gap-4">
                    <div class="w-10 h-10 rounded-full bg-green-100 dark:bg-green-900/30 flex items-center justify-center text-green-600">
                        <i class="fas fa-check text-sm"></i>
                    </div>
                    <p class="text-sm font-semibold text-slate-700 dark:text-slate-300">Akses Eksklusif Proyek Lintas Jurusan</p>
                </div>
                <div class="flex items-center gap-4">
                    <div class="w-10 h-10 rounded-full bg-green-100 dark:bg-green-900/30 flex items-center justify-center text-green-600">
                        <i class="fas fa-check text-sm"></i>
                    </div>
                    <p class="text-sm font-semibold text-slate-700 dark:text-slate-300">Validasi Skill oleh Rekan Tim & Mentor</p>
                </div>
            </div>
        </div>

        <div class="w-full lg:w-[500px]" data-aos="zoom-in">
            <div class="flex flex-col items-center mb-8">
                <img src="{{ asset('images/logo2.png') }}" alt="Logo" class="w-14 h-14 mb-4 drop-shadow-lg">
                <span class="text-2xl font-black text-blue-600 tracking-tighter">SkillMatch</span>
            </div>

            <div class="bg-white dark:bg-slate-900 p-8 lg:p-10 rounded-[2.5rem] shadow-2xl shadow-blue-200/50 dark:shadow-none border border-white dark:border-slate-800">
                <div class="mb-8 text-center lg:text-left">
                    <h1 class="text-2xl font-extrabold text-slate-900 dark:text-white tracking-tight">Daftar Akun</h1>
                    <p class="text-slate-500 dark:text-slate-400 text-sm mt-2">Lengkapi data untuk mulai kolaborasi.</p>
                </div>

                <form action="{{ route('register.post') }}" method="POST" class="space-y-4">
                    @csrf
                    
                    <div>
                        <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-2 ml-1">Nama Lengkap</label>
                        <input type="text" name="name" required
                            class="w-full px-5 py-3.5 bg-slate-50 dark:bg-slate-800/50 border border-slate-200 dark:border-slate-700 rounded-2xl text-sm font-semibold input-transition dark:text-white"
                            placeholder="Masukkan nama lengkap">
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-2 ml-1">Email Kampus</label>
                            <input type="email" name="email" required
                                class="w-full px-5 py-3.5 bg-slate-50 dark:bg-slate-800/50 border border-slate-200 dark:border-slate-700 rounded-2xl text-sm font-semibold input-transition dark:text-white"
                                placeholder="nim@mhs.uin.ac.id">
                        </div>
                        <div>
                            <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-2 ml-1">NIM</label>
                            <input type="text" name="nim" required
                                class="w-full px-5 py-3.5 bg-slate-50 dark:bg-slate-800/50 border border-slate-200 dark:border-slate-700 rounded-2xl text-sm font-semibold input-transition dark:text-white"
                                placeholder="6020012xxx">
                        </div>
                    </div>

                    <div>
                        <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-2 ml-1">Program Studi</label>
                        <select name="prodi" required
                            class="w-full px-5 py-3.5 bg-slate-50 dark:bg-slate-800/50 border border-slate-200 dark:border-slate-700 rounded-2xl text-sm font-semibold input-transition dark:text-white appearance-none cursor-pointer">
                            <option value="">Pilih Program Studi</option>
                            <option value="Teknik Informatika">Teknik Informatika</option>
                            <option value="Sistem Informasi">Sistem Informasi</option>
                        </select>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-2 ml-1">Password</label>
                            <input type="password" name="password" required
                                class="w-full px-5 py-3.5 bg-slate-50 dark:bg-slate-800/50 border border-slate-200 dark:border-slate-700 rounded-2xl text-sm font-semibold input-transition dark:text-white"
                                placeholder="••••••••">
                        </div>
                        <div>
                            <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-2 ml-1">Konfirmasi</label>
                            <input type="password" name="password_confirmation" required
                                class="w-full px-5 py-3.5 bg-slate-50 dark:bg-slate-800/50 border border-slate-200 dark:border-slate-700 rounded-2xl text-sm font-semibold input-transition dark:text-white"
                                placeholder="••••••••">
                        </div>
                    </div>

                    <button type="submit" 
                        class="w-full bg-blue-600 hover:bg-blue-700 text-white py-4 rounded-2xl font-bold text-sm shadow-xl shadow-blue-500/20 transition-all active:scale-[0.98] mt-4 flex items-center justify-center gap-2">
                        Buat Akun Sekarang <i class="fas fa-rocket text-xs"></i>
                    </button>
                </form>

                <div class="mt-8 text-center">
                    <p class="text-slate-500 dark:text-slate-400 text-xs font-medium">
                        Sudah punya akun? 
                        <a href="{{ route('login') }}" class="text-blue-600 font-bold hover:underline ml-1">Masuk di sini</a>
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

        if (localStorage.theme === 'dark' || (!('theme' in localStorage) && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
            document.documentElement.classList.add('dark');
        } else {
            document.documentElement.classList.remove('dark');
        }
    </script>
</body>
</html>