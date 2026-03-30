@extends('layout')

@section('title', 'Chat dengan ' . $receiver->name)

@section('content')
<div class="max-w-4xl mx-auto px-4 py-10">
    <div class="bg-white rounded-3xl shadow-xl overflow-hidden border border-gray-100">
        <div class="p-6 border-b border-gray-100 flex items-center justify-between bg-gray-50">
            <div class="flex items-center space-x-4">
                <a href="{{ url()->previous() }}" class="text-gray-400 hover:text-black">
                    <i class="fas fa-arrow-left"></i>
                </a>
                <img src="https://ui-avatars.com/api/?name={{ urlencode($receiver->name) }}&background=2563eb&color=fff" class="w-12 h-12 rounded-full border-2 border-white shadow-sm">
                <div>
                    <h1 class="text-lg font-bold text-gray-900">{{ $receiver->name }}</h1>
                    <p class="text-xs text-green-500 font-medium">Personal Chat</p>
                </div>
            </div>
        </div>

        <div id="chat-container" class="h-[500px] overflow-y-auto p-6 space-y-4 bg-gray-50/50">
            @forelse($chats as $chat)
                <div class="flex {{ $chat->user_id == Auth::id() ? 'justify-end' : 'justify-start' }}">
                    <div class="max-w-[80%] {{ $chat->user_id == Auth::id() ? 'bg-blue-600 text-white rounded-t-2xl rounded-l-2xl' : 'bg-white text-gray-800 rounded-t-2xl rounded-r-2xl shadow-sm border border-gray-100' }} p-4">
                        <p class="text-sm leading-relaxed">{{ $chat->message }}</p>
                        <p class="text-[10px] mt-2 opacity-70 text-right">{{ $chat->created_at->format('H:i') }}</p>
                    </div>
                </div>
            @empty
                <div class="text-center py-20">
                    <div class="w-20 h-20 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-comments text-gray-300 text-3xl"></i>
                    </div>
                    <p class="text-gray-400 italic">Belum ada pesan. Mulai percakapan sekarang!</p>
                </div>
            @endforelse
        </div>

        <div class="p-6 bg-white border-t border-gray-100">
            <form action="{{ route('chat.personal.send', $receiver->id) }}" method="POST" class="flex items-center space-x-3">
                @csrf
                <input type="text" name="message" required placeholder="Tulis pesan..." 
                    class="flex-1 bg-gray-100 border-none rounded-2xl px-6 py-4 text-sm focus:ring-2 focus:ring-blue-600 focus:bg-white transition">
                <button type="submit" class="bg-blue-600 text-white w-14 h-14 rounded-2xl flex items-center justify-center hover:bg-blue-700 shadow-lg shadow-blue-200 transition">
                    <i class="fas fa-paper-plane"></i>
                </button>
            </form>
        </div>
    </div>
</div>

@push('scripts')
<script>
    const chatContainer = document.getElementById('chat-container');
    chatContainer.scrollTop = chatContainer.scrollHeight;
</script>
@endpush
@endsection