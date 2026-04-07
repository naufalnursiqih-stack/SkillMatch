@extends('layout')

@section('title', 'Project Chat: ' . $project->title)

@section('content')
<div class="bg-slate-50 dark:bg-slate-950 min-h-screen py-10 transition-colors duration-300">
    {{-- Inisialisasi Alpine.js untuk Group Chat --}}
    <div class="max-w-5xl mx-auto px-4" 
         x-data="{
            chats: {{ json_encode($chats->map(function($c) {
                return [
                    'id' => $c->id,
                    'user_id' => $c->user_id,
                    'user_name' => $c->user->name,
                    {{-- Format Avatar User --}}
                    'user_avatar' => $c->user->avatar ? asset('storage/' . $c->user->avatar) : null,
                    {{-- Route Profil User --}}
                    'profile_url' => route('user.profile', $c->user->id),
                    'message' => (string)$c->message,
                    'formatted_time' => $c->created_at->format('H:i')
                ];
            })) }},
            myId: {{ Auth::id() }},
            projectId: {{ $project->id }},
            newMessage: '',
            sending: false,
            
            init() {
                this.scrollToBottom();
            },

            async sendMessage() {
                if (!this.newMessage.trim() || this.sending) return;
                
                this.sending = true;
                const messageText = this.newMessage;

                try {
                    const response = await fetch(`/chat/project/${this.projectId}`, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': '{{ csrf_token() }}'
                        },
                        body: JSON.stringify({ message: messageText })
                    });

                    if (response.ok) {
                        const result = await response.json();
                        {{-- Tambahkan pesan baru dengan data user kita sendiri --}}
                        this.chats.push({
                            id: result.id,
                            user_id: result.user_id,
                            user_name: '{{ Auth::user()->name }}',
                            user_avatar: '{{ Auth::user()->avatar ? asset('storage/' . Auth::user()->avatar) : null }}',
                            profile_url: '{{ route('user.profile', Auth::id()) }}',
                            message: result.message,
                            formatted_time: result.formatted_time
                        });
                        this.newMessage = '';
                        this.scrollToBottom();
                    }
                } catch (e) {
                    console.error('Gagal mengirim:', e);
                } finally {
                    this.sending = false;
                }
            },

            async deleteChat(id, type) {
                if(!confirm('Apakah Anda yakin ingin menghapus pesan ini?')) return;

                try {
                    const response = await fetch(`/chat/${id}/delete?type=${type}`, {
                        method: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': '{{ csrf_token() }}',
                            'Accept': 'application/json'
                        }
                    });

                    if (response.ok) {
                        this.chats = this.chats.filter(c => c.id !== id);
                    }
                } catch (e) {
                    console.error('Error delete:', e);
                }
            },

            scrollToBottom() {
                this.$nextTick(() => {
                    const el = this.$refs.chatContainer;
                    if (el) {
                        el.scrollTop = el.scrollHeight;
                    }
                });
            }
         }">
        
        <div class="bg-white dark:bg-slate-900 rounded-[2.5rem] shadow-2xl overflow-hidden border border-slate-100 dark:border-slate-800 transition-colors duration-300">
            
           {{-- Header Chat --}}
            <div class="p-6 border-b border-slate-100 dark:border-slate-800 flex items-center justify-between bg-white/50 dark:bg-slate-900/50 backdrop-blur-md sticky top-0 z-10">
                <div class="flex items-center space-x-4">
                    {{-- BAGIAN YANG DIUBAH: Menggunakan history.back() agar kembali ke halaman sebelumnya --}}
                    <a href="javascript:history.back()" class="w-10 h-10 flex items-center justify-center rounded-full text-slate-400 hover:bg-slate-100 dark:hover:bg-slate-800 transition-all">
                        <i class="fas fa-arrow-left text-lg"></i>
                    </a>
                    
                    <div class="w-12 h-12 bg-blue-600 rounded-full flex items-center justify-center text-white shadow-lg flex-shrink-0">
                        <i class="fas fa-project-diagram text-xl"></i>
                    </div>
                    
                    <div>
                        <h1 class="text-lg font-bold text-slate-900 dark:text-white line-clamp-1">{{ $project->title }}</h1>
                        <p class="text-[9px] uppercase tracking-[0.2em] text-blue-600 dark:text-blue-400 font-black">TEAM CHAT WORKSPACE</p>
                    </div>
                </div>
            </div>
            {{-- Chat Container (Auto Scroll) --}}
            <div x-ref="chatContainer" id="chat-container" class="h-[550px] overflow-y-auto p-6 space-y-6 bg-slate-50/30 dark:bg-slate-950/20 custom-scrollbar">
                
                <template x-for="chat in chats" :key="chat.id">
                    {{-- Atur Layout: Fleksibel berdasarkan pengirim --}}
                    <div class="flex items-start gap-3 group" :class="chat.user_id == myId ? 'justify-end' : 'justify-start'">
                        
                        {{-- FOTO PROFIL (Hanya muncul jika bukan pesan kita) --}}
                        <template x-if="chat.user_id != myId">
                            <a :href="chat.profile_url" class="relative w-9 h-9 flex-shrink-0 mt-0.5" title="Kunjungi profil">
                                {{-- Gunakan foto asli atau ui-avatars --}}
                                <img :src="chat.user_avatar ? chat.user_avatar : `https://ui-avatars.com/api/?name=${urlencode(chat.user_name)}&background=2251D6&color=fff&rounded=true`" 
                                     class="w-full h-full object-cover border-2 border-white dark:border-slate-700 shadow-sm rounded-full active:scale-95 transition-transform">
                            </a>
                        </template>

                        {{-- Bubble Chat & Info User --}}
                        <div class="flex flex-col" :class="chat.user_id == myId ? 'items-end' : 'items-start'">
                            
                            {{-- Nama Pengirim (Hanya jika bukan pesan kita) --}}
                            <span x-show="chat.user_id != myId" class="text-[10px] font-bold text-slate-400 mb-1 ml-1 uppercase tracking-wider" x-text="chat.user_name"></span>

                            <div class="flex items-center gap-2" :class="chat.user_id == myId ? 'flex-row-reverse' : ''">
                                {{-- Bubble --}}
                                <div class="relative p-4 shadow-sm" 
                                     :class="chat.user_id == myId 
                                        ? 'bg-blue-600 text-white rounded-2xl rounded-tr-none shadow-lg shadow-blue-500/20' 
                                        : 'bg-white dark:bg-slate-800 text-slate-800 dark:text-slate-200 rounded-2xl rounded-tl-none border border-slate-100 dark:border-slate-700'">
                                    
                                    <p class="text-sm leading-relaxed" x-text="chat.message"></p>
                                    <p class="text-[9px] mt-2 font-medium text-right opacity-70" x-text="chat.formatted_time"></p>

                                    {{-- Menu Hapus --}}
                                    <div class="absolute top-0 opacity-0 group-hover:opacity-100 transition-opacity duration-200"
                                         :class="chat.user_id == myId ? '-left-10' : '-right-10'">
                                        <div x-data="{ openOpt: false }" class="relative">
                                            <button @click="openOpt = !openOpt" class="p-2 text-slate-400 hover:text-red-500">
                                                <i class="fas fa-ellipsis-v text-xs"></i>
                                            </button>
                                            
                                            <div x-show="openOpt" @click.away="openOpt = false" x-cloak
                                                 class="absolute z-20 bg-white dark:bg-slate-800 border border-slate-100 dark:border-slate-700 rounded-xl shadow-xl w-36 py-2 mt-1"
                                                 :class="chat.user_id == myId ? 'left-0' : 'right-0'">
                                                
                                                <button @click="deleteChat(chat.id, 'self')" class="w-full text-left px-4 py-2 text-xs hover:bg-slate-50 dark:hover:bg-slate-700 transición-colors">
                                                    <i class="fas fa-trash-alt mr-2"></i> Hapus Pesan
                                                </button>

                                                <template x-if="chat.user_id == myId">
                                                    <button @click="deleteChat(chat.id, 'all')" class="w-full text-left px-4 py-2 text-xs text-red-500 hover:bg-red-50 dark:hover:bg-red-900/20 transición-colors">
                                                        <i class="fas fa-users-slash mr-2"></i> Hapus Semua
                                                    </button>
                                                </template>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>
                </template>

                <div x-show="chats.length === 0" class="text-center py-20" x-cloak>
                    <div class="w-20 h-20 bg-slate-100 dark:bg-slate-800 rounded-full flex items-center justify-center mx-auto mb-4 rotate-6 transition-transform hover:rotate-0">
                        <i class="fas fa-comments text-slate-300 text-3xl"></i>
                    </div>
                    <p class="text-slate-400 text-sm italic">Belum ada diskusi di project ini. Ayo sapa tim SkillMatch kamu!</p>
                </div>
            </div>

            {{-- Input Area (No Refresh) --}}
            <div class="p-6 bg-white dark:bg-slate-900 border-t border-slate-100 dark:border-slate-800 transition-colors duration-300">
                <form @submit.prevent="sendMessage" class="flex items-center gap-4">
                    <input x-model="newMessage" type="text" required placeholder="Ketik pesan ke tim project..." 
                           class="flex-1 bg-slate-100 dark:bg-slate-800 border-none rounded-2xl px-6 py-4 text-sm text-slate-900 dark:text-white focus:ring-2 focus:ring-blue-600 focus:bg-white outline-none transition-all">
                    
                    <button type="submit" :disabled="sending || !newMessage.trim()"
                            class="bg-blue-600 hover:bg-blue-700 disabled:bg-slate-300 text-white w-14 h-14 rounded-2xl flex items-center justify-center transition-all active:scale-95 shadow-lg shadow-blue-500/30">
                        <i class="fas fa-paper-plane" x-show="!sending"></i>
                        <i class="fas fa-spinner fa-spin" x-cloak x-show="sending"></i>
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<style>
    [x-cloak] { display: none !important; }
    .custom-scrollbar::-webkit-scrollbar { width: 4px; }
    .custom-scrollbar::-webkit-scrollbar-thumb { background: #e2e8f0; border-radius: 10px; }
    .dark .custom-scrollbar::-webkit-scrollbar-thumb { background: #1e293b; }
    
    /* Sedikit animasi hover untuk profil */
    a.relative:hover img {
        transform: scale(1.05);
    }
</style>
@endsection