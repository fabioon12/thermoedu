<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ELearning;
use App\Models\tujuanpembelajaran;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

class TujuanController extends Controller
{
    public function index($id)
    {
        $tujuanpembelajaran = tujuanpembelajaran::where('fk_Elearning_id', $id)->get();
        $Elearning = ELearning::where('id', $id)->first();
        // return view('backend.pages.materi.index', compact('', 'Elearning'));
    }
}
