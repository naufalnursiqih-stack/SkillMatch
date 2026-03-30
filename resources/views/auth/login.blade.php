<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - SkillMatch</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script>
        tailwind.config = { darkMode: 'class' }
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
            
            <div class="text-center mb-10">
                <div class="inline-flex items-center justify-center w-20 h-20 p-4 bg-white dark:bg-slate-900 rounded-[2rem] shadow-xl shadow-blue-100 dark:shadow-none mb-6 border border-gray-100 dark:border-slate-800 transition-transform hover:scale-110">
                    <img src="{{ asset('images/logo2.png') }}" alt="Logo Skill Match" class="w-full h-full object-contain">
                </div>
                
                <h2 class="text-3xl font-extrabold text-gray-900 dark:text-white tracking-tight">
                    Selamat<span class="text-blue-600"> Datang</span>
                </h2>
                <p class="mt-2 text-gray-500 dark:text-gray-400 font-medium">
                    Masuk ke akun SkillMatch Anda
                </p>
            </div>

            <div class="bg-white dark:bg-slate-900 rounded-[2.5rem] shadow-sm border border-gray-100 dark:border-slate-800 p-8 sm:p-10 transition-all">
                
                @if($errors->any())
                <div class="mb-6 p-4 bg-red-50 dark:bg-red-900/20 border-l-4 border-red-500 rounded-r-xl">
                    <ul class="text-xs text-red-600 dark:text-red-400 space-y-1">
                        @foreach($errors->all() as $error)
                            <li><i class="fas fa-exclamation-circle mr-1"></i> {{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
                @endif

                <form action="{{ route('login.post') }}" method="POST" class="space-y-6">
                    @csrf
                    
                    <div>
                        <label class="block text-xs font-bold text-gray-700 dark:text-gray-300 uppercase tracking-wider mb-2 ml-1">Email</label>
                        <div class="relative group">
                            <span class="absolute inset-y-0 left-0 pl-4 flex items-center text-gray-400 group-focus-within:text-blue-600 transition-colors">
                                <i class="far fa-envelope"></i>
                            </span>
                            <input type="email" name="email" value="{{ old('email') }}" required
                                class="custom-input w-full pl-11 pr-4 py-4 bg-gray-50 dark:bg-slate-800 border border-gray-200 dark:border-slate-700 rounded-2xl text-sm focus:outline-none focus:border-blue-600 dark:text-white transition-all"
                                placeholder="nama@email.com">
                        </div>
                    </div>

                    <div>
                        <div class="flex justify-between items-center mb-2 ml-1">
                            <label class="block text-xs font-bold text-gray-700 dark:text-gray-300 uppercase tracking-wider">Password</label>
                            <a href="#" class="text-xs font-bold text-blue-600 dark:text-blue-400 hover:underline">Lupa?</a>
                        </div>
                        <div class="relative group">
                            <span class="absolute inset-y-0 left-0 pl-4 flex items-center text-gray-400 group-focus-within:text-blue-600 transition-colors">
                                <i class="far fa-lock"></i>
                            </span>
                            <input type="password" name="password" required
                                class="custom-input w-full pl-11 pr-4 py-4 bg-gray-50 dark:bg-slate-800 border border-gray-200 dark:border-slate-700 rounded-2xl text-sm focus:outline-none focus:border-blue-600 dark:text-white transition-all"
                                placeholder="••••••••">
                        </div>
                    </div>

                    <div class="flex items-center">
                        <input type="checkbox" id="remember" name="remember"
                            class="w-5 h-5 text-blue-600 border-gray-300 dark:border-slate-700 rounded-lg focus:ring-blue-500 bg-gray-50 dark:bg-slate-800">
                        <label for="remember" class="ml-3 text-sm text-gray-600 dark:text-gray-400 font-medium select-none cursor-pointer">
                            Tetap masuk selama 30 hari
                        </label>
                    </div>

                    <button type="submit" 
                        class="w-full bg-blue-600 hover:bg-blue-700 text-white py-4 rounded-2xl font-bold text-sm shadow-lg shadow-blue-200 dark:shadow-none transition-all active:scale-[0.98]">
                        Masuk ke Dashboard
                    </button>
                </form>

                <div class="mt-8 text-center text-sm">
                    <span class="text-gray-500 dark:text-gray-400">Belum bergabung?</span>
                    <a href="{{ route('register') }}" class="ml-1 text-blue-600 dark:text-blue-400 font-bold hover:underline">Daftar sekarang</a>
                </div>
            </div>

            <div class="mt-10 flex flex-col items-center space-y-4">
                <p class="text-gray-400 dark:text-gray-500 text-xs font-medium flex items-center">
                    <i class="fas fa-shield-halved mr-2 text-blue-500/50"></i>
                    Secure Login Powered by SkillMatch Engine
                </p>
                
                <button onclick="document.documentElement.classList.toggle('dark')" 
                    class="p-3 bg-white dark:bg-slate-900 rounded-full shadow-sm border border-gray-100 dark:border-slate-800 text-gray-500 dark:text-gray-400 hover:text-blue-600 transition-colors">
                    <i class="fas fa-circle-half-stroke"></i>
                </button>
            </div>

        </div>
    </div>
</body>
</html>