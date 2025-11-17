@extends('frontend.layouts.app')

@section('title', 'Detail Praktikum: ' . $praktikum->nama_praktikum)

@section('styles')
<style>
    /* General Section Styling */
    .section-praktikum-detail {
        padding: 60px 0;
        background-color: #f8f9fa; /* Latar belakang abu-abu muda */
        min-height: calc(100vh - 80px); /* Minimal tinggi agar konten tidak terlalu pendek */
    }

    /* Card Styling */
    .detail-card {
        background-color: #ffffff;
        border-radius: 12px;
        box-shadow: 0 8px 25px rgba(0, 0, 0, 0.1);
        padding: 30px;
        margin-bottom: 30px; /* Jarak antar card jika ada beberapa */
    }

    .detail-card .card-title-section {
        font-size: 1.8rem;
        font-weight: 700;
        color: #343a40;
        margin-bottom: 25px;
        position: relative;
        padding-bottom: 10px;
    }

    .detail-card .card-title-section::after {
        content: '';
        position: absolute;
        left: 0;
        bottom: 0;
        width: 60px;
        height: 4px;
        background-color: #007bff;
        border-radius: 2px;
    }

    /* Video Container Styling (Responsive Embed) */
    .video-container {
        position: relative;
        width: 100%;
        padding-bottom: 56.25%; /* 16:9 Aspect Ratio (9 / 16 * 100%) */
        height: 0;
        overflow: hidden;
        border-radius: 8px;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
    }

    .video-container iframe {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        border: none;
    }

    /* PDF Container Styling (Responsive Embed) */
    .pdf-container {
        position: relative;
        width: 100%;
        padding-bottom: 141.4%; /* A4 aspect ratio (sqrt(2):1) for better PDF viewing */
        height: 0;
        overflow: hidden;
        border-radius: 8px;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
    }

    .pdf-container iframe {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        border: none;
    }

    /* Download Button Styling */
    .download-btn-wrapper {
        text-align: center;
        margin-top: 20px;
    }

    .download-btn {
        padding: 10px 25px;
        font-size: 1.1rem;
        font-weight: 600;
        border-radius: 50px;
        transition: all 0.3s ease;
    }

    .download-btn:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 15px rgba(0, 123, 255, 0.2);
    }

    /* Description Styling */
    .praktikum-description {
        font-size: 1.1rem;
        line-height: 1.7;
        color: #555;
        margin-bottom: 30px;
        white-space: pre-wrap; /* Mempertahankan format teks (misal: baris baru) */
    }

    /* Navigation Buttons */
    .navigation-buttons {
        display: flex;
        justify-content: space-between;
        margin-top: 40px;
        padding-top: 20px;
        border-top: 1px solid #e9ecef;
    }

    /* Responsive adjustments */
    @media (max-width: 991px) { /* Untuk tablet dan di bawahnya */
        .detail-card {
            padding: 20px;
        }
        .detail-card .card-title-section {
            font-size: 1.5rem;
            margin-bottom: 20px;
        }
        .praktikum-description {
            font-size: 1rem;
        }
        .pdf-container {
            padding-bottom: 100%; /* Ubah ke 1:1 atau lebih pendek di mobile jika terlalu panjang */
        }
    }

    @media (max-width: 767px) { /* Untuk mobile */
        .section-praktikum-detail {
            padding: 30px 0;
        }
        .detail-card {
            margin-bottom: 20px;
        }
        .download-btn {
            width: 100%; /* Tombol penuh lebar di mobile */
        }
        .navigation-buttons {
            flex-direction: column;
            gap: 15px; /* Jarak antar tombol di mobile */
        }
        .navigation-buttons .btn {
            width: 100%;
        }
    }
</style>
@endsection

@section('content')
<section class="section course" id="courses" aria-label="course" style="background-image: url('{{ asset('frontend/assets/images/course-bg.jpg') }}'); margin-top: 5%;">      
    <div class="row justify-content-center">
        <div class="col-lg-10">
            <div class="detail-card">
                <h2 class="card-title-section text-center">{{ $praktikum->nama_praktikum }}</h2>

                <div class="row mt-4">
                    {{-- Video Section --}}
                    <div class="col-12 mb-4 mb-lg-0">
                        <div class="detail-card">
                            <h3 class="card-title-section">Video Tutorial</h3>
                            @if ($youtubeId)
                                <div class="video-container">
                                    <iframe
                                        src="https://www.youtube.com/embed/{{ $youtubeId }}"
                                        title="YouTube video player"
                                        frameborder="0"
                                        allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                                        allowfullscreen>
                                    </iframe>
                                </div>
                            @else
                                <div class="alert alert-warning text-center">
                                    Video tutorial tidak tersedia atau link tidak valid.
                                </div>
                            @endif
                        </div>
                    </div>

                    {{-- PDF Section --}}
                    <div class="col-12">
                        <div class="detail-card">
                            <h3 class="card-title-section">Petunjuk Praktikum</h3>
                            @if ($praktikum->file)
                                <div class="pdf-container">
                                    
                                    <iframe
                                        src="{{ asset('storage/praktikum_files/' . $praktikum->file) }}"
                                        frameborder="0"
                                        width="100%"
                                        height="100%"
                                        style="display: block;"
                                        allowfullscreen>
                                    </iframe>
                                </div>
                            @else
                                <div class="alert alert-warning text-center">
                                    File petunjuk praktikum tidak tersedia.
                                </div>
                            @endif
                        </div>
                    </div>
                </div>

                <div class="navigation-buttons">
                    @if ($prevPraktikumId)
                        <a href="{{ route('practise.show', $prevPraktikumId) }}" class="btn btn-secondary btn-lg">
                            <i class="bi bi-arrow-left me-2"></i> Praktikum Sebelumnya
                        </a>
                    @else
                        <button class="btn btn-secondary btn-lg" disabled>
                            <i class="bi bi-arrow-left me-2"></i> Praktikum Sebelumnya
                        </button>
                    @endif

                    @if ($nextPraktikumId)
                        <a href="{{ route('practise.show', $nextPraktikumId) }}" class="btn btn-primary btn-lg">
                            Praktikum Selanjutnya <i class="bi bi-arrow-right ms-2"></i>
                        </a>
                    @else
                        <button class="btn btn-primary btn-lg" disabled>
                            Praktikum Selanjutnya <i class="bi bi-arrow-right ms-2"></i>
                        </button>
                    @endif
                </div>
            </div>
        </div>
    </div>
</section>
@endsection

@section('script')

@endsection