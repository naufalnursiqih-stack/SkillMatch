@extends('layout')

@section('title', 'Notifikasi - SkillMatch')

@section('content')
<div class="bg-slate-50 dark:bg-slate-950 min-h-screen py-12 transition-colors duration-300">
    <div class="max-w-3xl mx-auto px-4">
        
        {{-- Header Section --}}
        <div class="flex flex-col md:flex-row md:items-end justify-between gap-4 mb-10">
            <div>
                <h1 class="text-4xl font-black text-slate-900 dark:text-white tracking-tight">
                    Notifikasi<span class="text-blue-600">.</span>
                </h1>
                <p class="text-sm text-slate-500 dark:text-slate-400 mt-2 font-medium">
                    Pantau aktivitas terbaru dan pesan dari tim project kamu.
                </p>
            </div>

            <div class="flex items-center gap-3">
                {{-- Fitur: Tandai Semua Dibaca --}}
                <form action="{{ route('notifications.readAll') }}" method="POST">
                    @csrf
                    <button class="text-[10px] uppercase tracking-widest font-black text-blue-600 dark:text-blue-400 hover:text-blue-700 transition-colors bg-blue-50 dark:bg-blue-500/10 px-4 py-2 rounded-lg">
                        Tandai Dibaca
                    </button>
                </form>

                {{-- Fitur: Hapus Semua --}}
                <form action="{{ route('notifications.clearAll') }}" method="POST" onsubmit="return confirm('Hapus semua notifikasi?')">
                    @csrf
                    @method('DELETE')
                    <button class="text-[10px] uppercase tracking-widest font-black text-red-500 hover:text-red-600 transition-colors bg-red-50 dark:bg-red-500/10 px-4 py-2 rounded-lg">
                        Bersihkan
                    </button>
                </form>
            </div>
        </div>

        {{-- Notifications List --}}
        <div class="space-y-3">
            @forelse(Auth::user()->notifications()->latest()->get() as $notif)
                <div class="group relative flex items-center gap-4 p-5 rounded-[1.5rem] transition-all duration-300 border 
                    {{ $notif->is_read 
                        ? 'bg-white dark:bg-slate-900 border-slate-100 dark:border-slate-800' 
                        : 'bg-white dark:bg-slate-900 border-blue-500/30 shadow-[0_0_20px_rgba(37,99,235,0.05)]' }}">
                    
                    {{-- Status Indicator --}}
                    <div class="flex-shrink-0">
                        <div class="w-10 h-10 rounded-xl flex items-center justify-center 
                            {{ $notif->is_read ? 'bg-slate-100 dark:bg-slate-800 text-slate-400' : 'bg-blue-600 text-white shadow-lg shadow-blue-500/20' }}">
                            <i class="fas {{ $notif->is_read ? 'fa-bell' : 'fa-bolt' }} text-sm"></i>
                        </div>
                    </div>

                    {{-- Content --}}
                    <div class="flex-1 min-w-0">
                        <div class="flex items-center gap-2">
                            <h3 class="text-sm font-bold truncate {{ $notif->is_read ? 'text-slate-600 dark:text-slate-400' : 'text-slate-900 dark:text-white' }}">
                                {{ $notif->title }}
                            </h3>
                            @if(!$notif->is_read)
                                <span class="w-1.5 h-1.5 rounded-full bg-blue-600 animate-pulse"></span>
                            @endif
                        </div>
                        <p class="text-xs text-slate-500 dark:text-slate-500 mt-1 line-clamp-1 leading-relaxed">
                            {{ $notif->message }}
                        </p>
                    </div>

                    {{-- Actions --}}
                    <div class="flex items-center gap-2">
                        {{-- Tombol Link --}}
                        <a href="{{ $notif->link }}" class="w-9 h-9 flex items-center justify-center rounded-xl bg-slate-50 dark:bg-slate-800 text-slate-400 hover:text-blue-600 dark:hover:text-blue-400 border border-transparent hover:border-blue-500/20 transition-all">
                            <i class="fas fa-chevron-right text-xs"></i>
                        </a>

                        {{-- Fitur: Hapus Satu Per Satu --}}
                        <form action="{{ route('notifications.destroy', $notif->id) }}" method="POST" class="opacity-0 group-hover:opacity-100 transition-opacity">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="w-9 h-9 flex items-center justify-center rounded-xl text-slate-300 hover:text-red-500 transition-colors">
                                <i class="fas fa-trash-alt text-xs"></i>
                            </button>
                        </form>
                    </div>
                </div>
            @empty
                <div class="text-center py-20 bg-white dark:bg-slate-900 rounded-[2.5rem] border border-dashed border-slate-200 dark:border-slate-800">
                    <div class="w-16 h-16 bg-slate-50 dark:bg-slate-800 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-tray text-slate-300 text-2xl"></i>
                    </div>
                    <p class="text-slate-400 text-sm font-medium">Kotak masuk kamu masih kosong.</p>
                </div>
            @endforelse
        </div>
    </div>
</div>

<style>
    /* Halus transition untuk dark mode */
    .dark body { background-color: #020617; }
</style>
@endsection