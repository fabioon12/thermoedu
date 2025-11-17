@extends('frontend.layouts.app')
@section('title','Event')

@section('styles')
<style>
    /* Custom Styles for Exercise Cards */

    /* Basic Card Styling */
    .event-card {
        background-color: #ffffff;
        border-radius: 12px; /* Lebih rounded */
        box-shadow: 0 8px 25px rgba(0, 0, 0, 0.1); /* Bayangan lebih halus dan dalam */
        overflow: hidden;
        transition: transform 0.3s ease, box-shadow 0.3s ease;
        display: flex;
        flex-direction: column;
        height: 100%; /* Memastikan tinggi kartu sama dalam grid */
    }

    .event-card:hover {
        transform: translateY(-8px); /* Efek naik saat di-hover */
        box-shadow: 0 15px 35px rgba(0, 0, 0, 0.15); /* Bayangan lebih kuat saat di-hover */
    }

    /* Card Banner/Image Styling */
    .event-card .card-banner {
        width: 100%;
        height: 220px; /* Tinggi gambar yang konsisten */
        overflow: hidden;
        border-bottom: 1px solid #eee; /* Sedikit pemisah visual */
    }

    .event-card .card-banner img {
        width: 100%;
        height: 100%;
        object-fit: cover; /* Memastikan gambar terisi penuh tanpa distorsi */
        transition: transform 0.3s ease;
    }

    .event-card:hover .card-banner img {
        transform: scale(1.05); /* Zoom in gambar saat di-hover */
    }

    /* Card Content Styling */
    .event-card .card-content {
        padding: 25px; /* Padding yang cukup */
        flex-grow: 1; /* Memastikan konten mengisi sisa ruang */
        display: flex;
        flex-direction: column;
        justify-content: space-between; /* Menjaga elemen di atas dan bawah terpisah */
    }

    .event-card .card-title {
        font-size: 1.7rem; /* Ukuran judul lebih besar */
        font-weight: 700; /* Lebih tebal */
        color: #333; /* Warna teks lebih gelap */
        margin-bottom: 15px;
        line-height: 1.3;
        text-decoration: none; /* Hapus underline default */
        transition: color 0.3s ease;
    }

    .event-card .card-title:hover {
        color: var(--ion-color-primary, #007bff); /* Ganti dengan warna primary theme Anda */
    }

    /* Button Link Styling */
    .event-card .btn-link {
        display: inline-flex; /* Agar ikon dan teks sejajar */
        align-items: center;
        gap: 8px; /* Jarak antara teks dan ikon */
        color: var(--ion-color-primary, #007bff); /* Warna sesuai tema */
        font-weight: 600;
        text-decoration: none;
        transition: color 0.3s ease;
        margin-top: 20px; /* Jarak dari judul */
    }

    .event-card .btn-link:hover {
        color: var(--ion-color-primary-dark, #0056b3); /* Warna lebih gelap saat di-hover */
    }

    .event-card .btn-link ion-icon {
        font-size: 1.2em; /* Ukuran ikon sedikit lebih besar */
    }

    /* General Layout Adjustments */
    .section.event {
        padding-top: 80px; /* Padding atas section */
        padding-bottom: 80px; /* Padding bawah section */
    }

    .section-title {
        text-align: center;
        font-size: 3rem; /* Ukuran judul section lebih besar */
        margin-bottom: 60px; /* Jarak bawah judul section */
        color: #222;
    }

    .grid-list {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
        gap: 30px;
        list-style: none;
        padding: 0;
        margin: 0 auto; /* <-- Tambahkan ini untuk menengahkan grid-list */
        max-width: 700px; /* <-- Sesuaikan lebar maksimal grid Anda agar bisa di-center */
        /* Misalnya, jika 2 kartu, 300px * 2 + 30px gap = 630px. Berikan sedikit margin */
        /* Anda bisa bereksperimen dengan nilai ini */
    }

    /* Tambahan: Pastikan container cukup lebar untuk efek center */
    .container {
        max-width: 900px; /* Contoh: pastikan container tidak terlalu lebar */
        margin: 0 auto;
        padding: 0 15px; /* Tambahkan padding agar ada ruang di sisi */
    }

    /* Responsive adjustments */
    @media (max-width: 768px) {
        .section-title {
            font-size: 2.5rem;
            margin-bottom: 40px;
        }

        .event-card .card-banner {
            height: 180px;
        }

        .event-card .card-content {
            padding: 20px;
        }

        .event-card .card-title {
            font-size: 1.5rem;
        }
    }

    @media (max-width: 576px) {
        .section.event {
            padding-top: 40px;
            padding-bottom: 40px;
        }

        .section-title {
            font-size: 2rem;
            margin-bottom: 30px;
        }

        .grid-list {
            grid-template-columns: 1fr; /* Satu kolom di layar sangat kecil */
        }

        .event-card .card-banner {
            height: 200px; /* Biarkan lebih tinggi sedikit untuk mobile */
        }
    }
</style>
@endsection

@section('content')
    <section class="section event" id="event" aria-label="event" style="margin-top: 5%;">
        <div class="container">

            <h2 class="h2 section-title">Exercise</h2>

            <ul class="grid-list">
                <li>
                    <div class="event-card">
                        <figure class="card-banner">
                            <img src="{{ asset('frontend/assets/images/1.png') }}" width="370"
                                height="100" loading="lazy"
                                alt="Pre-test" class="img-cover">
                        </figure>

                        <div class="card-content">
                            <h3 class="h3">
                                <a href="#" class="card-title">Pre-test</a>
                            </h3>

                            <a href="{{route('pretestOut.start')}}" class="btn-link">
                                <span class="span">Mulai Pre-test</span>
                                <ion-icon name="arrow-forward-outline" aria-hidden="true"></ion-icon>
                            </a>
                        </div>
                    </div>
                </li>

                <li>
                    <div class="event-card">
                        <figure class="card-banner">
                            <img src="{{ asset('frontend/assets/images/2.png') }}" width="370"
                                height="250" loading="lazy"
                                alt="Post-test" class="img-cover">
                        </figure>

                        <div class="card-content">
                            <h3 class="h3">
                                <a href="#" class="card-title">Post-test</a>
                            </h3>

                            <a href="{{route('posttest.start_test')}}" class="btn-link">
                                <span class="span">Mulai Post-test</span>
                                <ion-icon name="arrow-forward-outline" aria-hidden="true"></ion-icon>
                            </a>
                        </div>
                    </div>
                </li>
            </ul>

        </div>
    </section>
@endsection