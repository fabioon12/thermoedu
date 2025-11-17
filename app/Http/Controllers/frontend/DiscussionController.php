<?php

namespace App\Http\Controllers\frontend;

use App\Http\Controllers\Controller;
use App\Models\Discussion;
use App\Models\Refleksi; // Menggunakan model Refleksi
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DiscussionController extends Controller
{
    // Tambahkan middleware jika Anda ingin hanya pengguna yang terautentikasi bisa mengakses chat
    public function __construct()
    {
        $this->middleware('auth:web'); // Sesuaikan guard jika Anda menggunakan guard lain (misal: 'auth')
    }

    public function getDiscussions(Refleksi $reflection)
    {
        $discussions = $reflection->discussions()
            ->with('user')
            ->latest()
            ->get()
            ->reverse();

        $formattedDiscussions = $discussions->map(function ($discussion) {
            return [
                'id' => $discussion->id,
                'user_name' => $discussion->user->name,
                'message' => $discussion->chat, // Pastikan ini sudah benar: $discussion->chat
                'time' => $discussion->created_at->diffForHumans(),
                'is_current_user' => (Auth::check() && Auth::id() === $discussion->user_id),
            ];
        });

        // PENTING: Konversi Collection menjadi array eksplisit
        return response()->json($formattedDiscussions->values()->all()); // Gunakan values()->all()
    }

    public function store(Request $request, Refleksi $reflection) // Menggunakan Refleksi model binding
    {
        $request->validate([
            'chat' => 'required|string|max:1000', // Validasi input 'chat'
        ]);

        $discussion = $reflection->discussions()->create([
            'user_id' => Auth::id(),
            'chat' => $request->chat, // Simpan ke kolom 'chat'
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Pesan berhasil dikirim!', // Ini adalah pesan status untuk frontend
            'discussion' => [
                'id' => $discussion->id,
                'user_name' => Auth::user()->name, // Mengirim nama pengguna
                'message' => $discussion->chat, // Mengirim pesan untuk dirender di frontend
                'time' => $discussion->created_at->diffForHumans(),
                'is_current_user' => true,
            ]
        ]);
    }
}