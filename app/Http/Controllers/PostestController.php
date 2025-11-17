<?php

namespace App\Http\Controllers;

use App\Models\Postest; // Pastikan model Postest sudah benar
use App\Models\ELearning; // Pastikan ini digunakan jika relevan
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\NilaiPostPre;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Session; // Tambahkan ini untuk session

class PostestController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $postests = Postest::all();
        return view('backend.pages.postest.index', compact('postests'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('backend.pages.postest.create');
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
            'gambar' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048'
        ]);

        $gambarPath = null;

        if ($request->hasFile('gambar')) {
            $file = $request->file('gambar');
            $filename = 'gambar_' . Str::uuid() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('postestImage/'), $filename); // Pastikan folder ini benar
            $gambarPath = 'postestImage/' . $filename;
        }

        Postest::create([
            'pertanyaan' => $request->pertanyaan,
            'jawaban_A' => $request->jawaban_A,
            'jawaban_B' => $request->jawaban_B,
            'jawaban_C' => $request->jawaban_C,
            'jawaban_D' => $request->jawaban_D,
            'jawaban_E' => $request->jawaban_E,
            'jawaban_benar' => $request->jawaban_benar,
            'gambar' => $gambarPath,
        ]);

        return redirect()->back()->with('success', 'Pertanyaan postest berhasil ditambahkan!');
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $postest = Postest::findOrFail($id);
        return view('backend.pages.postest.create', compact('postest')); // Sesuaikan jika 'create' bukan untuk show
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $postests = Postest::where('id', $id)->get();
        return view('backend.pages.postest.edit', compact('postests'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $postest)
    {
        $select_postest = Postest::findOrFail($postest); // Mengubah $select_pretest menjadi $select_postest
        $validated = $request->validate([
            'pertanyaan' => 'required|string',
            'jawaban_A' => 'required|string',
            'jawaban_B' => 'required|string',
            'jawaban_C' => 'required|string',
            'jawaban_D' => 'required|string',
            'jawaban_E' => 'required|string',
            'jawaban_benar' => 'required|string|in:A,B,C,D,E',
            'gambar' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048'
        ]);

        if ($request->hasFile('gambar')) {
            if ($select_postest->gambar && file_exists(public_path($select_postest->gambar))) {
                unlink(public_path($select_postest->gambar));
            }

            $file = $request->file('gambar');
            $filename = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
            $filePath = 'postestImage/' . $filename; // Pastikan folder ini benar
            $file->move(public_path('postestImage/'), $filename);

            $validated['gambar'] = $filePath;
        }
        $select_postest->update($validated);
        return response()->json(['message' => 'Soal berhasil diperbarui']);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($postest)
    {
        $postestselect = Postest::findOrFail($postest); // Mengubah $pretestselect menjadi $postestselect
        // Hapus gambar terkait jika ada
        if ($postestselect->gambar && file_exists(public_path($postestselect->gambar))) {
            unlink(public_path($postestselect->gambar));
        }
        $postestselect->delete();

        return response()->json(['message' => 'Soal berhasil dihapus']);
    }

    // --- METODE BARU/MODIFIKASI UNTUK FITUR SATU SOAL PER LAYAR (POSTTEST) ---

    /**
     * Menampilkan halaman posttest dengan soal pertama atau soal yang sedang dikerjakan.
     * Initial entry point for the single question test.
     */
    public function showPosttestPage()
    {
        $user = Auth::user();
        $nilaiPosttest = NilaiPostPre::where('fk_user_id', $user->id)
                                    ->where('type', 'posttest')
                                    ->first();

        // Jika user sudah pernah mengerjakan posttest dan ada nilainya
        if ($nilaiPosttest && $nilaiPosttest->nilai_exercise !== null) {
            return redirect()->route('posttest.showNilai', $nilaiPosttest->id);
        }

        // Ambil soal pertama dari database
        $firstQuestion = Postest::orderBy('id')->first(); // Menggunakan model Postest

        if (!$firstQuestion) {
            // Tidak ada soal sama sekali di database
            return view('frontend.pages.course.postest')->with('info', 'Belum ada soal posttest yang tersedia.');
        }

        // Reset atau inisialisasi session untuk progres posttest
        Session::put('posttest_current_question_index', 0); // Index soal dimulai dari 0
        Session::put('posttest_correct_answers', 0); // Jumlah jawaban benar
        Session::put('posttest_answered_questions', []); // ID soal yang sudah dijawab

        // Kirim soal pertama ke view (meskipun view akan memuatnya via AJAX)
        // Kita tetap perlu mengirimkan sesuatu agar view bisa di-render
        return view('frontend.pages.course.postest', compact('firstQuestion'));
    }

    /**
     * Mengambil data soal (baik soal pertama atau soal berikutnya) via AJAX.
     * Dipanggil oleh JavaScript untuk memuat soal satu per satu.
     */
    public function getQuestion(Request $request)
    {
        $user = Auth::user();
        $questionIndex = Session::get('posttest_current_question_index', 0);
        $answeredQuestions = Session::get('posttest_answered_questions', []);

        $allQuestions = Postest::orderBy('id')->get(); // Menggunakan model Postest
        $totalQuestions = $allQuestions->count();

        // Cari soal berikutnya yang belum dijawab
        $nextQuestion = null;
        for ($i = $questionIndex; $i < $totalQuestions; $i++) {
            if (!in_array($allQuestions[$i]->id, $answeredQuestions)) {
                $nextQuestion = $allQuestions[$i];
                Session::put('posttest_current_question_index', $i); // Update index
                break;
            }
        }

        if ($nextQuestion) {
            return response()->json([
                'question' => $nextQuestion,
                'total_questions' => $totalQuestions,
                'current_question_number' => count($answeredQuestions) + 1
            ]);
        } else {
            // No more questions or all questions answered
            return response()->json([
                'question' => null,
                'total_questions' => $totalQuestions,
                'current_question_number' => $totalQuestions + 1
            ], 200);
        }
    }

    /**
     * Memproses jawaban dari pengguna via AJAX.
     * Mengembalikan feedback benar/salah dan status soal berikutnya.
     */
    public function submitAnswer(Request $request)
    {
        $request->validate([
            'question_id' => 'required|exists:postests,id', // Pastikan tabel 'postests'
            'user_answer' => 'required|in:A,B,C,D,E',
        ]);

        $question = Postest::find($request->question_id); // Menggunakan model Postest
        $user = Auth::user();

        // Cek apakah soal ini sudah dijawab
        $answeredQuestions = Session::get('posttest_answered_questions', []);
        if (in_array($question->id, $answeredQuestions)) {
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
            Session::increment('posttest_correct_answers');
        }

        // Tandai soal ini sudah dijawab
        Session::push('posttest_answered_questions', $question->id);

        $correctAnswersCount = Session::get('posttest_correct_answers', 0);
        $answeredQuestionsCount = count(Session::get('posttest_answered_questions', []));
        $totalQuestions = Postest::count(); // Menggunakan model Postest

        // Tentukan apakah semua soal sudah dijawab
        $isFinished = ($answeredQuestionsCount >= $totalQuestions);

        if ($isFinished) {
            // Hitung nilai akhir dan simpan
            $nilai = ($correctAnswersCount / $totalQuestions) * 100;

            $nilaiPosttest = NilaiPostPre::firstOrNew(
                ['fk_user_id' => $user->id, 'type' => 'posttest'] // type 'posttest'
            );

            // Hanya update jika nilai saat ini lebih tinggi, atau jika belum ada nilai
            if ($nilaiPosttest->nilai_exercise === null || $nilai > $nilaiPosttest->nilai_exercise) {
                $nilaiPosttest->nilai_exercise = $nilai;
                $nilaiPosttest->save();
            }

            // Bersihkan session posttest setelah selesai
            Session::forget('posttest_current_question_index');
            Session::forget('posttest_correct_answers');
            Session::forget('posttest_answered_questions');

            return response()->json([
                'is_correct' => $isCorrect,
                'correct_answer' => $question->jawaban_benar,
                'message' => $isCorrect ? 'Jawaban Anda benar! 🎉' : 'Jawaban Anda salah. Jawaban yang benar adalah ' . $question->jawaban_benar . '.',
                'status' => 'finished',
                'final_score_id' => $nilaiPosttest->id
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
        // Mengarahkan ke view yang berbeda untuk nilai posttest
        return view('frontend.pages.course.showNilaiPost', compact('nilai'));
    }

    /**
     * API untuk mendapatkan total jumlah soal posttest.
     */
    public function getTotalQuestions()
    {
        $totalQuestions = Postest::count();
        return response()->json(['total_questions' => $totalQuestions]);
    }
}