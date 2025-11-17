<?php

namespace App\Http\Controllers\backend;

use App\Http\Controllers\Controller;
use App\Models\ELearning;
use App\Models\Guru;
use App\Models\MataPelajaran;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class ELearningController extends Controller
{
    public function index()
    {
        $eLearnings = ELearning::all();
        return view('backend.pages.e_learning.index', compact('eLearnings'));
    }

    public function create()
    {
        $gurus = Guru::all();
        $mataPelajarans = MataPelajaran::all();
        return view('backend.pages.e_learning.create', compact('gurus', 'mataPelajarans'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'mata_pelajaran' => 'required',
            'gambar_cover' => 'required|mimes:jpg,png,jpeg',
            // 'jenjang' => 'required|in:SMP,SMA',
        ]);

        $eLearning = ELearning::create([
            'mata_pelajaran' => $request->mata_pelajaran,
            // 'jenjang' => $request->jenjang,
            'gambar_cover' => '', // Tambahkan default value
        ]);

        $gambar = $request->file('gambar_cover');
        $namaFile = date('Ymd') . '_' . $eLearning->id . '.' . $gambar->getClientOriginalExtension();
        $gambar->move(public_path('upload/gambar_cover'), $namaFile);

        $eLearning->update([
            'gambar_cover' => $namaFile,
        ]);

        // dd($eLearning); // Periksa apakah gambar_cover terupdate

        return redirect()->route('e_learning.index')->with('success', 'ELearning berhasil ditambahkan');
    }

    public function show(ELearning $eLearning)
    {
        return view('backend.pages.e_learning.show', compact('eLearning'));
    }

    public function edit(ELearning $eLearning)
    {
        $gurus = Guru::all();
        $mataPelajarans = MataPelajaran::all();
        return view('backend.pages.e_learning.edit', compact('eLearning', 'gurus', 'mataPelajarans'));
    }

    public function update(Request $request, ELearning $eLearning)
    {

        $validator = Validator::make($request->all(), [
            'mata_pelajaran' => 'required',
            // 'jenjang' => 'required|in:SMP,SMA',
            // 'gambar_cover' => 'nullable|mimes:jpg,png,jpeg',
        ]);
        // dd($request->hasFile('gambar_cover'));
        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }
        $data = [
            'mata_pelajaran' => $request->mata_pelajaran,
            // 'jenjang' => $request->jenjang,
        ];

        if ($request->hasFile('gambar_cover')) {
            // Hapus file lama jika ada
            if ($eLearning->gambar_cover && file_exists(public_path('upload/gambar_cover/' . $eLearning->gambar_cover))) {
                unlink(public_path('upload/gambar_cover/' . $eLearning->gambar_cover));
            }

            // Simpan file baru dengan nama yang sama
            $gambar = $request->file('gambar_cover');
            $namaFile = date('Ymd') . '_' . $eLearning->id . '.' . $gambar->getClientOriginalExtension();
            $gambar->move(public_path('upload/gambar_cover'), $namaFile);

            // Update data dengan nama file baru
            $data['gambar_cover'] = $namaFile;
        }

        // Update data di database
        $eLearning->update($data);

        // Redirect dengan pesan sukses
        return redirect()->route('e_learning.index')->with('success', 'ELearning berhasil diperbarui');
    }

    public function destroy(ELearning $eLearning)
    {
        $eLearning->delete();

        return redirect()->route('e_learning.index')->with('success', 'ELearning berhasil dihapus');
    }
}
