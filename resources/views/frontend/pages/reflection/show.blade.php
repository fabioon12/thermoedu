@extends('frontend.layouts.app')

@section('title', 'Detail Refleksi: ' . $reflection->title)

@section('styles')
<style>
    /* Styling Umum */
    .section-reflection-detail {
        padding: 60px 0;
        background-color: #f8f9fa;
        min-height: calc(100vh - 80px);
    }

    .detail-card {
        background-color: #ffffff;
        border-radius: 12px;
        box-shadow: 0 8px 25px rgba(0, 0, 0, 0.1);
        padding: 30px;
        margin-bottom: 30px;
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

    /* PDF Container Styling */
    .pdf-container {
        position: relative;
        width: 100%;
        padding-bottom: 141.4%; /* A4 aspect ratio (sqrt(2):1) */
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

    /* Chat Section Styling */
     .chat-card {
        display: flex;
        flex-direction: column;
        height: 100%; /* Agar mengisi tinggi parent, ini sudah ada tapi perlu penyesuaian lain */
        /* Hapus atau kurangi padding default jika ingin area pesan lebih besar */
        padding: 15px; /* Atau sesuaikan sesuai selera */
    }

    .chat-messages {
        flex-grow: 1; /* Agar pesan mengambil semua sisa ruang vertikal */
        max-height: none; /* Hapus batasan tinggi eksplisit agar bisa full height parent */
        overflow-y: auto; /* Tetap aktifkan scroll jika pesan banyak */
        padding: 15px; /* Sesuaikan padding internal area pesan */
        border: 1px solid #e9ecef;
        border-radius: 8px;
        /* margin-bottom: 15px; */ /* Hapus ini atau ubah menjadi 0 */
        background-color: #fefefe;
        display: flex; /* Tambahkan flex untuk mengatur pesan */
        flex-direction: column; /* Pesan akan tersusun vertikal */
        justify-content: flex-end; /* Dorong pesan ke bawah (terbaru) */
    }

    .chat-input-area {
        margin-top: 10px; /* Pertahankan sedikit margin atas untuk pemisah visual */
        /* Untuk memastikan chat-input-area ada di paling bawah jika chat-messages flex-grow: 1 */
        /* Auto margin-top ini sebenarnya tidak terlalu diperlukan jika parent adalah flex-column */
    }

    .chat-form {
        display: flex;
        align-items: flex-end; /* Menyelaraskan tombol dengan textarea */
        gap: 10px; /* Jarak antara textarea dan tombol */
        /* Hapus margin-top jika ada di sini */
    }

    .chat-form textarea {
        flex-grow: 1;
        resize: vertical; /* Izinkan resize vertikal jika diinginkan, atau none */
        min-height: 40px; /* Tinggi minimum textarea */
        max-height: 120px; /* Tinggi maksimum textarea saat di-resize */
    }

    /* Perbaikan agar kolom induk mengambil tinggi yang cukup */
    .section-reflection-detail {
        min-height: calc(100vh - 80px); /* Pertahankan ini */
        display: flex; /* Jadikan flex container */
        flex-direction: column; /* Susun item secara kolom */
    }

    .container-fluid {
        flex-grow: 1; /* Biarkan container-fluid mengambil sisa ruang */
        display: flex;
        flex-direction: column;
    }

    .row {
        flex-grow: 1; /* Biarkan row mengambil sisa ruang */
    }

    .col-lg-8 { /* Kolom untuk chat */
        display: flex;
        flex-direction: column;
        flex-grow: 1; /* Ini penting agar kolom chat bisa mengisi sisa tinggi */
    }

    .message-item {
        margin-bottom: 10px;
        padding: 8px 12px;
        border-radius: 15px;
        max-width: 80%;
        word-wrap: break-word; /* Memastikan teks panjang tidak meluber */
    }

    .message-item strong {
        font-size: 0.9em;
        color: #007bff;
    }

    .message-item .time {
        font-size: 0.75em;
        color: #888;
        float: right;
        margin-left: 10px;
    }

    .message-item.sent {
        background-color: #dcf8c6; /* Hijau muda untuk pesan sendiri */
        align-self: flex-end; /* Posisikan ke kanan */
        margin-left: auto;
    }

    .message-item.received {
        background-color: #e0e0e0; /* Abu-abu muda untuk pesan orang lain */
        align-self: flex-start; /* Posisikan ke kiri */
        margin-right: auto;
    }

    .chat-form {
        display: flex;
        gap: 10px;
    }

    .chat-form textarea {
        flex-grow: 1;
        resize: none; /* Nonaktifkan resize manual */
        border-radius: 8px;
        padding: 10px;
        border: 1px solid #ced4da;
    }

    .chat-form button {
        border-radius: 8px;
        padding: 10px 20px;
        font-weight: 600;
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
        .pdf-container {
            padding-bottom: 100%; /* Ubah ke 1:1 atau lebih pendek di mobile jika terlalu panjang */
        }
        .chat-card {
            margin-top: 30px; /* Tambah jarak di mobile jika pecah kolom */
        }
    }

    @media (max-width: 767px) { /* Untuk mobile */
        .section-reflection-detail {
            padding: 30px 0;
        }
        .detail-card {
            margin-bottom: 20px;
        }
        .download-btn {
            width: 100%;
        }
        .chat-form {
            flex-direction: column;
            gap: 10px;
        }
        .chat-form textarea, .chat-form button {
            width: 100%;
        }
    }
</style>
@endsection

@section('content')
<section class="section section-reflection-detail" style="background-image: url('{{ asset('frontend/assets/images/course-bg.jpg') }}'); margin-top: 5%;">
    <div class="container-fluid">
        <div class="row justify-content-center">
            <div class="col-lg-12">
                <div class="detail-card">
                    <h2 class="card-title-section text-center">{{ $reflection->title }}</h2>
                    @if ($reflection->description)
                        <p class="text-center text-muted">{{ $reflection->description }}</p>
                    @endif

                    <div class="row mt-4">
                        {{-- PDF Section (Left Column) --}}
                        <div class="col-lg-4 mb-4 mb-lg-0">
                            <div class="detail-card">
                                <h3 class="card-title-section">Bacaan</h3>
                                @if ($reflection->link)
                                    <a href="{{$reflection->link}}">Klik disini untuk melihat bacaan</a>
                                @else
                                    <div class="alert alert-warning text-center">
                                        File materi refleksi tidak tersedia.
                                    </div>
                                @endif
                            </div>
                            <div class="detail-card">
                                <h3 class="card-title-section">Materi Refleksi (PDF)</h3>
                                @if ($reflection->file)
                                    <div class="pdf-container">
                                        <iframe
                                            src="{{ asset('storage/refleksi_files/' . $reflection->file) }}"
                                            frameborder="0"
                                            width="100%"
                                            height="100%"
                                            style="display: block;"
                                            allowfullscreen>
                                        </iframe>
                                    </div>
                                @else
                                    <div class="alert alert-warning text-center">
                                        File materi refleksi tidak tersedia.
                                    </div>
                                @endif
                            </div>
                        </div>

                        {{-- Chat/Discussion Section (Right Column) --}}
                        <div class="col-lg-8">
                            <div class="detail-card chat-card">
                                <h3 class="card-title-section">Diskusi</h3>
                                @auth
                                    <div class="chat-messages" id="chat-messages">
                                        {{-- Messages will be loaded here by AJAX --}}
                                        <div class="text-center text-muted">Memuat pesan...</div>
                                    </div>

                                    <div class="chat-input-area mt-auto">
                                        <form id="chat-form" class="chat-form">
                                            @csrf
                                            <textarea name="chat" id="chat-message-input" class="form-control" rows="2" placeholder="Tulis pesan Anda..." required></textarea>
                                            <button type="submit" class="btn btn-primary">Kirim</button>
                                        </form>
                                        <div id="chat-error-message" class="text-danger mt-2" style="display: none;"></div>
                                    </div>
                                @else
                                    <div class="alert alert-info text-center">
                                        Anda harus <a href="{{ route('login') }}">login</a> untuk bergabung dalam diskusi.
                                    </div>
                                @endauth
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
</section>
@endsection

@section('script')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const chatMessages = document.getElementById('chat-messages');
        const chatForm = document.getElementById('chat-form');
        const chatMessageInput = document.getElementById('chat-message-input');
        const chatErrorMessage = document.getElementById('chat-error-message');

        const reflectionId = "{{ $reflection->id }}";
        const getDiscussionsUrl = "{{ route('api.discussions.get', $reflection->id) }}";
        const storeDiscussionUrl = "{{ route('api.discussions.store', $reflection->id) }}";
        const csrfToken = "{{ csrf_token() }}";
        const currentUserId = "{{ Auth::id() }}"; // Ambil ID user yang sedang login

        function scrollToBottom() {
            chatMessages.scrollTop = chatMessages.scrollHeight;
        }

        // Fungsi untuk memuat pesan
        async function loadMessages() {
            try {
                const response = await fetch(getDiscussionsUrl, {
                    method: 'GET',
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest',
                        'Content-Type': 'application/json',
                    }
                });

                if (!response.ok) {
                    throw new Error(`HTTP error! status: ${response.status}`);
                }

                const discussions = await response.json();
                chatMessages.innerHTML = ''; // Kosongkan dulu

                if (discussions.length === 0) {
                    chatMessages.innerHTML = '<div class="text-center text-muted">Belum ada diskusi. Jadilah yang pertama!</div>';
                } else {
                    discussions.forEach(discussion => {
                        const messageElement = document.createElement('div');
                        messageElement.classList.add('message-item');
                        if (discussion.is_current_user) {
                            messageElement.classList.add('sent');
                        } else {
                            messageElement.classList.add('received');
                        }
                        messageElement.innerHTML = `
                            <strong>${discussion.user_name}</strong>
                            <span class="time">${discussion.time}</span>
                            <p>${discussion.message}</p>
                        `;
                        chatMessages.appendChild(messageElement);
                    });
                }
                scrollToBottom();
            } catch (error) {
                console.error('Error loading discussions:', error);
                chatMessages.innerHTML = '<div class="alert alert-danger text-center">Gagal memuat diskusi. Silakan coba lagi.</div>';
            }
        }

        // Fungsi untuk mengirim pesan
        if (chatForm) {
            chatForm.addEventListener('submit', async function(e) {
                e.preventDefault();

                const message = chatMessageInput.value.trim();
                if (!message) {
                    chatErrorMessage.textContent = 'Pesan tidak boleh kosong.';
                    chatErrorMessage.style.display = 'block';
                    return;
                } else {
                    chatErrorMessage.style.display = 'none';
                }

                try {
                    const response = await fetch(storeDiscussionUrl, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': csrfToken,
                            'X-Requested-With': 'XMLHttpRequest',
                        },
                        // PERBAIKAN: Kirim 'chat' sesuai dengan nama input di Blade dan validasi Controller
                        body: JSON.stringify({ chat: message })
                    });

                    const data = await response.json();

                    if (response.ok && data.success) {
                        chatMessageInput.value = ''; // Kosongkan input
                        // Langsung tambahkan pesan yang baru dikirim ke UI
                        const messageElement = document.createElement('div');
                        messageElement.classList.add('message-item', 'sent');
                        messageElement.innerHTML = `
                            <strong>${data.discussion.user_name}</strong>
                            <span class="time">${data.discussion.time}</span>
                            <p>${data.discussion.message}</p> // data.discussion.message sudah benar
                        `;
                        chatMessages.appendChild(messageElement);
                        scrollToBottom(); // Scroll ke bawah setelah pesan baru
                    } else {
                        chatErrorMessage.textContent = data.message || 'Gagal mengirim pesan.';
                        chatErrorMessage.style.display = 'block';
                    }
                } catch (error) {
                    console.error('Error sending message:', error);
                    chatErrorMessage.textContent = 'Terjadi kesalahan saat mengirim pesan. Coba lagi nanti.';
                    chatErrorMessage.style.display = 'block';
                }
            });
        }

        loadMessages();

        @auth
        setInterval(loadMessages, 5000);
        @endauth
    });
</script>
@endsection