<?php

namespace App\Http\Controllers;

use App\Models\Capaian;
use App\Models\ELearning;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
class CapaianController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index($id)
    {
        $Capaians= Capaian::where('fk_Elearning_id', $id)->first();
        // dd($Capaians);
        $Elearning = ELearning::where('id', $id)->first();
        // dd($Capaians);
        if($Capaians === null)
        {
            return view('backend.pages.capaian.create', compact('Capaians','Elearning'));
        } else
        {
            return view('backend.pages.capaian.edit', compact('Capaians','Elearning'));
        }
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'media' => 'required|mimes:pdf', // Hanya menerima file PDF dengan ukuran maksimal 2MB
        ]);

        // Simpan file ke direktori public/peta_konsep dengan nama unik
        if ($request->hasFile('media')) {
            $file = $request->file('media');
            $fileName = Str::uuid() . '.' . $file->getClientOriginalExtension(); // Nama file unik
            $filePath = 'capaian/' . $fileName;

            $file->move(public_path('capaian'), $fileName); // Simpan file ke public/media

            // Simpan informasi file ke database
            Capaian::create([
                'media' => $filePath,
                'fk_Elearning_id' => $request->fk_Elearning_id
            ]);

            return redirect()->route('e_learning.index');
        }
        // Berikan respons gagal
        return back()->with('error', 'Gagal mengupload file.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Capaian $capaian)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Capaian $capaian)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'media' => 'nullable|mimes:pdf', // File PDF opsional saat update
        ]);

        $capaian = Capaian::findOrFail($id);

        if ($request->hasFile('media')) {
            $file = $request->file('media');
            $fileName = Str::uuid() . '.' . $file->getClientOriginalExtension();
            $filePath = 'capaian/' . $fileName;

            $file->move(public_path('capaian'), $fileName);

            // Hapus file lama jika ada
            if (file_exists(public_path($capaian->media))) {
                unlink(public_path($capaian->media));
            }

            $capaian->media = $filePath;
        }

        $capaian->fk_Elearning_id = $request->fk_Elearning_id;
        $capaian->save();

        return redirect()->route('e_learning.index');
    }


    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Capaian $capaian)
    {

    }

    public function showCapaian($id)
    {
        $Capaian = Capaian::where('fk_Elearning_id',$id)->first();
        return view('frontend.pages.course.capaian', compact('Capaian'));
    }
}
