@extends('layout')

@section('title', 'Chat Project - ' . $project->title)

@section('content')
<div class="max-w-4xl mx-auto px-4 py-8">
    <div class="bg-white rounded-t-3xl border-b p-6 flex items-center justify-between shadow-sm">
        <div class="flex items-center space-x-4">
            <div class="w-12 h-12 bg-blue-100 rounded-2xl flex items-center justify-center text-blue-600">
                <i class="fas fa-comments text-xl"></i>
            </div>
            <div>
                <h1 class="text-xl font-bold text-gray-900">{{ $project->title }}</h1>
                <p class="text-xs text-gray-500">Ruang Kerja Tim</p>
            </div>
        </div>
        <a href="{{ route('projects.detail', $project->id) }}" class="text-sm font-semibold text-blue-600 hover:underline">
            <i class="fas fa-info-circle mr-1"></i> Detail Project
        </a>
    </div>

    <div id="chat-container" class="bg-white h-[500px] overflow-y-auto p-6 space-y-4 border-x">
        @forelse($chats as $chat)
            <div class="flex {{ $chat->user_id == Auth::id() ? 'justify-end' : 'justify-start' }}">
                <div class="flex items-end space-x-2 max-w-[80%]">
                    @if($chat->user_id != Auth::id())
                        <img src="https://ui-avatars.com/api/?name={{ urlencode($chat->user->name) }}&background=EBF4FF&color=2563eb" class="w-8 h-8 rounded-full mb-1">
                    @endif
                    
                    <div>
                        @if($chat->user_id != Auth::id())
                            <p class="text-[10px] text-gray-400 ml-1 mb-0.5">{{ $chat->user->name }}</p>
                        @endif
                        <div class="px-4 py-2.5 rounded-2xl text-sm {{ $chat->user_id == Auth::id() ? 'bg-blue-600 text-white rounded-br-none' : 'bg-gray-100 text-gray-800 rounded-bl-none' }}">
                            {{ $chat->message }}
                        </div>
                        <p class="text-[10px] text-gray-400 mt-1 {{ $chat->user_id == Auth::id() ? 'text-right mr-1' : 'ml-1' }}">
                            {{ $chat->formatted_time }}
                        </p>
                    </div>
                </div>
            </div>
        @empty
            <div class="flex flex-col items-center justify-center h-full text-gray-400">
                <i class="fas fa-comment-slash text-4xl mb-3"></i>
                <p>Belum ada percakapan. Mulai sapa tim kamu!</p>
            </div>
        @endforelse
    </div>

    <div class="bg-gray-50 rounded-b-3xl p-4 border shadow-sm">
        <form action="{{ route('chat.send', $project->id) }}" method="POST" class="flex items-center space-x-3">
            @csrf
            <input type="text" name="message" placeholder="Tulis pesan kamu di sini..." 
                   class="flex-1 bg-white border-gray-200 rounded-full px-5 py-3 text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition"
                   required autocomplete="off">
            <button type="submit" class="w-12 h-12 bg-blue-600 text-white rounded-full flex items-center justify-center hover:bg-blue-700 transition shadow-md">
                <i class="fas fa-paper-plane"></i>
            </button>
        </form>
    </div>
</div>

@push('scripts')
<script>
    // Auto scroll ke bawah saat halaman chat dibuka
    const chatContainer = document.getElementById('chat-container');
    chatContainer.scrollTop = chatContainer.scrollHeight;
</script>
@endpush
@endsection