<?php

namespace App\Http\Controllers;

use App\Models\PetaKonsep;
use Illuminate\Http\Request;
use App\Models\ELearning;
use App\Models\Petunjuk;
use Illuminate\Support\Str;

class PetaKonsepController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function frontend()
    {
        $petaKonseps = PetaKonsep::all();
        return view('frontend.pages.course.petaIndex', compact('petaKonseps'));
    }

    public function index()
    {
        // $PetaKonsep= PetaKonsep::where('fk_Elearning_id', $id)->first();
        // $Elearning = ELearning::where('id', $id)->first();
        // // dd($PetaKonseps);
        // if($PetaKonsep === null)
        // {
        //     return view('backend.pages.PetaKonsep.create', compact('PetaKonsep','Elearning'));
        // } else
        // {
        //     return view('backend.pages.PetaKonsep.edit', compact('PetaKonsep','Elearning'));
        // }
        $petaKonseps = PetaKonsep::all();
        return view('backend.pages.petaKonsep.index', compact('petaKonseps'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('backend.pages.petaKonsep.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'media' => 'required|image|mimes:png,jpg,jpeg', // Hanya menerima file PDF dengan ukuran maksimal 2MB
        ]);

        // Simpan file ke direktori public/peta_konsep dengan nama unik
        if ($request->hasFile('media')) {
            $file = $request->file('media');
            $fileName = Str::uuid() . '.' . $file->getClientOriginalExtension(); // Nama file unik
            $filePath = 'PetaKonsep/' . $fileName;

            $file->move(public_path('PetaKonsep'), $fileName); // Simpan file ke public/media

            // Simpan informasi file ke database
            PetaKonsep::create([
                'media' => $filePath,
            ]);

            return redirect()->route('petaKonsep.index');
        }
        // Berikan respons gagal
        return back()->with('error', 'Gagal mengupload file.');
    }

    /**
     * Display the specified resource.
     */
    public function show(PetaKonsep $petaKonsep)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $petaKonsep = PetaKonsep::findOrFail($id);
        return view('backend.pages.petaKonsep.edit', compact('petaKonsep'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'media' => 'nullable|image|mimes:png,jpg,jpeg', // File PDF opsional saat update
        ]);

        $PetaKonsep = PetaKonsep::findOrFail($id);

        if ($request->hasFile('media')) {
            $file = $request->file('media');
            $fileName = Str::uuid() . '.' . $file->getClientOriginalExtension();
            $filePath = 'PetaKonsep/' . $fileName;
            $file->move(public_path('PetaKonsep'), $fileName);
            // Hapus file lama jika ada
            if (file_exists(public_path($PetaKonsep->media))) {
                unlink(public_path($PetaKonsep->media));
            }
            $PetaKonsep->media = $filePath;
        }

    
        $PetaKonsep->save();

        return redirect()->route('petaKonsep.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $petaKonsep = PetaKonsep::findOrFail($id);

        if($petaKonsep->media && file_exists(public_path($petaKonsep->media))){
            unlink(public_path($petaKonsep->media));
        }

        $petaKonsep->delete();

        return redirect()->route('petaKonsep.index')->with('success', 'Data berhasil dihapus');
    }

    // public function showPetaKonsep($id)
    // {
    //     $PetaKonsep = PetaKonsep::where('fk_Elearning_id',$id)->first();
    //     return view('frontend.pages.course.PetaKonsep', compact('PetaKonsep'));
    // }
}
