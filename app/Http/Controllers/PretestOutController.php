<?php

namespace App\Http\Controllers;

use App\Models\ELearning; // Pastikan ini digunakan jika relevan
use App\Models\NilaiPostPre;
use App\Models\PretestOut;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Session; // Tambahkan ini untuk session

class PretestOutController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $pretests = PretestOut::all();
        return view('backend.pages.pretestOut.index', compact('pretests'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('backend.pages.pretestOut.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'pertanyaan' => 'required',
            'jawaban_A' => 'required',
            'jawaban_B' => 'required',
            'jawaban_C' => 'required',
            'jawaban_D' => 'required',
            'jawaban_E' => 'required',
            'jawaban_benar' => 'required',
            'gambar' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048', // Validasi gambar
        ]);

        $gambarPath = null;

        // Jika ada gambar yang diunggah
        if ($request->hasFile('gambar')) {
            $file = $request->file('gambar');
            $filename = 'gambar_' . Str::uuid() . '.' . $file->getClientOriginalExtension(); // Nama unik
            $file->move(public_path('pretestOutImage/'), $filename); // Simpan gambar ke folder public
            $gambarPath = 'pretestOutImage/' . $filename; // Path gambar
        }

        PretestOut::create([
            'pertanyaan' => $request->pertanyaan,
            'jawaban_A' => $request->jawaban_A,
            'jawaban_B' => $request->jawaban_B,
            'jawaban_C' => $request->jawaban_C,
            'jawaban_D' => $request->jawaban_D,
            'jawaban_E' => $request->jawaban_E,
            'jawaban_benar' => $request->jawaban_benar,
            'gambar' => $gambarPath, // Simpan path gambar dalam database
        ]);

        return redirect()->back()->with('success', 'Soal berhasil ditambahkan!'); // Opsional: redirect ke halaman sebelumnya dengan pesan sukses
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $pretest = PretestOut::findOrFail($id);
        return view('backend.pages.pretestOut.create', compact('pretest')); // Ini mungkin perlu disesuaikan jika 'create' tidak cocok untuk show
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $pretests = PretestOut::where('id', $id)->get();
        return view('backend.pages.pretestOut.edit', compact('pretests'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $pretest)
    {
        $select_pretest = PretestOut::findOrFail($pretest);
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

        if ($request->hasFile('gambar')) {
            // Hapus gambar lama jika ada
            if ($select_pretest->gambar && file_exists(public_path($select_pretest->gambar))) {
                unlink(public_path($select_pretest->gambar));
            }

            // Simpan gambar baru dengan nama unik
            $file = $request->file('gambar');
            $filename = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
            $filePath = 'pretestOutImage/' . $filename;
            $file->move(public_path('pretestOutImage/'), $filename);

            // Tambahkan path gambar ke array validasi
            $validated['gambar'] = $filePath;
        }

        $select_pretest->update($validated);
        return response()->json(['message' => 'Soal berhasil diperbarui']);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($pretest)
    {
        $pretestselect = PretestOut::findOrFail($pretest);
        // Hapus gambar terkait jika ada
        if ($pretestselect->gambar && file_exists(public_path($pretestselect->gambar))) {
            unlink(public_path($pretestselect->gambar));
        }
        $pretestselect->delete();

        return response()->json(['message' => 'Soal berhasil dihapus']);
    }

    // --- METODE BARU/MODIFIKASI UNTUK FITUR SATU SOAL PER LAYAR ---

    /**
     * Menampilkan halaman pretest dengan soal pertama atau soal yang sedang dikerjakan.
     * Initial entry point for the single question test.
     */
    public function showPretestPage()
    {
        $user = Auth::user();
        $nilaiPretest = NilaiPostPre::where('fk_user_id', $user->id)
                                    ->where('type', 'pretest')
                                    ->first();

        // Jika user sudah pernah mengerjakan pretest dan ada nilainya,
        // kita bisa menampilkan nilai mereka atau mengarahkan ke halaman selesai.
        if ($nilaiPretest && $nilaiPretest->nilai_exercise !== null) {
            // Pengguna sudah menyelesaikan pretest.
            // Anda bisa memilih untuk:
            // 1. Redirect ke halaman nilai mereka.
            // 2. Tampilkan pesan bahwa mereka sudah menyelesaikannya.
            // 3. Izinkan mengulang (dengan reset skor/progres).
            return redirect()->route('pretest.showNilai', $nilaiPretest->id);
            // Atau cukup tampilkan halaman pretest tapi dengan peringatan bahwa sudah selesai
            // return view('frontend.pages.course.pretest_single', ['hasCompleted' => true, 'nilai' => $nilaiPretest]);
        }

        // Ambil soal pertama dari database
        $firstQuestion = PretestOut::orderBy('id')->first();

        if (!$firstQuestion) {
            // Tidak ada soal sama sekali di database
            return view('frontend.pages.course.pretest')->with('info', 'Belum ada soal pretest yang tersedia.');
        }

        // Reset atau inisialisasi session untuk progres pretest
        Session::put('pretest_current_question_index', 0); // Index soal dimulai dari 0
        Session::put('pretest_correct_answers', 0); // Jumlah jawaban benar
        Session::put('pretest_answered_questions', []); // ID soal yang sudah dijawab

        // Kirim soal pertama ke view
        return view('frontend.pages.course.pretest', compact('firstQuestion'));
    }

    /**
     * Mengambil data soal (baik soal pertama atau soal berikutnya) via AJAX.
     * Dipanggil oleh JavaScript untuk memuat soal satu per satu.
     */
    public function getQuestion(Request $request)
    {
        $user = Auth::user();
        $questionIndex = Session::get('pretest_current_question_index', 0);
        $answeredQuestions = Session::get('pretest_answered_questions', []);

        $allQuestions = PretestOut::orderBy('id')->get(); // Ambil semua soal terurut
        $totalQuestions = $allQuestions->count();

        // Cari soal berikutnya yang belum dijawab
        $nextQuestion = null;
        for ($i = $questionIndex; $i < $totalQuestions; $i++) {
            if (!in_array($allQuestions[$i]->id, $answeredQuestions)) {
                $nextQuestion = $allQuestions[$i];
                Session::put('pretest_current_question_index', $i); // Update index
                break;
            }
        }

        if ($nextQuestion) {
            // return question data as JSON
            return response()->json([
                'question' => $nextQuestion,
                'total_questions' => $totalQuestions,
                'current_question_number' => count($answeredQuestions) + 1 // Nomor soal untuk UI
            ]);
        } else {
            // No more questions or all questions answered
            return response()->json([
                'question' => null,
                'total_questions' => $totalQuestions,
                'current_question_number' => $totalQuestions + 1 // Menunjukkan sudah selesai
            ], 200); // Menggunakan 200 OK, tapi dengan indikasi selesai
        }
    }


    /**
     * Memproses jawaban dari pengguna via AJAX.
     * Mengembalikan feedback benar/salah dan status soal berikutnya.
     */
    public function submitAnswer(Request $request)
    {
        $request->validate([
            'question_id' => 'required|exists:pretest_outs,id',
            'user_answer' => 'required|in:A,B,C,D,E',
        ]);

        $question = PretestOut::find($request->question_id);
        $user = Auth::user();

        // Cek apakah soal ini sudah dijawab
        $answeredQuestions = Session::get('pretest_answered_questions', []);
        if (in_array($question->id, $answeredQuestions)) {
            // Soal sudah dijawab, mungkin ingin abaikan atau berikan pesan
            return response()->json([
                'is_correct' => ($request->user_answer == $question->jawaban_benar),
                'correct_answer' => $question->jawaban_benar,
                'message' => 'Anda sudah menjawab soal ini.',
                'status' => 'already_answered'
            ]);
        }

        $isCorrect = ($request->user_answer == $question->jawaban_benar);

        // Update jumlah jawaban benar di session
        if ($isCorrect) {
            Session::increment('pretest_correct_answers');
        }

        // Tandai soal ini sudah dijawab
        Session::push('pretest_answered_questions', $question->id);

        $correctAnswersCount = Session::get('pretest_correct_answers', 0);
        $answeredQuestionsCount = count(Session::get('pretest_answered_questions', []));
        $totalQuestions = PretestOut::count(); // Ambil total soal

        // Tentukan apakah semua soal sudah dijawab
        $isFinished = ($answeredQuestionsCount >= $totalQuestions);

        if ($isFinished) {
            // Hitung nilai akhir dan simpan
            $nilai = ($correctAnswersCount / $totalQuestions) * 100;

            $nilaiPretest = NilaiPostPre::firstOrNew(
                ['fk_user_id' => $user->id, 'type' => 'pretest']
            );

            // Hanya update jika nilai saat ini lebih tinggi, atau jika belum ada nilai
            if ($nilaiPretest->nilai_exercise === null || $nilai > $nilaiPretest->nilai_exercise) {
                $nilaiPretest->nilai_exercise = $nilai;
                $nilaiPretest->save();
            }

            // Reset session untuk pretest
            Session::forget('pretest_current_question_index');
            Session::forget('pretest_correct_answers');
            Session::forget('pretest_answered_questions');

            return response()->json([
                'is_correct' => $isCorrect,
                'correct_answer' => $question->jawaban_benar,
                'message' => $isCorrect ? 'Jawaban Anda benar! 🎉' : 'Jawaban Anda salah. Jawaban yang benar adalah ' . $question->jawaban_benar . '.',
                'status' => 'finished',
                'final_score_id' => $nilaiPretest->id 
            ]);
        }

        return response()->json([
            'is_correct' => $isCorrect,
            'correct_answer' => $question->jawaban_benar,
            'message' => $isCorrect ? 'Jawaban Anda benar! 🎉' : 'Jawaban Anda salah. Jawaban yang benar adalah ' . $question->jawaban_benar . '.',
            'status' => 'continue'
        ]);
    }

    public function showNilai($id)
    {
        $nilai = NilaiPostPre::where('id', $id)->first();
        if (!$nilai) {
            return redirect()->route('home')->with('error', 'Nilai tidak ditemukan.');
        }
        return view('frontend.pages.course.showNilai', compact('nilai'));
    }

    /**
     * API untuk mendapatkan total jumlah soal.
     * Berguna untuk progress bar atau menentukan kapan test selesai.
     */
    public function getTotalQuestions()
    {
        $totalQuestions = PretestOut::count();
        return response()->json(['total_questions' => $totalQuestions]);
    }
}