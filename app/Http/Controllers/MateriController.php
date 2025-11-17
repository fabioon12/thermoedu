<?php

namespace App\Http\Controllers;

use App\Models\ELearning;
use App\Models\Materi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class MateriController extends Controller
{
    public function index($id)
    {
        $materis= Materi::where('fk_Elearning_id', $id)->with('pretests')->get();
        $Elearning = ELearning::where('id', $id)->first();
        return view('backend.pages.materi.index', compact('materis','Elearning'));
    }

    public function create($id)
    {
        $eLearning = ELearning::where('id',$id)->first();
        return view('backend.pages.materi.create',compact('eLearning'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'fk_Elearning_id' => 'required',
            'urutan' => 'required|integer',
            'gambar_materi' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
            'media' => 'required|mimes:pdf|max:10240',
        ]);

        // Simpan gambar dengan nama unik
        $gambarPath = $request->file('gambar_materi')->storeAs(
            'upload/gambar_materi',
            Str::uuid() . '.' . $request->file('gambar_materi')->extension(),
            'public'
        );

        // Simpan PDF dengan nama unik
        $pdfPath = $request->file('media')->storeAs(
            'upload/pdf_materi',
            Str::uuid() . '.' . $request->file('media')->extension(),
            'public'
        );

        // Simpan data materi ke database
        Materi::create([
            'fk_Elearning_id' => $request->fk_Elearning_id,
            'urutan' => $request->urutan,
            'gambar_materi' => $gambarPath,
            'media' => $pdfPath,
        ]);

        return redirect()->route('materi.index',['id'=>$request->fk_Elearning_id])->with('success', 'Materi berhasil ditambahkan!');
    }

    public function show(Materi $materi)
    {
        return view('backend.pages.materi.show', compact('materi'));
    }

    public function edit($materis)
    {
        $materi = Materi::where('id',$materis)->first();
        // dd($materi->id);
        return view('backend.pages.materi.edit', compact('materi'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'urutan' => 'required|integer',
            'gambar_materi' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'media' => 'nullable|mimes:pdf|max:5120',
        ]);

        $materi = Materi::findOrFail($id);
        $materi->urutan = $request->urutan;

        // Update Gambar
        if ($request->hasFile('gambar_materi')) {
            // Hapus gambar lama jika ada
            if ($materi->gambar_materi) {
                Storage::disk('public')->delete($materi->gambar_materi);
            }
            $materi->gambar_materi = $request->file('gambar_materi')->store('upload/gambar_materi', 'public');
        }

        // Update PDF
        if ($request->hasFile('media')) {
            // Hapus PDF lama jika ada
            if ($materi->media) {
                Storage::disk('public')->delete($materi->media);
            }
            $materi->media = $request->file('media')->store('upload/pdf_materi', 'public');
        }

        $materi->save();

        return redirect()->route('materi.index',['id'=>$request->fk_Elearning_id])->with('success', 'Materi berhasil diperbarui.');
    }

    public function destroy( $materis)
    {
        $materi = Materi::where('id',$materis)->first();
        $materi->delete();

        return redirect()->route('e_learning.index')->with('success', 'Mata Pelajaran berhasil dihapus');
    }
}
