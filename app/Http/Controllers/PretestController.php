<?php

namespace App\Http\Controllers;

use App\Models\ELearning;
use App\Models\Exercise;
use App\Models\Materi;
use App\Models\NilaiPostPre;
use App\Models\Pretest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class PretestController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index($id)
    {

        $pretests = Pretest::all();
        $eLearning = ELearning::where('id', $id)->first();
        $pretests_id = Pretest::where('fk_Elearning_id', $id)->first();

        if ($pretests_id === null) {
            return view('backend.pages.pretest.create', compact('eLearning'));
        } else {

            $id_pretest = Pretest::where('fk_Elearning_id', $id)->first();
            return view('backend.pages.pretest.index', compact('pretests', 'id_pretest'));
        }
    }

    /**
     * Show the form for creating a new resource.
     */

    public function create($eLearning,$materiId )
    {
        $materi = Materi::where('id', $materiId)->first();
        // dd($materi);
        return view('backend.pages.pretest.create', compact('materi'));

    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'pertanyaan' => 'required',
            'fk_Elearning_id' => 'required',
            'fk_materis_id' => 'required',
            'jawaban_A' => 'required',
            'jawaban_B' => 'required',
            'jawaban_C' => 'required',
            'jawaban_D' => 'required',
            'jawaban_E' => 'required',
            'jawaban_benar' => 'required',
            'gambar' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048', // Validasi gambar
        ]);

        // Inisialisasi path gambar (default null jika tidak ada gambar)
        $gambarPath = null;

        // Jika ada gambar yang diunggah
        if ($request->hasFile('gambar')) {
            $file = $request->file('gambar');
            $filename = 'gambar_' . Str::uuid() . '.' . $file->getClientOriginalExtension(); // Nama unik
            $file->move(public_path('pretestImage/'), $filename); // Simpan gambar ke folder public
            $gambarPath = 'pretestImage/' . $filename; // Path gambar
        }
        // dd($gambarPath);
        // Simpan data pretest
        Pretest::create([
            'fk_Elearning_id' => $request->fk_Elearning_id,
            'fk_materis_id' => $request->fk_materis_id,
            'pertanyaan' => $request->pertanyaan,
            'jawaban_A' => $request->jawaban_A,
            'jawaban_B' => $request->jawaban_B,
            'jawaban_C' => $request->jawaban_C,
            'jawaban_D' => $request->jawaban_D,
            'jawaban_E' => $request->jawaban_E,
            'jawaban_benar' => $request->jawaban_benar,
            'gambar' => $gambarPath, // Simpan path gambar dalam database
        ]);
    }
    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $pretest = Pretest::findOrFail($id);
        return view('backend.pages.pretest.create',compact('pretest'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($materiId, $eLearning)
    {
        $pretests = Pretest::where('fk_Elearning_id', $materiId)->where('fk_materis_id',$eLearning)->get();
        // dd($pretests);

        return view('backend.pages.pretest.edit', compact('pretests','materiId'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $pretest)
    {

        $select_pretest = Pretest::findOrFail($pretest);

        $validated = $request->validate([
            'pertanyaan' => 'required|string',
            'jawaban_A' => 'required|string',
            'jawaban_B' => 'required|string',
            'jawaban_C' => 'required|string',
            'jawaban_D' => 'required|string',
            'jawaban_E' => 'required|string',
            'jawaban_benar' => 'required|string|in:A,B,C,D,E',
            'gambar' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048' // Validasi gambar
        ]);

        // Jika ada file gambar yang diunggah
        if ($request->hasFile('gambar')) {
            // Hapus gambar lama jika ada
            if ($select_pretest->gambar && file_exists(public_path($select_pretest->gambar))) {
                unlink(public_path($select_pretest->gambar));
            }

            // Simpan gambar baru dengan nama unik
            $file = $request->file('gambar');
            $filename = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
            $filePath = 'pretestImage/' . $filename;
            $file->move(public_path('pretestImage/'), $filename);

            // Tambahkan path gambar ke array validasi
            $validated['gambar'] = $filePath;
        }

        // Update data pretest
        $select_pretest->update($validated);

        return response()->json(['message' => 'Soal berhasil diperbarui']);
    }


    /**
     * Remove the specified resource from storage.
     */
    public function destroy($pretest)
    {
        $pretestselect = Pretest::findOrFail($pretest);
        $pretestselect->delete();

        return response()->json(['message' => 'Soal berhasil dihapus']);
    }

    public function showSoal($elearningId, $materiId)
    {
        $pretests = Pretest::where('fk_Elearning_id', $elearningId)->where('fk_materis_id',$materiId)->get();
        //dd($pretest);
        $id_user = Auth::id();
        $select_pretest = NilaiPostPre::where('fk_user_id', $id_user)->where('fk_Elearning_id',$elearningId)->where('fk_materis_id',$materiId)->first();
        // dd($select_pretest);
        // dd($is_already_pretest);
        if($select_pretest !== null && $select_pretest->nilai_exercise !== null)
        {
            $id = $select_pretest->id;

            return view('frontend.pages.course.pretest', compact('pretests','materiId','select_pretest'));
            // return redirect()->route('pretest.showNilai', $id);
        }

        // dd($is_already_pretest);
        // dd($pretests->first());
        return view('frontend.pages.course.pretest', compact('pretests','materiId','select_pretest'));
    }

    public function koreksi(Request $request)
    {
        $id_user = Auth::id();

        // Mendapatkan data dari request
        $quiz_id = $request->input('fk_Elearning_id');
        $materiId = $request->input('fk_materis_id');
        $jawaban = $request->except(['_token', 'fk_Elearning_id','fk_materis_id']); // Ambil semua jawaban kecuali token CSRF dan quiz_id

        // Mendapatkan daftar jawaban benar berdasarkan quiz ID
        $soals = Pretest::where('fk_Elearning_id', $quiz_id)->where('fk_materis_id',$materiId)->pluck('jawaban_benar', 'id');
        // dd($materiId);

        $jumlah_benar = 0;

        // Memeriksa jawaban
        foreach ($soals as $soal_id => $jawaban_benar) {
            $jawaban_key = 'jawaban_' . $soal_id; // Sesuaikan nama input dengan id soal
            if (isset($jawaban[$jawaban_key]) && $jawaban[$jawaban_key] === $jawaban_benar) {
                $jumlah_benar++;
            }
        }

        // Mendapatkan jumlah total soal
        $total_soal = $soals->count();
        // dd($id_user);
        // Menghitung nilai
        $nilai = ($jumlah_benar / $total_soal) * 100;
        $isAlreadyTest = NilaiPostPre::where('fk_Elearning_id', $quiz_id)->where('fk_materis_id',$materiId)->where('fk_user_id',$id_user)->where('type','materi')->first();
        if($isAlreadyTest === null){
            $id = NilaiPostPre::create([
                'type'=>'materi',
                'fk_user_id' => $id_user,
                'fk_Elearning_id' => $request->input('fk_Elearning_id'),
                'fk_materis_id' => $request->input('fk_materis_id'),
                'nilai_exercise' => $nilai
            ]);
            return redirect()->route('pretest.showNilai', $id->id);
        }
        if($isAlreadyTest !== null && $nilai > $isAlreadyTest->nilai_exercise)
        {
            $isAlreadyTest->update([
                'nilai_exercise' => $nilai
            ]);

            return redirect()->route('pretest.showNilai', $isAlreadyTest->id);
        }


    }

    public function showNilai($id)
    {
        $nilai = NilaiPostPre::where('id', $id)->first();
        return view('frontend.pages.course.showNilai', compact('nilai'));
    }
}
