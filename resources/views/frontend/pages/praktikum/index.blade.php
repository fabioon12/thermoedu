@extends('frontend.layouts.app')

@section('title', 'Daftar Praktikum')

@section('styles')
<style>
    .section-praktikum-list {
        padding: 60px 0;
        background-color: #f8f9fa;
        min-height: calc(100vh - 80px);
    }

    .praktikum-card {
        background-color: #ffffff;
        border-radius: 12px;
        box-shadow: 0 8px 20px rgba(0, 0, 0, 0.08);
        transition: transform 0.3s ease, box-shadow 0.3s ease;
        overflow: hidden; /* Pastikan konten tidak meluber */
        display: flex;
        flex-direction: column; /* Pastikan konten kartu menumpuk vertikal */
        height: 100%; /* Penting untuk kartu dengan tinggi yang sama */
    }

    .praktikum-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 12px 25px rgba(0, 0, 0, 0.15);
    }

    .praktikum-card-image {
        width: 100%;
        height: 200px; /* Tinggi gambar yang konsisten */
        object-fit: cover; /* Pastikan gambar memenuhi area tanpa terdistorsi */
        border-top-left-radius: 12px;
        border-top-right-radius: 12px;
    }

    .praktikum-card-body {
        padding: 20px;
        flex-grow: 1; /* Konten body mengambil sisa ruang */
        display: flex;
        flex-direction: column;
    }

    .praktikum-card-title {
        font-size: 1.5rem;
        font-weight: 700;
        color: #343a40;
        margin-bottom: 10px;
    }

    .praktikum-card-description {
        font-size: 0.95rem;
        color: #6c757d;
        line-height: 1.6;
        margin-bottom: 15px;
        flex-grow: 1; /* Deskripsi mengambil sisa ruang di body */
        overflow: hidden; /* Sembunyikan jika teks terlalu panjang */
        text-overflow: ellipsis; /* Tambahkan elipsis */
        display: -webkit-box;
        -webkit-line-clamp: 3; /* Batasi 3 baris */
        -webkit-box-orient: vertical;
    }

    .praktikum-card-footer {
        padding: 0 20px 20px; /* Padding di bagian bawah */
    }

    .praktikum-card .btn-primary {
        width: 100%;
        border-radius: 50px;
        font-weight: 600;
        transition: background-color 0.3s ease, border-color 0.3s ease;
    }
    
    /* Tombol untuk kembali ke halaman utama jika ada */
    .back-to-home-btn {
        margin-bottom: 30px;
    }

    /* Media queries for responsiveness */
    @media (max-width: 767px) {
        .praktikum-card-image {
            height: 180px;
        }
        .praktikum-card-title {
            font-size: 1.3rem;
        }
        .praktikum-card-description {
            font-size: 0.9rem;
            -webkit-line-clamp: 4; /* Batasi lebih banyak baris di mobile */
        }
    }
</style>
@endsection

@section('content')
    <section class="section course" id="courses" aria-label="course" style="background-image: url('{{ asset('frontend/assets/images/course-bg.jpg') }}'); margin-top: 5%;">
        <div class="container">
            <div class="row text-center align-items-center justify-content-center align-items-center">
                @forelse ($praktikums as $praktikum)
                    <div class="col-lg-4 col-md-6 mb-4">
                        <div class="praktikum-card">
                    
                            <div class="praktikum-card-body">
                                <h5 class="praktikum-card-title">{{ $praktikum->nama_praktikum }}</h5>
                                <p class="praktikum-card-description">
                                    {{-- Batasi deskripsi agar tidak terlalu panjang --}}
                                    {{ Str::limit($praktikum->deskripsi_praktikum, 120, '...') }}
                                </p>
                            </div>
                            <div class="praktikum-card-footer">
                                <a href="{{ route('practise.show', $praktikum->id) }}" class="btn btn-primary">Lihat Detail</a>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-12">
                        <div class="alert alert-info text-center" role="alert">
                            Belum ada praktikum yang tersedia saat ini.
                        </div>
                    </div>
                @endforelse
            </div>
        </div>
    </section>

@endsection

@section('script')

@endsection