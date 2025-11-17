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
            <div class="row">
                <!-- Main Content -->
                <div class="col-md-9 bordered-box card text-center">
                    {{-- <h1 class="mb-3 text-primary">{{ $materi->judul }}</h1> --}}
                    <embed src="{{ asset('storage/' . $materi->media) }}" type="application/pdf" width="100%" height="1000px">
                    {{-- <img src="{{ asset('/upload/gambar_materi/'.$materi->gambar_materi) }}" alt="Gambar Materi" class="img-fluid" style="max-width: 200px; margin: auto;">
                    <p class="text-start">{{ $materi->materi }}</p>
                    <a href="{{ 'https://' . $materi->tautan }}" target="_blank" class="btn btn-primary btn-sm mt-3">Kunjungi Tautan</a> --}}
                </div>

                <!-- Sidebar -->
                <div class="col-md-3">
                    <a href="{{ route('pretest.showSoal', ['elearningId' => $materi->fk_Elearning_id,'materiId'=>$materi->id]) }}">
                        <div class="bordered-box sidebar-card d-flex justify-content-between mb-3 card">
                            <span class="text-primary">Exercise</span>
                            <span class="text-muted">Klik disini untuk Latihan</span>
                        </div>
                    </a>
                </div>
            </div>
        </div>
    </section>
@endsection
