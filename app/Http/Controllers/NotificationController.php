<?php

namespace App\Http\Controllers;

use App\Models\Notification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class NotificationController extends Controller
{
    /**
     * Halaman daftar semua notifikasi
     */
    public function index()
    {
        // Mengambil notifikasi user yang sedang login
        $notifications = Auth::user()->notifications()->latest()->paginate(10);
        return view('notifications.index', compact('notifications'));
    }

    /**
     * Menandai semua notifikasi sebagai dibaca
     */
    public function markAllAsRead()
    {
        Auth::user()->notifications()->where('is_read', false)->update(['is_read' => true]);
        return back()->with('success', 'Semua notifikasi ditandai telah dibaca');
    }

    /**
     * Menandai satu notifikasi saat diklik
     */
    public function read($id)
    {
        $notification = Notification::where('user_id', Auth::id())->findOrFail($id);
        $notification->update(['is_read' => true]);

        return redirect($notification->link ?? route('notifications.index'));
    }

    /**
     * Menghapus satu notifikasi spesifik
     */
    public function destroy($id)
    {
        // Pastikan hanya pemilik notifikasi yang bisa menghapus
        $notification = Notification::where('user_id', Auth::id())->findOrFail($id);
        $notification->delete();

        return back()->with('success', 'Notifikasi berhasil dihapus');
    }

    /**
     * Menghapus seluruh notifikasi milik user
     */
    public function clearAll()
    {
        Auth::user()->notifications()->delete();
        return back()->with('success', 'Semua notifikasi telah dibersihkan');
    }
}
