<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\backend\AbsensiGuruController;
use App\Http\Controllers\backend\AbsensiSiswaController;
use App\Http\Controllers\backend\ELearningController;
use App\Http\Controllers\backend\GuruController;
use App\Http\Controllers\backend\JawabanController;
use App\Http\Controllers\backend\JenjangController;
use App\Exports\NilaiExport;
use Maatwebsite\Excel\Facades\Excel;
use App\Http\Controllers\backend\JurusanController;
use App\Http\Controllers\backend\KelasController;
use App\Http\Controllers\backend\MataPelajaranController;
use App\Http\Controllers\backend\NilaiController;
use App\Http\Controllers\backend\PraktikumController;
use App\Http\Controllers\backend\RaportController;
use App\Http\Controllers\backend\RefleksiController;
use App\Http\Controllers\backend\SiswaController;
use App\Http\Controllers\backend\SoalController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\frontend\AboutController;
use App\Http\Controllers\frontend\BlogController;
use App\Http\Controllers\frontend\ContactController;
use App\Http\Controllers\frontend\CourseController;
use App\Http\Controllers\frontend\EventController;
use App\Http\Controllers\MateriController;
use App\Http\Controllers\PretestController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PetaKonsepController;
use App\Http\Controllers\PostestController;
use App\Http\Controllers\CapaianController;
use App\Http\Controllers\frontend\DiscussionController;
use App\Http\Controllers\frontend\PraktikumController as FrontendPraktikumController;
use App\Http\Controllers\frontend\ReflectionController;
use App\Http\Controllers\NilaiPostPreController;
use App\Http\Controllers\PetunjukController;
// use App\Http\Controllers\backend\PretestController;
// use App\Http\Controllers\backend\PostestController;
// use App\Http\Controllers\MateriController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PretestOutController;



// Route::get('/', function () {
//     return view('frontend.home');
// });

// frontend
Route::get('/', [HomeController::class, 'home']);
Route::get('about', [AboutController::class, 'index'])->name('about.frontend');

Route::get('course', [CourseController::class, 'index'])->name('course.frontend');
Route::get('event', [EventController::class, 'index'])->name('event.frontend');
Route::get('blog', [BlogController::class, 'index'])->name('blog.frontend');
Route::get('get-contact', [ContactController::class, 'index'])->name('contact.frontend');

// Route untuk user dan harus login
Route::middleware(['auth'])->group(function () {
    Route::group(['prefix'=>'practise','as'=>'practise.'], function(){
        Route::get('/', [FrontendPraktikumController::class, 'index'])->name('index');
        Route::get('/detail/{id}', [FrontendPraktikumController::class, 'show'])->name('show');
    });
    Route::group(['prefix'=>'reflection','as'=>'reflection.'], function(){
        Route::get('/', [ReflectionController::class, 'index'])->name('index');
        Route::get('/{reflection}', [ReflectionController::class, 'show'])->name('show');
    });
    Route::get('/api/reflections/{reflection}/discussions', [DiscussionController::class, 'getDiscussions'])->name('api.discussions.get');
    Route::post('/api/reflections/{reflection}/discussions', [DiscussionController::class, 'store'])->name('api.discussions.store');
});

Route::middleware(['auth', 'verified', 'admin'])->group(function () {

    Route::get('/home', [DashboardController::class, 'index'])->name('home');
    Route::get('/logouts', [LoginController::class, 'logout'])->name('logouts');

    Route::resource('jenjang', JenjangController::class);
    Route::resource('jurusan', JurusanController::class);
    Route::resource('mapel', MataPelajaranController::class);
    Route::resource('kelas_admin', KelasController::class);
    Route::resource('guru', GuruController::class);
    Route::resource('e_learning', ELearningController::class);
    Route::resource('soal', SoalController::class);
    Route::resource('jawaban', JawabanController::class);
    Route::resource('siswa', SiswaController::class);
    Route::resource('nilai', NilaiController::class);
    Route::resource('raports', RaportController::class);
    Route::resource('absensi-guru', AbsensiGuruController::class);
    Route::resource('absensi_siswa', AbsensiSiswaController::class);
    // Route::resource('pretest',PretestController::class);
    // Route::resource('postest',PostestController::class);
    // Route::prefix('materi')->group(function(){
    //     Route::controller(MateriController::class)->group(function () {
    //         Route::get('/', 'index')->name('materi.index');
    //         Route::get('/create', 'create')->name('materi.create'); // Tambahkan rute untuk aksi create
    //         Route::get('/{id}','show')->name('materi.show');
    //         Route::post('/', 'store')->name('materi.store');
    //         Route::get('/{id}/edit', 'edit')->name('materi.edit');
    //         Route::put('/{id}', 'update')->name('materi.update');
    //         Route::delete('/{id}', 'destroy')->name('materi.destroy');
    //     });
    // });
    // Route::get('/materi/{id}', [MateriController::class, 'form'])->name('materi.form');
    // Route::get('/pretest/{id}', [PretestController::class, 'form'])->name('pretest.form');
    // Route::get('/postest/{id}', [PostestController::class, 'form'])->name('postest.form');
    Route::get('/course/showOption/{id}', [CourseController::class, 'showOption'])->name('course.showOption');
    Route::get('/course/showImage/{elearningId}', [CourseController::class, 'showImagesMateri'])->name('course.showImagesMateri');
    Route::get('/course/Elearning/{materiId}', [CourseController::class, 'materi'])->name('course.materi');
    Route::get('/materi/index/{id}', [MateriController::class, 'index'])->name('materi.index');
    Route::get('/materi/create/{id}', [MateriController::class, 'create'])->name('materi.create');
    Route::post('/materi', [MateriController::class, 'store'])->name('materi.store');
    Route::get('/materi/{materiId}/edit', [MateriController::class, 'edit'])->name('materi.edit');
    Route::put('/materi/{materiId}', [MateriController::class, 'update'])->name('materi.update');
    Route::delete('/materi/{materiId}', [MateriController::class, 'destroy'])->name('materi.destroy');

    Route::get('/pretest/{id}/index', [PretestController::class, 'index'])->name('pretest.index');
    Route::get('/pretest/{elearningId}/{materiId}/create', [PretestController::class, 'create'])->name('pretest.create');
    // Route::get('/pretest//{id}', [PretestController::class, 'create'])->name('pretest.create');
    Route::post('/pretest', [PretestController::class, 'store'])->name('pretest.store');
    Route::get('/pretest/{elearningId}/{materiId}/edit', [PretestController::class, 'edit'])->name('pretest.edit');
    Route::put('/pretest/{id}', [PretestController::class, 'update'])->name('pretest.update');
    Route::delete('/pretest/{Id}', [PretestController::class, 'destroy'])->name('pretest.destroy');
    Route::get('/pretest/{elearningId}/{materiId}/showSoal', [PretestController::class, 'showSoal'])->name('pretest.showSoal');
    Route::post('/pretest/koreksi', [PretestController::class, 'koreksi'])->name('pretest.koreksi');
    Route::get('/pretest/{id}/showNilai', [PretestController::class, 'showNilai'])->name('pretest.showNilai');

    Route::get('/pretestOut', [PretestOutController::class, 'index'])->name('pretestOut.index');
    Route::get('/pretestOut/create', [PretestOutController::class, 'create'])->name('pretestOut.create');
    // Route::get('/pretestOut//{id}', [PretestOutController::class, 'create'])->name('pretestOut.create');
    Route::post('/pretestOut', [PretestOutController::class, 'store'])->name('pretestOut.store');
    Route::get('/pretestOut/edit/{id}', [PretestOutController::class, 'edit'])->name('pretestOut.edit');
    Route::put('/pretestOut/{id}', [PretestOutController::class, 'update'])->name('pretestOut.update');
    Route::delete('/pretestOut/{Id}', [PretestOutController::class, 'destroy'])->name('pretestOut.destroy');
    Route::get('pretestOut/start', [PretestOutController::class, 'showPretestPage'])->name('pretestOut.start');
    Route::get('pretestOut/get-question', [PretestOutController::class, 'getQuestion'])->name('pretestOut.get_question');
    Route::post('pretestOut/submit-answer', [PretestOutController::class, 'submitAnswer'])->name('pretestOut.submit_answer');
    Route::get('pretestOut/nilai/{id}', [PretestOutController::class, 'showNilai'])->name('pretestOut.showNilai');
    Route::get('/export-nilai', function () {
        return Excel::download(new NilaiExport, 'nilai.xlsx');
    })->name('export.nilai');
    Route::get('/postest', [PostestController::class, 'index'])->name('postest.index');
    Route::get('/postest/create', [PostestController::class, 'create'])->name('postest.create');
    Route::post('/postest', [PostestController::class, 'store'])->name('postest.store');
    Route::get('/postest/edit/{id}', [PostestController::class, 'edit'])->name('postest.edit');
    Route::put('/postest/{id}', [PostestController::class, 'update'])->name('postest.update');
    Route::delete('/postest/{id}', [PostestController::class, 'destroy'])->name('postest.destroy');
    Route::get('/posttest/start-test', [PostestController::class, 'showPosttestPage'])->name('posttest.start_test');
    Route::get('/posttest/get-question', [PostestController::class, 'getQuestion'])->name('posttest.get_question');
    Route::post('/posttest/submit-answer', [PostestController::class, 'submitAnswer'])->name('posttest.submit_answer');
    Route::get('/posttest/nilai/{id}', [PostestController::class, 'showNilai'])->name('posttest.showNilai');


    Route::get('/nilai',[NilaiPostPreController::class,'index'])->name('nilai.index');


    Route::group(['prefix'=>'petaKonseps','as'=>'petaKonsep.'], function(){
        Route::get('/', [PetaKonsepController::class, 'frontend'])->name('frontend');
        Route::get('/index', [PetaKonsepController::class, 'index'])->name('index');
        Route::get('/create', [PetaKonsepController::class, 'create'])->name('create');
        Route::post('/', [PetaKonsepController::class, 'store'])->name('store');
        Route::get('/{id}/edit', [PetaKonsepController::class, 'edit'])->name('edit');
        Route::patch('/{id}', [PetaKonsepController::class, 'update'])->name('update');
        Route::delete('/{id}', [PetaKonsepController::class, 'destroy'])->name('destroy');
        Route::post('/koreksi', [PetaKonsepController::class, 'koreksi'])->name('koreksi');
        Route::get('/{id}/showPetaKonsep', [PetaKonsepController::class, 'showPetaKonsep'])->name('showPetaKonsep');
    });

    Route::group(['prefix'=>'petunjuks','as'=>'petunjuk.'], function(){
        Route::get('/', [PetunjukController::class, 'frontend'])->name('frontend');
        Route::get('/index', [PetunjukController::class, 'index'])->name('index');
        Route::get('/create', [PetunjukController::class, 'create'])->name('create');
        Route::post('/', [PetunjukController::class, 'store'])->name('store');
        Route::get('/{id}/edit', [PetunjukController::class, 'edit'])->name('edit');
        Route::patch('/{id}', [PetunjukController::class, 'update'])->name('update');
        Route::delete('/{id}', [PetunjukController::class, 'destroy'])->name('destroy');
        Route::post('/koreksi', [PetunjukController::class, 'koreksi'])->name('koreksi');
        Route::get('/{id}/showPetaKonsep', [PetunjukController::class, 'showPetaKonsep'])->name('showPetaKonsep');
    });

    Route::group(['prefix'=>'capaians','as'=>'capaian.'], function(){
        Route::get('/{id}/index', [CapaianController::class, 'index'])->name('index');
        Route::get('/pretest/{id}/create', [CapaianController::class, 'create'])->name('create');
        Route::post('/', [CapaianController::class, 'store'])->name('store');
        Route::get('/{postestId}/edit', [CapaianController::class, 'edit'])->name('edit');
        Route::patch('/{id}', [CapaianController::class, 'update'])->name('update');
        Route::delete('/{id}', [CapaianController::class, 'destroy'])->name('destroy');
        Route::post('/koreksi', [CapaianController::class, 'koreksi'])->name('koreksi');
        Route::get('/{id}/showCapaian', [CapaianController::class, 'showCapaian'])->name('showCapaian');
    });

    Route::group(['prefix'=>'praktikum','as'=>'praktikum.'], function(){
        Route::get('/', [PraktikumController::class, 'index'])->name('index');
        Route::get('edit/{id?}', [PraktikumController::class, 'edit'])->name('edit');
        Route::post('/', [PraktikumController::class, 'store'])->name('store');
        Route::post('update/{id}', [PraktikumController::class, 'update'])->name('update');
        Route::delete('/delete/{id}', [PraktikumController::class, 'single_destroy'])->name('single_destroy');
    });

    Route::group(['prefix'=>'refleksi','as'=>'refleksi.'], function(){
        Route::get('/', [RefleksiController::class, 'index'])->name('index');
        Route::get('edit/{id?}', [RefleksiController::class, 'edit'])->name('edit');
        Route::post('/', [RefleksiController::class, 'store'])->name('store');
        Route::post('update/{id}', [RefleksiController::class, 'update'])->name('update');
        Route::delete('/delete/{id}', [RefleksiController::class, 'single_destroy'])->name('single_destroy');
    });

});

Auth::routes();

