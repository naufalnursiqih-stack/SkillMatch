@extends('layout')

@section('title', 'Chat dengan ' . $receiver->name)

@section('content')
<div class="bg-slate-50 dark:bg-slate-950 min-h-screen py-10 transition-colors duration-300">
    {{-- Inisialisasi Alpine.js langsung di x-data untuk stabilitas --}}
    <div class="max-w-4xl mx-auto px-4" 
         x-data="{
            chats: {{ json_encode($chats->map(function($c) {
                return [
                    'id' => $c->id,
                    'user_id' => $c->user_id,
                    'message' => (string)$c->message,
                    'formatted_time' => $c->created_at->format('H:i')
                ];
            })) }},
            myId: {{ Auth::id() }},
            receiverId: {{ $receiver->id }},
            newMessage: '',
            sending: false,
            
            init() {
                this.scrollToBottom();
            },

            async sendMessage() {
                if (!this.newMessage.trim() || this.sending) return;
                
                this.sending = true;
                const payload = { message: this.newMessage };

                try {
                    // Menggunakan route /chat/user/{userId}/send sesuai web.php
                    const response = await fetch(`/chat/user/${this.receiverId}/send`, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': '{{ csrf_token() }}'
                        },
                        body: JSON.stringify(payload)
                    });

                    if (response.ok) {
                        const result = await response.json();
                        this.chats.push({
                            id: result.id,
                            user_id: result.user_id,
                            message: result.message,
                            formatted_time: result.formatted_time
                        });
                        this.newMessage = '';
                        this.scrollToBottom();
                    } else {
                        console.error('Server error saat mengirim pesan');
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
                    // Route penghapusan menggunakan query string ?type=all atau self
                    const response = await fetch(`/chat/${id}/delete?type=${type}`, {
                        method: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': '{{ csrf_token() }}',
                            'Accept': 'application/json'
                        }
                    });

                    if (response.ok) {
                        // Hapus dari array lokal Alpine agar langsung hilang di UI
                        this.chats = this.chats.filter(c => c.id !== id);
                    } else {
                        alert('Gagal menghapus pesan.');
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
        
        <div class="bg-white dark:bg-slate-900 rounded-[2.5rem] shadow-2xl shadow-slate-200/50 dark:shadow-none overflow-hidden border border-slate-100 dark:border-slate-800 transition-colors duration-300">
            
            {{-- Header Chat --}}
            <div class="p-6 border-b border-slate-100 dark:border-slate-800 flex items-center justify-between bg-white/50 dark:bg-slate-900/50 backdrop-blur-md sticky top-0 z-10">
                <div class="flex items-center space-x-4">
                    <a href="{{ url()->previous() }}" class="w-10 h-10 flex items-center justify-center rounded-full text-slate-400 hover:bg-slate-100 dark:hover:bg-slate-800 hover:text-slate-900 dark:hover:text-white transition-all">
                        <i class="fas fa-arrow-left text-lg"></i>
                    </a>
                    
                    <div class="relative w-12 h-12 flex-shrink-0">
                        {{-- Logika Foto Profil --}}
                        <img src="{{ $receiver->avatar ? asset('storage/' . $receiver->avatar) : 'https://ui-avatars.com/api/?name=' . urlencode($receiver->name) . '&background=2251D6&color=fff&rounded=true&bold=true' }}" 
                             class="w-full h-full object-cover border-2 border-white dark:border-slate-700 shadow-sm rounded-full">
                        <div class="absolute -bottom-1 -right-1 w-4 h-4 bg-green-500 border-2 border-white dark:border-slate-900 rounded-full"></div>
                    </div>
                    
                    <div>
                        <h1 class="text-lg font-bold text-slate-900 dark:text-white">{{ $receiver->name }}</h1>
                        <p class="text-[9px] uppercase tracking-[0.2em] text-blue-600 dark:text-blue-400 font-black">TERVERIFIKASI</p>
                    </div>
                </div>
            </div>

            {{-- Chat Container --}}
            <div x-ref="chatContainer" id="chat-container" class="h-[550px] overflow-y-auto p-6 space-y-6 bg-slate-50/30 dark:bg-slate-950/20 custom-scrollbar">
                
                <template x-for="chat in chats" :key="chat.id">
                    <div class="flex group" :class="chat.user_id == myId ? 'justify-end' : 'justify-start'">
                        <div class="flex flex-col max-w-[75%]" :class="chat.user_id == myId ? 'items-end' : 'items-start'">
                            <div class="flex items-center gap-2" :class="chat.user_id == myId ? 'flex-row-reverse' : ''">
                                <div class="relative p-4" 
                                     :class="chat.user_id == myId 
                                        ? 'bg-blue-600 text-white rounded-2xl rounded-tr-none shadow-lg shadow-blue-500/20' 
                                        : 'bg-white dark:bg-slate-800 text-slate-800 dark:text-slate-200 rounded-2xl rounded-tl-none border border-slate-100 dark:border-slate-700 shadow-sm'">
                                    
                                    <p class="text-sm leading-relaxed" x-text="chat.message"></p>
                                    <p class="text-[9px] mt-2 font-medium text-right opacity-70" x-text="chat.formatted_time"></p>

                                    {{-- Menu Opsi Pesan (Hapus) --}}
                                    <div class="absolute top-0 opacity-0 group-hover:opacity-100 transition-opacity duration-200"
                                         :class="chat.user_id == myId ? '-left-10' : '-right-10'">
                                        <div x-data="{ openOptions: false }" class="relative">
                                            <button @click="openOptions = !openOptions" class="p-2 text-slate-400 hover:text-red-500 transition-colors">
                                                <i class="fas fa-ellipsis-v"></i>
                                            </button>
                                            
                                            <div x-show="openOptions" @click.away="openOptions = false" x-cloak
                                                 class="absolute z-20 bg-white dark:bg-slate-800 border border-slate-100 dark:border-slate-700 rounded-xl shadow-xl w-36 py-2 mt-1"
                                                 :class="chat.user_id == myId ? 'left-0' : 'right-0'">
                                                
                                                {{-- Hapus untuk diri sendiri --}}
                                                <button @click="deleteChat(chat.id, 'self')" class="w-full text-left px-4 py-2 text-xs hover:bg-slate-50 dark:hover:bg-slate-700 transition-colors">
                                                    <i class="fas fa-trash-alt mr-2"></i> Hapus Pesan
                                                </button>

                                                {{-- Hapus untuk semua (hanya jika pengirim) --}}
                                                <template x-if="chat.user_id == myId">
                                                    <button @click="deleteChat(chat.id, 'all')" class="w-full text-left px-4 py-2 text-xs text-red-500 hover:bg-red-50 dark:hover:bg-red-900/20 transition-colors">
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
                    <div class="w-20 h-20 bg-slate-100 dark:bg-slate-800 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-comments text-slate-300 text-3xl"></i>
                    </div>
                    <p class="text-slate-400 text-sm italic">Belum ada pesan. Mulai percakapan dengan {{ $receiver->name }}!</p>
                </div>
            </div>

            {{-- Input Area --}}
            <div class="p-6 bg-white dark:bg-slate-900 border-t border-slate-100 dark:border-slate-800">
                <form @submit.prevent="sendMessage" class="flex items-center gap-4">
                    <input x-model="newMessage" type="text" required placeholder="Tulis pesan..." 
                           class="flex-1 bg-slate-100 dark:bg-slate-800 border-none rounded-2xl px-6 py-4 text-sm text-slate-900 dark:text-white focus:ring-2 focus:ring-blue-600 outline-none transition-all">
                    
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
</style>
@endsection