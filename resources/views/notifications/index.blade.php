@extends('layout')

@section('content')
<div class="max-w-3xl mx-auto py-12 px-4">
    <div class="flex items-center justify-between mb-8">
        <h1 class="text-3xl font-black text-gray-900">Notifikasi Anda</h1>
        <form action="{{ route('notifications.readAll') }}" method="POST">
            @csrf
            <button class="text-sm font-bold text-blue-600 hover:underline">Tandai semua dibaca</button>
        </form>
    </div>

    <div class="space-y-4">
        @foreach(Auth::user()->notifications()->latest()->get() as $notif)
            <div class="p-6 {{ $notif->is_read ? 'bg-white' : 'bg-blue-50 border-l-4 border-blue-600' }} rounded-2xl shadow-sm flex items-center justify-between">
                <div>
                    <h3 class="font-bold {{ $notif->is_read ? 'text-gray-700' : 'text-blue-900' }}">{{ $notif->title }}</h3>
                    <p class="text-sm text-gray-500 mt-1">{{ $notif->message }}</p>
                </div>
                <a href="{{ $notif->link }}" class="bg-white p-2 rounded-xl border border-gray-100 shadow-sm text-gray-400 hover:text-blue-600 transition">
                    <i class="fas fa-chevron-right"></i>
                </a>
            </div>
        @endforeach
    </div>
</div>
@endsection