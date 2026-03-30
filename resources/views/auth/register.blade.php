<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - SkillMatch</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script>
        // Konfigurasi Tailwind untuk Dark Mode
        tailwind.config = {
            darkMode: 'class',
        }
    </script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap');
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        
        .custom-input:focus {
            box-shadow: 0 0 0 4px rgba(37, 99, 235, 0.1);
        }
    </style>
</head>
<body class="bg-gray-50 dark:bg-slate-950 transition-colors duration-300">
    <div class="min-h-screen flex items-center justify-center py-12 px-4 sm:px-6 lg:px-8">
        <div class="max-w-md w-full">
            
            <div class="text-center mb-8">
                <div class="inline-flex items-center justify-center w-20 h-20 p-4 bg-white dark:bg-slate-900 rounded-[2rem] shadow-xl shadow-blue-100 dark:shadow-none mb-6 border border-gray-100 dark:border-slate-800 transition-transform hover:scale-105">
                    <img src="{{ asset('images/logo2.png') }}" alt="Logo" class="w-full h-full object-contain">
                </div>
                
                <h2 class="text-3xl font-extrabold text-gray-900 dark:text-white tracking-tight">
                    Skill<span class="text-blue-600">Match</span>
                </h2>
                <p class="mt-2 text-gray-500 dark:text-gray-400 font-medium text-sm">
                    Mulai perjalanan kolaborasimu hari ini
                </p>
            </div>

            <div class="bg-white dark:bg-slate-900 rounded-[2.5rem] shadow-sm border border-gray-100 dark:border-slate-800 p-8 sm:p-10">
                
                @if($errors->any())
                <div class="mb-6 p-4 bg-red-50 dark:bg-red-900/20 border-l-4 border-red-500 rounded-r-xl">
                    <ul class="text-xs text-red-600 dark:text-red-400 space-y-1">
                        @foreach($errors->all() as $error)
                            <li><i class="fas fa-exclamation-circle mr-1"></i> {{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
                @endif

                <form action="{{ route('register.post') }}" method="POST" class="space-y-5 text-left">
                    @csrf
                    
                    <div>
                        <label class="block text-xs font-bold text-gray-700 dark:text-gray-300 uppercase tracking-wider mb-2 ml-1">Nama Lengkap</label>
                        <div class="relative">
                            <span class="absolute inset-y-0 left-0 pl-4 flex items-center text-gray-400">
                                <i class="far fa-user"></i>
                            </span>
                            <input type="text" name="name" value="{{ old('name') }}" required
                                class="custom-input w-full pl-11 pr-4 py-3 bg-gray-50 dark:bg-slate-800 border border-gray-200 dark:border-slate-700 rounded-2xl text-sm focus:outline-none focus:border-blue-600 dark:text-white transition-all"
                                placeholder="A. Naufal Nur Fiqih">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 gap-5">
                        <div>
                            <label class="block text-xs font-bold text-gray-700 dark:text-gray-300 uppercase tracking-wider mb-2 ml-1">Email Kampus</label>
                            <div class="relative">
                                <span class="absolute inset-y-0 left-0 pl-4 flex items-center text-gray-400">
                                    <i class="far fa-envelope"></i>
                                </span>
                                <input type="email" name="email" value="{{ old('email') }}" required
                                    class="custom-input w-full pl-11 pr-4 py-3 bg-gray-50 dark:bg-slate-800 border border-gray-200 dark:border-slate-700 rounded-2xl text-sm focus:outline-none focus:border-blue-600 dark:text-white transition-all"
                                    placeholder="nama@mhs.uin-alauddin.ac.id">
                            </div>
                        </div>
                        
                        <div>
                            <label class="block text-xs font-bold text-gray-700 dark:text-gray-300 uppercase tracking-wider mb-2 ml-1">NIM</label>
                            <div class="relative">
                                <span class="absolute inset-y-0 left-0 pl-4 flex items-center text-gray-400">
                                    <i class="far fa-id-card"></i>
                                </span>
                                <input type="text" name="nim" value="{{ old('nim') }}" required
                                    class="custom-input w-full pl-11 pr-4 py-3 bg-gray-50 dark:bg-slate-800 border border-gray-200 dark:border-slate-700 rounded-2xl text-sm focus:outline-none focus:border-blue-600 dark:text-white transition-all"
                                    placeholder="6020012xxxx">
                            </div>
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-gray-700 dark:text-gray-300 uppercase tracking-wider mb-2 ml-1">Program Studi</label>
                        <select name="prodi" required
                            class="w-full px-4 py-3 bg-gray-50 dark:bg-slate-800 border border-gray-200 dark:border-slate-700 rounded-2xl text-sm focus:outline-none focus:border-blue-600 dark:text-white transition-all appearance-none cursor-pointer">
                            <option value="">Pilih Program Studi</option>
                            <option value="Teknik Informatika">Teknik Informatika</option>
                            <option value="Sistem Informasi">Sistem Informasi</option>
                            <option value="Desain Komunikasi Visual">Desain Komunikasi Visual</option>
                        </select>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-bold text-gray-700 dark:text-gray-300 uppercase tracking-wider mb-2 ml-1">Password</label>
                            <input type="password" name="password" required
                                class="custom-input w-full px-4 py-3 bg-gray-50 dark:bg-slate-800 border border-gray-200 dark:border-slate-700 rounded-2xl text-sm focus:outline-none focus:border-blue-600 dark:text-white transition-all"
                                placeholder="••••••">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-gray-700 dark:text-gray-300 uppercase tracking-wider mb-2 ml-1">Konfirmasi</label>
                            <input type="password" name="password_confirmation" required
                                class="custom-input w-full px-4 py-3 bg-gray-50 dark:bg-slate-800 border border-gray-200 dark:border-slate-700 rounded-2xl text-sm focus:outline-none focus:border-blue-600 dark:text-white transition-all"
                                placeholder="••••••">
                        </div>
                    </div>

                    <button type="submit" 
                        class="w-full bg-blue-600 hover:bg-blue-700 text-white py-4 rounded-2xl font-bold text-sm shadow-lg shadow-blue-200 dark:shadow-none transition-all active:scale-[0.98] mt-4">
                        Buat Akun Sekarang
                    </button>
                </form>

                <div class="mt-8 text-center text-sm">
                    <span class="text-gray-500 dark:text-gray-400">Sudah punya akun?</span>
                    <a href="{{ route('login') }}" class="ml-1 text-blue-600 dark:text-blue-400 font-bold hover:underline">Masuk</a>
                </div>
            </div>
            
            <div class="mt-8 flex justify-center">
                <button onclick="document.documentElement.classList.toggle('dark')" class="p-3 bg-white dark:bg-slate-900 rounded-full shadow-sm border border-gray-100 dark:border-slate-800 text-gray-500 dark:text-gray-400">
                    <i class="fas fa-circle-half-stroke"></i>
                </button>
            </div>

        </div>
    </div>
</body>
</html>