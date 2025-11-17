@extends('frontend.layouts.app')

@section('title', 'Posttest')
@section('styles')
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css">
@endesection
@section('content')
    <div id="main">
        <header class="mb-3">
            <a href="#" class="burger-btn d-block d-xl-none">
                <i class="bi bi-justify fs-3"></i>
            </a>
        </header>
        <div class="page-content p-3 p-md-5">
            <section class="section">
                <div class="card shadow-sm rounded-lg mx-auto" style="max-width: 800px;">
                    <div class="card-header bg-primary text-white d-flex flex-column flex-md-row justify-content-between align-items-center rounded-top-lg p-3 p-md-4">
                        <h5 class="card-title mb-0">
                            Soal <span id="currentQuestionNumber" style="display: inline-block">0</span> dari <span id="totalQuestionsCount" style="display: inline-block">0</span>
                        </h5>
                        <div class="progress w-100 w-md-50 ms-md-3" style="height: 10px;">
                            <div class="progress-bar bg-info" role="progressbar" id="progressBar" style="width: 0%;" aria-valuenow="0" aria-valuemin="0" aria-valuemax="100"></div>
                        </div>
                    </div>
                    <div class="card-body p-3 p-md-4">
                        <div id="questionContainer" class="mb-4 text-start">
                            <p class="text-muted text-center">Memuat soal...</p>
                        </div>

                        <div class="d-flex justify-content-center mt-4 mt-md-5">
                            <button class="btn btn-primary btn-lg px-4 d-none" id="nextQuestionBtn">Soal Selanjutnya</button>
                            <button class="btn btn-success btn-lg px-4 d-none" id="finishTestBtn"><i class="bi bi-check-circle me-2"></i>Selesai Posttest</button>
                        </div>
                    </div>
                </div>
            </section>
        </div>
    </div>
@endsection

@section('script')
<script src="{{ asset('jquery/jquery-3.7.1.min.js') }}"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"></script>
<script>
    $(document).ready(function() {
        let currentQuestionId = null;
        let currentQuestionNumber = 0;
        let totalQuestions = 0;
        let isLoadingQuestion = false;

        function clearFeedback() {
            $('.answer-option').removeClass('border border-success border-danger correct-answer wrong-answer highlight-correct');
            $('.answer-option input[type="radio"]').prop('disabled', false).prop('checked', false);
        }

        function loadNextQuestion() {
            if (isLoadingQuestion) return;

            isLoadingQuestion = true;
            clearFeedback();
            $('#nextQuestionBtn').addClass('d-none');

            $('#questionContainer').html('<div class="text-center text-muted py-5"><div class="spinner-border text-primary" role="status"><span class="visually-hidden">Loading...</span></div><p class="mt-2">Memuat soal...</p></div>');

            $.ajax({
                url: "{{ route('posttest.get_question') }}",
                method: 'GET',
                success: function(response) {
                    isLoadingQuestion = false;
                    let question = response.question;
                    totalQuestions = response.total_questions;
                    currentQuestionNumber = response.current_question_number;

                    $('#totalQuestionsCount').text(totalQuestions);

                    if (question) {
                        currentQuestionId = question.id;
                        $('#currentQuestionNumber').text(currentQuestionNumber);

                        let progress = (currentQuestionNumber - 1) / totalQuestions * 100;
                        $('#progressBar').css('width', progress + '%').attr('aria-valuenow', progress);

                        let questionHtml = `
                            <div class="w-100">
                                <p class="h5 mb-4 text-start">${question.pertanyaan}</p>
                                ${question.gambar ? `<div class="text-center mb-4"><img src="{{ asset('') }}${question.gambar}" alt="Gambar Soal" class="img-fluid rounded shadow-sm" style="max-height: 300px;"></div>` : ''}
                                <div class="list-group list-group-flush w-100">
                                    <label class="list-group-item d-flex align-items-center answer-option">
                                        <input class="form-check-input me-3" type="radio" name="user_answer" value="A">
                                        <span class="fs-4 fw-normal">A. ${question.jawaban_A}</span>
                                    </label>
                                    <label class="list-group-item d-flex align-items-center answer-option">
                                        <input class="form-check-input me-3" type="radio" name="user_answer" value="B">
                                        <span class="fs-4 fw-normal">B. ${question.jawaban_B}</span>
                                    </label>
                                    <label class="list-group-item d-flex align-items-center answer-option">
                                        <input class="form-check-input me-3" type="radio" name="user_answer" value="C">
                                        <span class="fs-4 fw-normal">C. ${question.jawaban_C}</span>
                                    </label>
                                    <label class="list-group-item d-flex align-items-center answer-option">
                                        <input class="form-check-input me-3" type="radio" name="user_answer" value="D">
                                        <span class="fs-4 fw-normal">D. ${question.jawaban_D}</span>
                                    </label>
                                    <label class="list-group-item d-flex align-items-center answer-option">
                                        <input class="form-check-input me-3" type="radio" name="user_answer" value="E">
                                        <span class="fs-4 fw-normal">E. ${question.jawaban_E}</span>
                                    </label>
                                </div>
                            </div>
                        `;
                        $('#questionContainer').html(questionHtml);

                    } else {
                        let finalProgress = (totalQuestions > 0) ? (totalQuestions / totalQuestions) * 100 : 100;
                        $('#progressBar').css('width', finalProgress + '%').attr('aria-valuenow', finalProgress);

                        $('#questionContainer').html('<div class="alert alert-info text-center py-4">Anda telah menyelesaikan semua soal! Tekan "Selesai Posttest" untuk melihat nilai Anda.</div>'); // Teks diganti jadi Posttest
                        $('#currentQuestionNumber').text(totalQuestions);
                        $('#nextQuestionBtn').addClass('d-none');
                        $('#finishTestBtn').removeClass('d-none');
                    }
                },
                error: function(xhr, status, error) {
                    isLoadingQuestion = false;
                    console.error("Error loading question:", xhr.responseText);
                    $('#questionContainer').html('<div class="alert alert-danger text-center py-4">Gagal memuat soal. Silakan coba lagi.</div>');
                    $('#nextQuestionBtn').addClass('d-none');
                    $('#finishTestBtn').removeClass('d-none');
                }
            });
        }

        $(document).on('change', 'input[name="user_answer"]', function() {
            let userAnswer = $(this).val();
            let selectedOptionLabel = $(this).closest('.answer-option');

            $('input[name="user_answer"]').prop('disabled', true);

            $.ajax({
                url: "{{ route('posttest.submit_answer') }}",
                method: 'POST',
                data: {
                    _token: "{{ csrf_token() }}",
                    question_id: currentQuestionId,
                    user_answer: userAnswer
                },
                success: function(response) {
                    if (response.is_correct) {
                        selectedOptionLabel.addClass('border-success correct-answer');
                        Swal.fire({
                            icon: 'success',
                            title: 'Benar! 🎉',
                            text: response.message,
                            showConfirmButton: false,
                            timer: 1500
                        });
                    } else {
                        selectedOptionLabel.addClass('border-danger wrong-answer');
                        $('.answer-option input[value="' + response.correct_answer + '"]').closest('.answer-option').addClass('border-success highlight-correct');
                        Swal.fire({
                            icon: 'error',
                            title: 'Salah! 😔',
                            text: response.message,
                            showConfirmButton: false,
                            timer: 2500
                        });
                    }

                    if (response.status === 'finished') {
                        $('#nextQuestionBtn').addClass('d-none');
                        $('#finishTestBtn').removeClass('d-none');
                        Swal.fire({
                            title: 'Posttest Selesai!', 
                            text: 'Anda telah menyelesaikan semua soal. Tekan "Lihat Hasil" untuk melihat nilai Anda.',
                            icon: 'info',
                            confirmButtonText: 'Lihat Hasil'
                        }).then((result) => {
                            if (result.isConfirmed && response.final_score_id) {
                                window.location.href = "{{ route('posttest.showNilai', '') }}/" + response.final_score_id; 
                            } else {
                                window.location.href = "{{ route('postest.index') }}";
                            }
                        });
                    } else {
                        $('#nextQuestionBtn').removeClass('d-none');
                    }
                },
                error: function(xhr, status, error) {
                    console.error("Error submitting answer:", xhr.responseText);
                    Swal.fire({
                        icon: 'error',
                        title: 'Error!',
                        text: 'Gagal mengirim jawaban. Silakan coba lagi.',
                        confirmButtonText: 'OK'
                    });
                    $('input[name="user_answer"]').prop('disabled', false);
                }
            });
        });

        $('#nextQuestionBtn').click(function() {
            loadNextQuestion();
        });

        $('#finishTestBtn').click(function() {
            $.ajax({
                url: "{{ route('posttest.get_question') }}", 
                method: 'GET',
                success: function(response) {
                    if (response.question === null && response.total_questions > 0) {
                         Swal.fire({
                            icon: 'info',
                            title: 'Posttest Selesai!',
                            text: 'Anda telah menyelesaikan semua soal. Tekan "Lihat Hasil" untuk melihat nilai Anda.',
                            confirmButtonText: 'Lihat Hasil'
                        }).then((result) => {
                            if (result.isConfirmed) {
                                window.location.href = "{{ route('postest.index') }}"; 
                            }
                        });
                    } else {
                        Swal.fire({
                            icon: 'info',
                            title: 'Tes Belum Selesai',
                            text: 'Anda belum menjawab semua soal atau ada kesalahan. Harap selesaikan semua soal.',
                            confirmButtonText: 'OK'
                        }).then(() => {
                            loadNextQuestion();
                        });
                    }
                },
                error: function() {
                    alert('Gagal mengecek status posttest. Kembali ke dashboard.');
                    window.location.href = "{{ route('postest.index') }}";
                }
            });
        });

        loadNextQuestion();
    });
</script>
<style>
    /* Custom Styles */
    .card {
        border: none;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
    }

    .card-header {
        border-bottom: none;
    }

    .card-title {
        font-weight: 600;
        white-space: nowrap;
    }

    .progress {
        background-color: rgba(255, 255, 255, 0.3);
    }

    .progress-bar {
        border-radius: 5px;
        transition: width 0.3s ease;
    }

    #questionContainer {
        min-height: 300px;
        display: flex;
        flex-direction: column;
        justify-content: center;
        text-align: left;
    }

    #questionContainer .h5 {
        font-size: 1.5rem;
        line-height: 1.6;
        color: #333;
        margin-bottom: 1.5rem;
    }

    .list-group {
        max-width: 100%;
    }

    .list-group-item {
        background-color: #f8f9fa;
        border: 1px solid #dee2e6;
        transition: all 0.2s ease;
        cursor: pointer;
        font-size: 1.2rem;
        margin-bottom: 0.75rem;
        border-radius: 8px !important;
        padding: 1rem 1.25rem;
    }

    .list-group-item:hover {
        background-color: #e9ecef;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
    }

    .answer-option {
        border-width: 2px !important;
    }

    .answer-option.border-success {
        border-color: #28a745 !important;
        background-color: rgba(40, 167, 69, 0.1);
    }

    .answer-option.border-danger {
        border-color: #dc3545 !important;
        background-color: rgba(220, 53, 69, 0.1);
    }

    .answer-option.highlight-correct {
        border-color: #28a745 !important;
        background-color: rgba(40, 167, 69, 0.1) !important;
        animation: pulse 1.5s infinite;
    }

    .answer-option input[type="radio"] {
        transform: scale(1.4);
        margin-right: 15px;
    }

    .btn-lg {
        padding: 0.8rem 2rem;
        font-size: 1.2rem;
        min-width: 220px;
    }

    .img-fluid {
        max-width: 100%;
        height: auto;
        border-radius: 8px;
        margin: 1.5rem 0;
    }

    @keyframes pulse {
        0% { box-shadow: 0 0 0 0 rgba(40, 167, 69, 0.4); }
        70% { box-shadow: 0 0 0 10px rgba(40, 167, 69, 0); }
        100% { box-shadow: 0 0 0 0 rgba(40, 167, 69, 0); }
    }

    /* Responsive adjustments */
    @media (max-width: 768px) {
        .card-header {
            padding: 1rem;
        }

        #questionContainer .h5 {
            font-size: 1.3rem;
        }

        .list-group-item {
            font-size: 1.1rem;
            padding: 0.8rem 1rem;
        }

        .btn-lg {
            min-width: auto;
            width: 100%;
            margin-bottom: 0.5rem;
        }

        #nextQuestionBtn, #finishTestBtn {
            font-size: 1rem;
            padding: 0.6rem 1rem;
        }
    }

    @media (max-width: 576px) {
        .page-content {
            padding: 1rem !important;
        }

        .card-body {
            padding: 1rem !important;
        }
    }
</style>
@stop