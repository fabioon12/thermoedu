<?php

namespace App\Http\Controllers;

use App\Models\Petunjuk;
use Illuminate\Http\Request;
use Illuminate\Support\Str;


class PetunjukController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function frontend()
    {
        $petunjuks = Petunjuk::all();
        return view('frontend.pages.petunjuk.index', compact('petunjuks'));
    }


    public function index()
    {
        $petunjuks = Petunjuk::all();
        return view('backend.pages.petunjuk.index', compact('petunjuks'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('backend.pages.petunjuk.create');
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
            $filePath = 'Petunjuk/' . $fileName;

            $file->move(public_path('Petunjuk'), $fileName); // Simpan file ke public/media

            // Simpan informasi file ke database
            Petunjuk::create([
                'media' => $filePath,
            ]);

            return redirect()->route('petunjuk.index');
        }
        // Berikan respons gagal
        return back()->with('error', 'Gagal mengupload file.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Petunjuk $petunjuk)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $petunjuk = Petunjuk::findOrFail($id);
        return view('backend.pages.Petunjuk.edit', compact('petunjuk'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'media' => 'required|mimes:pdf', // Hanya menerima file PDF dengan ukuran maksimal 2MB
        ]);

        $PetaKonsep = Petunjuk::findOrFail($id);
        // Simpan file ke direktori public/peta_konsep dengan nama unik
        if ($request->hasFile('media')) {
            $file = $request->file('media');
            $fileName = Str::uuid() . '.' . $file->getClientOriginalExtension(); // Nama file unik
            $filePath = 'Petunjuk/' . $fileName;
            $file->move(public_path('Petunjuk'), $fileName);
            // Hapus file lama jika ada
             if ($PetaKonsep->media && file_exists(public_path($PetaKonsep->media))) {
                unlink(public_path($PetaKonsep->media));
            }

            $PetaKonsep->media = $filePath;

            $PetaKonsep->save();
            return redirect()->route('petunjuk.index');
        }
        // Berikan respons gagal
        return back()->with('error', 'Gagal mengupload file.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $Petunjuk = Petunjuk::findOrFail($id);

        // Hapus file media jika ada
        if ($Petunjuk->media && file_exists(public_path($Petunjuk->media))) {
            unlink(public_path($Petunjuk->media));
        }

        // Hapus record dari database
        $Petunjuk->delete();

        return redirect()->route('petunjuk.index')->with('success', 'Data berhasil dihapus.');
    }

}
