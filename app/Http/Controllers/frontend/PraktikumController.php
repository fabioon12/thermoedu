<?php

namespace App\Http\Controllers\frontend;

use App\Http\Controllers\Controller;
use App\Models\Praktikum;
use Illuminate\Http\Request;

class PraktikumController extends Controller
{
    private $praktikum;
    public function __construct()
    {
        $this->praktikum = new Praktikum();
    }

    public function index()
    {
        $praktikum = new Praktikum();
        $praktikums = $praktikum->all();
        return view('frontend.pages.praktikum.index',[
            'praktikums' => $praktikums,
        ]);
    }

    public function show($id)
    {
        $praktikum = $this->praktikum->findOrFail($id);

        $youtubeId = null;
        if ($praktikum->link) {
            preg_match('/(?:youtube\.com\/(?:[^\/]+\/.+\/|(?:v|e(?:mbed)?)\/|.*[?&]v=)|youtu\.be\/)([^"&?\/ ]{11})/i', $praktikum->link, $matches);
            if (isset($matches[1])) {
                $youtubeId = $matches[1];
            }
        }

        $allPraktikumIds = Praktikum::orderBy('id')->pluck('id')->toArray();
        $currentIndex = array_search($praktikum->id, $allPraktikumIds);

        $prevPraktikumId = null;
        $nextPraktikumId = null;

        if ($currentIndex !== false) {
            if ($currentIndex > 0) {
                $prevPraktikumId = $allPraktikumIds[$currentIndex - 1];
            }
            if ($currentIndex < count($allPraktikumIds) - 1) {
                $nextPraktikumId = $allPraktikumIds[$currentIndex + 1];
            }
        }

        return view('frontend.pages.praktikum.show', compact('praktikum', 'youtubeId','prevPraktikumId', 'nextPraktikumId'));
    }
}
