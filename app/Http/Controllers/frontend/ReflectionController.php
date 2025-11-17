<?php

namespace App\Http\Controllers\frontend;

use App\Http\Controllers\Controller;
use App\Models\Refleksi;
use Illuminate\Http\Request;

class ReflectionController extends Controller
{
    private $reflection;
    public function __construct()
    {
        $this->reflection = new Refleksi();
    }

    public function index()
    {
        $reflection = $this->reflection->all();
        return view('frontend.pages.reflection.index',[
            'reflection' => $reflection,
        ]);
    }

    public function show(Refleksi $reflection)
    {
        // Ambil semua diskusi terkait refleksi ini, urutkan dari yang terbaru
        // Dengan eager loading user untuk menghindari N+1 query
        $discussions = $reflection->discussions()->with('user')->latest()->get();

        // Untuk navigasi prev/next (opsional, bisa dihilangkan jika tidak dibutuhkan di sini)
        $allReflectionIds = Refleksi::orderBy('id')->pluck('id')->toArray();
        $currentIndex = array_search($reflection->id, $allReflectionIds);

        $prevReflectionId = null;
        $nextReflectionId = null;

        if ($currentIndex !== false) {
            if ($currentIndex > 0) {
                $prevReflectionId = $allReflectionIds[$currentIndex - 1];
            }
            if ($currentIndex < count($allReflectionIds) - 1) {
                $nextReflectionId = $allReflectionIds[$currentIndex + 1];
            }
        }

        return view('frontend.pages.reflection.show', compact('reflection', 'discussions', 'prevReflectionId', 'nextReflectionId'));
    }
}
