@extends('frontend.layouts.app')

@section('title', 'Hasil Posttest')

@section('styles')
<style>
.section-result {
    padding: 80px 0; 
    background-color: #f7f9fc; 
    min-height: calc(100vh - 100px);
    display: flex;
    align-items: center;
    justify-content: center;
}

.result-card {
    background-color: #ffffff;
    border-radius: 12px; /* Sudut lebih membulat */
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08); /* Bayangan lebih dalam */
    padding: 40px; /* Padding yang lebih besar di dalam card */
    text-align: center;
    max-width: 1000px; /* Lebar maksimum card */
    width: 100%;
    margin: auto; /* Untuk memastikan pusatan horizontal jika tidak flex container */
    animation: fadeInScale 0.7s ease-out; /* Animasi muncul */
}

/* Animasi untuk card */
@keyframes fadeInScale {
    from {
        opacity: 0;
        transform: scale(0.9);
    }
    to {
        opacity: 1;
        transform: scale(1);
    }
}

/* Judul Card */
.result-card .card-title-main {
    font-size: 1.8rem; /* Ukuran judul lebih besar */
    font-weight: 700; /* Tebal */
    color: #343a40; /* Warna gelap */
    margin-bottom: 25px; /* Jarak bawah */
    position: relative;
    padding-bottom: 10px;
}

.result-card .card-title-main::after {
    content: '';
    position: absolute;
    left: 50%;
    transform: translateX(-50%);
    bottom: 0;
    width: 60px;
    height: 4px;
    background-color: #007bff; /* Garis bawah biru */
    border-radius: 2px;
}

/* Styling untuk teks "Nilai Pretest Kamu adalah:" */
.result-label {
    font-size: 1.2rem;
    color: #6c757d; /* Warna abu-abu sedang */
    margin-bottom: 15px;
    font-weight: 500;
}

/* Styling untuk Nilai */
.score-display {
    font-size: 4.5rem; /* Ukuran nilai sangat besar */
    font-weight: 800; /* Sangat tebal */
    color: #28a745; /* Warna hijau cerah untuk nilai, menunjukkan keberhasilan */
    line-height: 1;
    margin-bottom: 30px;
    letter-spacing: -2px; /* Sedikit rapat */
    animation: bounceIn 1s ease-out; /* Animasi untuk nilai */
}

/* Animasi untuk nilai */
@keyframes bounceIn {
    0% { transform: scale(0.3); opacity: 0; }
    50% { transform: scale(1.1); opacity: 1; }
    70% { transform: scale(0.9); }
    100% { transform: scale(1); }
}

/* Styling untuk tombol */
.btn-back-course {
    padding: 12px 30px;
    font-size: 1.1rem;
    font-weight: 600;
    border-radius: 50px; /* Tombol bulat */
    transition: all 0.3s ease;
    text-decoration: none; /* Hilangkan underline */
}

.btn-back-course:hover {
    transform: translateY(-3px); /* Efek hover naik */
    box-shadow: 0 8px 15px rgba(0, 123, 255, 0.2); /* Bayangan saat hover */
}
.sidebar-card {
    display: flex;
    align-items: left;
    gap: 10px;
    height: auto;
    padding: 10px;
    border: 1px solid #ddd;
    background-color: #fff;
    overflow: hidden;
    border-radius: 8px;
    margin-bottom: 15px; /* Tambahkan margin jika ada banyak card */
}

.sidebar-card img {
    width: 80px;
    height: 80px;
    object-fit: cover;
    border-radius: 8px;
}

.sidebar-card-content {
    flex: 1;
    text-align: left;
}

.sidebar-card-content span {
    font-size: 14px;
    font-weight: 500;
    color: #333;
    line-height: 1.4;
}

/* Media Queries for Responsiveness */
@media (max-width: 768px) {
    .result-card {
        padding: 30px 20px;
        margin: 20px; /* Margin pada layar kecil */
    }
    .result-card .card-title-main {
        font-size: 1.5rem;
    }
    .score-display {
        font-size: 3.5rem;
    }
    .result-label {
        font-size: 1rem;
    }
    .btn-back-course {
        padding: 10px 20px;
        font-size: 1rem;
    }
}
</style>
@endsection

@section('content')
    <div id="main">
        <header class="mb-3">
            <a href="#" class="burger-btn d-block d-xl-none">
                <i class="bi bi-justify fs-3"></i>
            </a>
        </header>


        <div class="page-content">
            <section class="section section-result">
                <div class="result-card"> 
                    <h2 class="card-title-main">Selamat! 🎉</h2> 
                    <p class="result-label">Nilai Posttest Kamu adalah:</p>
                    <div class="score-display">{{ round($nilai->nilai_exercise, 1) }}</div>

                    @if ($nilai->nilai_exercise >= 80)
                        <p class="text-success fw-bold mb-4">Performa yang sangat baik! Anda memiliki pemahaman yang kuat.</p>
                    @elseif ($nilai->nilai_exercise >= 60)
                        <p class="text-info fw-bold mb-4">Performa yang bagus! Ada beberapa area yang bisa ditingkatkan.</p>
                    @else
                        <p class="text-warning fw-bold mb-4">Terus semangat belajar! Anda bisa melakukannya lebih baik lagi.</p>
                    @endif
                    
                    <div class="d-flex justify-content-center">
                        <a href="{{ route('event.frontend') }}" class="btn btn-primary btn-back-course">
                            <i class="bi bi-arrow-left"></i> Kembali ke Dashboard
                        </a>
                    </div>
                </div>
            </section>
        </div>
    </div>
@endsection