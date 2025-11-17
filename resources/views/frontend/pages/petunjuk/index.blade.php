@extends('frontend.layouts.app')

@section('title', 'Course')

@section('styles')
<style>
/* Sidebar card styling */
.sidebar-card {
    display: flex;
    align-items: left;
    gap: 10px; /* Tambahkan jarak antara gambar dan teks */
    height: auto; /* Biarkan tinggi elemen menyesuaikan konten */
    padding: 10px;
    border: 1px solid #ddd;
    background-color: #fff;
    overflow: hidden;
    border-radius: 8px; /* Opsional: tambahkan sudut melengkung */
}

.sidebar-card img {
    width: 80px; /* Tetapkan ukuran tetap untuk gambar */
    height: 80px; /* Pastikan ukuran gambar tetap */
    object-fit: cover; /* Pastikan gambar tidak terdistorsi */
    border-radius: 8px; /* Opsional: tambahkan sudut melengkung pada gambar */
}

.sidebar-card-content {
    flex: 1; /* Buat konten teks mengambil ruang yang tersisa */
    text-align: left;
}

.sidebar-card-content span {
    font-size: 14px;
    font-weight: 500;
    color: #333;
    line-height: 1.4;
}
</style>
@endsection

@section('content')
    <!-- #COURSE -->
    <section class="section course" id="courses" aria-label="course" style="background-image: url('{{ asset('frontend/assets/images/course-bg.jpg') }}'); margin-top: 5%;">
        <div class="container">
            <div class="row text-center align-items-center justify-content-center align-items-center">
                <!-- Main Content -->
                @foreach ($petunjuks as $petunjuk )
                <div style="width: 100%; max-width: 900px; margin: 0 auto; border: 1px solid #ccc;">
                    <iframe
                        src="{{ asset($petunjuk->media) }}"
                        frameborder="0"
                        width="100%"
                        height="900px"
                        style="display: block; border: none; overflow: auto;"
                        allowfullscreen
                    ></iframe>
                </div>
                <!-- <div class="col-12 bordered-box card text-center">
                    <img src="{{ asset($petunjuk->media) }}" alt="Peta Konsep" class="img-fluid w-100" style="height: auto;">
                </div> -->
                @endforeach


                <!-- Sidebar -->
                {{-- <div class="col-md-3">
                    <a href="{{ route('pretest.showSoal', ['pretestId' => $materi->fk_Elearning_id]) }}">
                        <div class="bordered-box sidebar-card d-flex justify-content-between mb-3 card">
                            <span class="text-primary">Pretest</span>
                            <span class="text-muted">Klik disini untuk Pretest</span>
                        </div>
                    </a>


                    @foreach($urutan_materis as $materi_sidebar)
                    <a href="{{ route('course.materi', ['id_Elearning' => $materi_sidebar->fk_Elearning_id, 'id_materi' => $materi_sidebar->id]) }}">
                      <div class="bordered-box sidebar-card mb-3 card justify-start">
                        <span style="text-align: left;">Materi ke {{$materi_sidebar->urutan}}</span>
                        <div class="sidebar-card-content">
                          <span class="text-primary" style="text-align: left;">{{ Str::limit($materi_sidebar->judul, 50) }}</span>
                        </div>
                      </div>
                    </a>
                  @endforeach

                  <a href="{{ route('postest.showSoal', ['postestId' => $materi->fk_Elearning_id]) }}">
                    <div class="bordered-box sidebar-card d-flex justify-content-between mb-3 card">
                        <span class="text-primary">Postest</span>
                        <span class="text-muted">Klik disini untuk Postest</span>
                    </div>
                </a>
                </div> --}}
            </div>
        </div>
    </section>
@endsection
