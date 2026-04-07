@extends('layout')

@section('title', 'Edit Profil')

@section('content')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

<div class="bg-slate-50 dark:bg-slate-950 min-h-screen py-10 transition-colors duration-300">
    <div class="container mx-auto px-4 max-w-6xl">
        
        <div class="flex flex-col md:flex-row gap-8">
            
            <div class="w-full md:w-1/3 lg:w-1/4">
                <div class="bg-white dark:bg-slate-900 rounded-3xl shadow-sm border border-slate-200 dark:border-slate-800 overflow-hidden sticky top-6">
                    <div class="p-8 text-center border-b border-slate-100 dark:border-slate-800">
                        <div class="relative inline-block group mb-4">
                            <div class="w-28 h-28 rounded-full overflow-hidden shadow-lg border-4 border-slate-50 dark:border-slate-800">
                                @if($user->avatar)
                                    <img id="sidebar-preview" src="{{ asset('storage/' . $user->avatar) }}" class="w-full h-full object-cover">
                                @else
                                    <div id="sidebar-placeholder" class="w-full h-full bg-gradient-to-br from-blue-600 to-indigo-700 flex items-center justify-center text-white text-4xl font-bold">
                                        {{ substr($user->name, 0, 1) }}
                                    </div>
                                    <img id="sidebar-preview" src="" class="w-full h-full object-cover hidden">
                                @endif
                            </div>
                            <div class="absolute -bottom-1 -right-1 bg-green-500 w-6 h-6 rounded-full border-4 border-white dark:border-slate-900 shadow-sm"></div>
                        </div>
                        <h2 class="text-xl font-extrabold text-slate-800 dark:text-white tracking-tight">{{ $user->name }}</h2>
                        <p class="text-xs text-slate-500 dark:text-slate-400 font-medium mt-1 uppercase tracking-wider">{{ $user->prodi ?? 'Mahasiswa' }}</p>
                    </div>

                    <nav class="p-4">
                        <ul class="space-y-2">
                            @php 
                                $tabs = [
                                    ['id' => 'profil', 'icon' => 'fa-user-circle', 'label' => 'Biodata Diri'],
                                    ['id' => 'skills', 'icon' => 'fa-tools', 'label' => 'Keahlian / Skills'],
                                    ['id' => 'portfolio', 'icon' => 'fa-briefcase', 'label' => 'Portofolio'],
                                    ['id' => 'experience', 'icon' => 'fa-history', 'label' => 'Pengalaman'],
                                    ['id' => 'interests', 'icon' => 'fa-heart', 'label' => 'Minat & Hobby'],
                                ];
                            @endphp
                            @foreach($tabs as $tab)
                                <li>
                                    <button onclick="showTab('{{ $tab['id'] }}')" id="tab-{{ $tab['id'] }}" 
                                        class="tab-button w-full flex items-center justify-between px-4 py-3 rounded-2xl font-bold transition-all duration-200 text-slate-500 dark:text-slate-400 hover:bg-slate-50 dark:hover:bg-slate-800 group">
                                        <div class="flex items-center gap-3">
                                            <i class="fas {{ $tab['icon'] }} text-lg opacity-70 group-hover:text-blue-600 dark:group-hover:text-blue-500"></i>
                                            <span class="text-sm">{{ $tab['label'] }}</span>
                                        </div>
                                        <i class="fas fa-chevron-right text-[10px] opacity-0 group-hover:opacity-100 transition-all"></i>
                                    </button>
                                </li>
                            @endforeach
                        </ul>
                    </nav>
                </div>
            </div>

            <div class="w-full md:w-2/3 lg:w-3/4">
                
                <div id="content-profil" class="tab-content animate-fade-in">
                    <div class="bg-white dark:bg-slate-900 rounded-3xl shadow-sm border border-slate-200 dark:border-slate-800 overflow-hidden">
                        <div class="p-8 border-b border-slate-100 dark:border-slate-800">
                            <h3 class="text-2xl font-black text-slate-800 dark:text-white">Biodata Diri</h3>
                            <p class="text-slate-500 dark:text-slate-400 text-sm mt-1">Informasi utama profil profesional Anda.</p>
                        </div>
                        
                        <form action="{{ route('profile.update') }}" method="POST" enctype="multipart/form-data" class="p-8 space-y-8">
                            @csrf
                            
                            <div class="flex items-center gap-6 p-6 bg-slate-50 dark:bg-slate-800/50 rounded-3xl border border-slate-100 dark:border-slate-800">
                                <div class="relative w-20 h-20">
                                    <img id="preview-photo" src="{{ $user->avatar ? asset('storage/' . $user->avatar) : 'https://ui-avatars.com/api/?name='.urlencode($user->name).'&background=E0E7FF&color=4338CA' }}" 
                                         class="w-20 h-20 rounded-full object-cover shadow-sm border-2 border-white dark:border-slate-700">
                                    <label for="avatar" class="absolute -bottom-1 -right-1 bg-blue-600 text-white w-7 h-7 rounded-full flex items-center justify-center cursor-pointer hover:bg-blue-700 shadow-lg border border-white dark:border-slate-800">
                                        <i class="fas fa-camera text-[10px]"></i>
                                        <input type="file" name="avatar" id="avatar" class="hidden" onchange="previewImage(event)">
                                    </label>
                                </div>
                                <div>
                                    <h4 class="text-sm font-bold text-slate-800 dark:text-white">Ubah Foto Profil</h4>
                                    <p class="text-xs text-slate-500 dark:text-slate-400 mt-1">Maksimum 2MB (JPG atau PNG).</p>
                                </div>
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div class="group-input relative border border-slate-200 dark:border-slate-800 rounded-2xl p-3 focus-within:border-blue-500 transition-all bg-white dark:bg-slate-900">
                                    <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1 ml-1">Nama Lengkap*</label>
                                    <input type="text" name="name" value="{{ $user->name }}" class="w-full bg-transparent border-0 p-0 text-slate-800 dark:text-white font-bold focus:ring-0 sm:text-sm" required>
                                </div>

                                <div class="group-input relative border border-slate-200 dark:border-slate-800 rounded-2xl p-3 focus-within:border-blue-500 transition-all bg-white dark:bg-slate-900">
                                    <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1 ml-1">NIM*</label>
                                    <input type="text" name="nim" value="{{ $user->nim }}" class="w-full bg-transparent border-0 p-0 text-slate-800 dark:text-white font-bold focus:ring-0 sm:text-sm" required>
                                </div>

                                <div class="group-input relative border border-slate-200 dark:border-slate-800 rounded-2xl p-3 focus-within:border-blue-500 transition-all bg-white dark:bg-slate-900">
                                    <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1 ml-1">Program Studi*</label>
                                    <input type="text" name="prodi" value="{{ $user->prodi }}" class="w-full bg-transparent border-0 p-0 text-slate-800 dark:text-white font-bold focus:ring-0 sm:text-sm" required>
                                </div>

                                <div class="group-input relative border border-slate-200 dark:border-slate-800 rounded-2xl p-3 focus-within:border-blue-500 transition-all bg-white dark:bg-slate-900">
                                    <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1 ml-1">Nomor Telepon</label>
                                    <input type="text" name="phone" value="{{ $user->phone }}" class="w-full bg-transparent border-0 p-0 text-slate-800 dark:text-white font-bold focus:ring-0 sm:text-sm">
                                </div>

                                <div class="group-input relative border border-slate-200 dark:border-slate-800 rounded-2xl p-3 focus-within:border-blue-500 transition-all bg-white dark:bg-slate-900">
                                    <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1 ml-1">Github Username</label>
                                    <input type="text" name="github_username" value="{{ $user->github_username }}" placeholder="username" class="w-full bg-transparent border-0 p-0 text-slate-800 dark:text-white font-bold focus:ring-0 sm:text-sm">
                                </div>

                                <div class="group-input relative border border-slate-200 dark:border-slate-800 rounded-2xl p-3 focus-within:border-blue-500 transition-all bg-white dark:bg-slate-900">
                                    <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1 ml-1">Linkedin URL</label>
                                    <input type="url" name="linkedin_url" value="{{ $user->linkedin_url }}" placeholder="https://linkedin.com/in/..." class="w-full bg-transparent border-0 p-0 text-slate-800 dark:text-white font-bold focus:ring-0 sm:text-sm">
                                </div>

                                <div class="md:col-span-2 group-input relative border border-slate-200 dark:border-slate-800 rounded-2xl p-3 focus-within:border-blue-500 transition-all bg-white dark:bg-slate-900">
                                    <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1 ml-1">Bio Ringkas</label>
                                    <textarea name="bio" rows="3" class="w-full bg-transparent border-0 p-0 text-slate-800 dark:text-white font-medium focus:ring-0 sm:text-sm">{{ $user->bio }}</textarea>
                                </div>
                            </div>

                            <div class="flex justify-end pt-4">
                                <button type="submit" class="bg-blue-600 hover:bg-slate-900 dark:hover:bg-black text-white font-bold px-12 py-4 rounded-2xl transition-all shadow-lg flex items-center gap-3">
                                    <span>Simpan Perubahan</span>
                                    <i class="fas fa-check text-xs"></i>
                                </button>
                            </div>
                        </form>
                    </div>
                </div>

                <div id="content-skills" class="tab-content hidden animate-fade-in">
                    <div class="bg-white dark:bg-slate-900 rounded-3xl shadow-sm border border-slate-200 dark:border-slate-800 overflow-hidden">
                        <div class="p-8 border-b border-slate-100 dark:border-slate-800">
                            <h3 class="text-2xl font-black text-slate-800 dark:text-white">Keahlian & Skills</h3>
                        </div>
                        <form action="{{ route('profile.skills') }}" method="POST" class="p-8">
                            @csrf
                            <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                                {{-- PERBAIKAN: Menggunakan data dinamis $allSkills dan value ID --}}
                                @foreach($allSkills as $skill)
                                <label class="cursor-pointer">
                                    <input type="checkbox" name="skills[]" value="{{ $skill->id }}" class="hidden peer" 
                                        {{ $user->skills->contains($skill->id) ? 'checked' : '' }}>
                                    <div class="p-4 border border-slate-200 dark:border-slate-800 rounded-2xl text-center font-bold text-slate-600 dark:text-slate-400 peer-checked:bg-blue-50 dark:peer-checked:bg-blue-900/30 peer-checked:border-blue-600 dark:peer-checked:border-blue-500 peer-checked:text-blue-600 dark:peer-checked:text-blue-400 transition-all">
                                        {{ $skill->name }}
                                    </div>
                                </label>
                                @endforeach
                            </div>
                            <button type="submit" class="mt-8 w-full bg-slate-900 dark:bg-blue-600 text-white font-bold py-4 rounded-2xl hover:bg-blue-800 transition-all">Update Skills</button>
                        </form>
                    </div>
                </div>

                <div id="content-portfolio" class="tab-content hidden animate-fade-in">
                    <div class="bg-white dark:bg-slate-900 rounded-3xl shadow-sm border border-slate-200 dark:border-slate-800 p-8">
                        <div class="flex justify-between items-center mb-6">
                            <h3 class="text-2xl font-black text-slate-800 dark:text-white">Portofolio</h3>
                            <button class="bg-blue-600 text-white text-xs font-bold px-4 py-2 rounded-xl">+ Tambah Project</button>
                        </div>
                        <div class="grid grid-cols-1 gap-4">
                            @forelse($user->portfolios as $portfolio)
                                <div class="p-6 border border-slate-100 dark:border-slate-800 bg-slate-50 dark:bg-slate-800/30 rounded-2xl flex justify-between items-center">
                                    <div>
                                        <h4 class="font-bold text-slate-800 dark:text-white">{{ $portfolio->title }}</h4>
                                        <p class="text-sm text-slate-500 dark:text-slate-400">{{ Str::limit($portfolio->description, 50) }}</p>
                                    </div>
                                    <form action="{{ route('portfolio.destroy', $portfolio->id) }}" method="POST">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="text-red-500 hover:text-red-700"><i class="fas fa-trash"></i></button>
                                    </form>
                                </div>
                            @empty
                                <p class="text-center text-slate-400 py-10">Belum ada portofolio.</p>
                            @endforelse
                        </div>
                    </div>
                </div>

                <div id="content-experience" class="tab-content hidden animate-fade-in">
                    <div class="bg-white dark:bg-slate-900 rounded-3xl shadow-sm border border-slate-200 dark:border-slate-800 p-8">
                        <h3 class="text-2xl font-black text-slate-800 dark:text-white mb-6">Pengalaman Pengorganisasian / Kerja</h3>
                        <form action="{{ route('experience.store') }}" method="POST" class="space-y-4">
                            @csrf
                            <input type="text" name="position" placeholder="Posisi (Contoh: Web Developer)" class="w-full bg-transparent border border-slate-200 dark:border-slate-800 rounded-xl p-3 text-sm dark:text-white" required>
                            <input type="text" name="company_or_project" placeholder="Instansi / Nama Project" class="w-full bg-transparent border border-slate-200 dark:border-slate-800 rounded-xl p-3 text-sm dark:text-white" required>
                            <textarea name="description" placeholder="Deskripsi singkat tugas Anda" class="w-full bg-transparent border border-slate-200 dark:border-slate-800 rounded-xl p-3 text-sm dark:text-white" rows="2"></textarea>
                            <button type="submit" class="bg-slate-800 dark:bg-blue-600 text-white font-bold px-6 py-3 rounded-xl w-full">Simpan Pengalaman</button>
                        </form>
                    </div>
                </div>

                <div id="content-interests" class="tab-content hidden animate-fade-in">
                    <div class="bg-white dark:bg-slate-900 rounded-3xl shadow-sm border border-slate-200 dark:border-slate-800 p-8">
                        <h3 class="text-2xl font-black text-slate-800 dark:text-white mb-6">Minat & Hobby</h3>
                        <form action="{{ route('interests.update') }}" method="POST">
                            @csrf
                            <div class="flex flex-wrap gap-3">
                                @foreach($interests as $interest)
                                    <label class="cursor-pointer">
                                        <input type="checkbox" name="interests[]" value="{{ $interest->id }}" class="hidden peer" {{ $user->interests->contains($interest->id) ? 'checked' : '' }}>
                                        <div class="px-6 py-2 border border-slate-200 dark:border-slate-800 rounded-full text-sm font-bold text-slate-500 dark:text-slate-400 peer-checked:bg-blue-600 peer-checked:text-white peer-checked:border-blue-600 transition-all">
                                            {{ $interest->name }}
                                        </div>
                                    </label>
                                @endforeach
                            </div>
                            <button type="submit" class="mt-8 bg-blue-600 text-white font-bold px-8 py-3 rounded-xl">Simpan Minat</button>
                        </form>
                    </div>
                </div>

            </div>
        </div>
    </div>
</div>

<style>
    @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap');
    body { font-family: 'Plus Jakarta Sans', sans-serif; }
    
    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(10px); }
        to { opacity: 1; transform: translateY(0); }
    }
    .animate-fade-in { animation: fadeIn 0.4s ease-out forwards; }

    .tab-button.active {
        background-color: #f1f5f9;
        color: #1e40af;
        box-shadow: inset 4px 0 0 -1px #1e40af;
    }
    
    .dark .tab-button.active {
        background-color: #1e293b;
        color: #3b82f6;
        box-shadow: inset 4px 0 0 -1px #3b82f6;
    }
    .tab-button.active i { color: #1e40af; opacity: 1; }
    .dark .tab-button.active i { color: #3b82f6; }
</style>

<script>
function showTab(tab) {
    document.querySelectorAll('.tab-content').forEach(el => el.classList.add('hidden'));
    document.querySelectorAll('.tab-button').forEach(el => el.classList.remove('active'));
    
    const target = document.getElementById('content-' + tab);
    if(target) target.classList.remove('hidden');
    
    const activeBtn = document.getElementById('tab-' + tab);
    if(activeBtn) activeBtn.classList.add('active');
}

function previewImage(event) {
    const reader = new FileReader();
    reader.onload = function(){
        const output = document.getElementById('preview-photo');
        output.src = reader.result;

        const sidebarOutput = document.getElementById('sidebar-preview');
        const sidebarPlaceholder = document.getElementById('sidebar-placeholder');
        
        if(sidebarOutput) {
            sidebarOutput.src = reader.result;
            sidebarOutput.classList.remove('hidden');
        }
        if(sidebarPlaceholder) {
            sidebarPlaceholder.classList.add('hidden');
        }
    };
    reader.readAsDataURL(event.target.files[0]);
}

document.addEventListener('DOMContentLoaded', () => showTab('profil'));
</script>
@endsection