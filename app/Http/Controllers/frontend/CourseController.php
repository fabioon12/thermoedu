<?php

namespace App\Http\Controllers\frontend;

use App\Http\Controllers\Controller;
use App\Models\ELearning;
use App\Models\Materi;
use App\Models\Pretest;
use Illuminate\Http\Request;

class CourseController extends Controller
{

    public function index()
    {
        $Elearnings = ELearning::all();
        return view('frontend.pages.course.index', compact('Elearnings'));
    }


    public function showOption(string $id)
    {
        $Elearning = Elearning::where('id', $id)->first();
        return view('frontend.pages.course.showOption',compact('Elearning'));
    }

    public function materi($materi_id )
    {
        $materi = Materi::where('id',$materi_id)->first();
        return view('frontend.pages.course.materi',compact('materi'));
    }

    // public function materiSoal($materi_id)
    // {
    //     $materi = Pretest::where('ma',$materi_id)->first();
    //     return view('frontend.pages.course.materi',compact('materi'));
    // }

    public function showImagesMateri($Elearning)
    {
        $materis = Materi::where('fk_Elearning_id',$Elearning)->get();
        return view('frontend.pages.course.showImagesMateri',compact('materis'));
    }
    public function show(string $id)
    {
        $materi = Materi::where('id',$id)->first();
        return view();
    }


}
