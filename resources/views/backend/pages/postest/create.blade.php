@extends('backend.layouts.app')
@section('title', 'Buat Soal')
@section('content')
    <div id="main">
        <header class="mb-3">
            <a href="#" class="burger-btn d-block d-xl-none">
                <i class="bi bi-justify fs-3"></i>
            </a>
        </header>

        <div class="page-heading">
            <h3>Postest</h3>
        </div>
        <div class="page-content">

            <div class="row">
                <div id="questionForms">
                    {{-- Form Awal --}}
                    <form action="{{ route('postest.store') }}" method="POST" class="questionForm" enctype="multipart/form-data">
                        @csrf
                        <div class="col-xs-12 col-sm-12 col-md-12">
                            <div class="form-group">
                                <label for="pertanyaan">Pertanyaan:</label>
                                {{-- Tambahkan value="{{ old('pertanyaan') }}" dan @error directive --}}
                                <textarea class="form-control" id="pertanyaan" name="pertanyaan" rows="3">{{ old('pertanyaan') }}</textarea>
                                @error('pertanyaan')
                                    <div class="text-danger mt-1">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-xs-12 col-sm-12 col-md-12">
                            <div class="form-group">
                                <label for="gambar">Tambahkan Gambar</label>
                                <input type="file" class="form-control" id="gambar" name="gambar" accept="image/*">
                                @error('gambar')
                                    <div class="text-danger mt-1">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-xs-12 col-sm-12 col-md-12">
                            <div class="form-group">
                                <label for="jawaban_A">Jawaban A:</label>
                                <input type="text" class="form-control" id="jawaban_A" name="jawaban_A" value="{{ old('jawaban_A') }}">
                                @error('jawaban_A')
                                    <div class="text-danger mt-1">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-xs-12 col-sm-12 col-md-12">
                            <div class="form-group">
                                <label for="jawaban_B">Jawaban B:</label>
                                <input type="text" class="form-control" id="jawaban_B" name="jawaban_B" value="{{ old('jawaban_B') }}">
                                @error('jawaban_B')
                                    <div class="text-danger mt-1">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-xs-12 col-sm-12 col-md-12">
                            <div class="form-group">
                                <label for="jawaban_C">Jawaban C:</label>
                                <input type="text" class="form-control" id="jawaban_C" name="jawaban_C" value="{{ old('jawaban_C') }}">
                                @error('jawaban_C')
                                    <div class="text-danger mt-1">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-xs-12 col-sm-12 col-md-12">
                            <div class="form-group">
                                <label for="jawaban_D">Jawaban D:</label>
                                <input type="text" class="form-control" id="jawaban_D" name="jawaban_D" value="{{ old('jawaban_D') }}">
                                @error('jawaban_D')
                                    <div class="text-danger mt-1">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-xs-12 col-sm-12 col-md-12">
                            <div class="form-group">
                                <label for="jawaban_E">Jawaban E:</label>
                                <input type="text" class="form-control" id="jawaban_E" name="jawaban_E" value="{{ old('jawaban_E') }}">
                                @error('jawaban_E')
                                    <div class="text-danger mt-1">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-xs-12 col-sm-12 col-md-12">
                            <div class="form-group">
                                <label>Jawaban Benar:</label>
                                <div>
                                    <label class="radio-inline">
                                        <input type="radio" name="jawaban_benar" value="A" {{ old('jawaban_benar') == 'A' ? 'checked' : '' }}> A
                                    </label>
                                    <label class="radio-inline">
                                        <input type="radio" name="jawaban_benar" value="B" {{ old('jawaban_benar') == 'B' ? 'checked' : '' }}> B
                                    </label>
                                    <label class="radio-inline">
                                        <input type="radio" name="jawaban_benar" value="C" {{ old('jawaban_benar') == 'C' ? 'checked' : '' }}> C
                                    </label>
                                    <label class="radio-inline">
                                        <input type="radio" name="jawaban_benar" value="D" {{ old('jawaban_benar') == 'D' ? 'checked' : '' }}> D
                                    </label>
                                    <label class="radio-inline">
                                        <input type="radio" name="jawaban_benar" value="E" {{ old('jawaban_benar') == 'E' ? 'checked' : '' }}> E
                                    </label>
                                </div>
                                @error('jawaban_benar')
                                    <div class="text-danger mt-1">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </form>
                </div>

            </div>
            <div class="col-xs-12 col-sm-12 col-md-12 text-center">
                <button id="addQuestionBtn" class="btn btn-success">Tambah Soal Baru</button>
                <button id="submitAllFormsBtn" class="btn btn-primary">Submit Semua</button>
            </div>
        </div>
    </div>
@endsection
@section('script')
<script src="{{ asset('jquery/jquery-3.7.1.min.js') }}"></script>
<script>
    $(document).ready(function() {
        $('#addQuestionBtn').click(function() {
            var newQuestionForm = `
                <div class="mt-4 added-form-wrapper"> {{-- Tambahkan class untuk identifikasi --}}
                    <form class="questionForm" action="{{ route('postest.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <button type="button" class="btn btn-danger hapus-form">Hapus</button>

                        <div class="col-xs-12 col-sm-12 col-md-12">
                            <div class="form-group">
                                <label for="pertanyaan">Pertanyaan:</label>
                                <textarea class="form-control" id="pertanyaan" name="pertanyaan" rows="3"></textarea>
                                <div class="error-message text-danger mt-1" data-field="pertanyaan"></div> {{-- Placeholder untuk error --}}
                            </div>
                        </div>
                        <div class="col-xs-12 col-sm-12 col-md-12">
                            <div class="form-group">
                                <label for="gambar">Tambahkan Gambar</label>
                                <input type="file" class="form-control" id="gambar" name="gambar" accept="image/*">
                                <div class="error-message text-danger mt-1" data-field="gambar"></div>
                            </div>
                        </div>
                        <div class="col-xs-12 col-sm-12 col-md-12">
                            <div class="form-group">
                                <label for="jawaban_A">Jawaban A:</label>
                                <input type="text" class="form-control" id="jawaban_A" name="jawaban_A">
                                <div class="error-message text-danger mt-1" data-field="jawaban_A"></div>
                            </div>
                        </div>
                        <div class="col-xs-12 col-sm-12 col-md-12">
                            <div class="form-group">
                                <label for="jawaban_B">Jawaban B:</label>
                                <input type="text" class="form-control" id="jawaban_B" name="jawaban_B">
                                <div class="error-message text-danger mt-1" data-field="jawaban_B"></div>
                            </div>
                        </div>
                        <div class="col-xs-12 col-sm-12 col-md-12">
                            <div class="form-group">
                                <label for="jawaban_C">Jawaban C:</label>
                                <input type="text" class="form-control" id="jawaban_C" name="jawaban_C">
                                <div class="error-message text-danger mt-1" data-field="jawaban_C"></div>
                            </div>
                        </div>
                        <div class="col-xs-12 col-sm-12 col-md-12">
                            <div class="form-group">
                                <label for="jawaban_D">Jawaban D:</label>
                                <input type="text" class="form-control" id="jawaban_D" name="jawaban_D">
                                <div class="error-message text-danger mt-1" data-field="jawaban_D"></div>
                            </div>
                        </div>
                        <div class="col-xs-12 col-sm-12 col-md-12">
                            <div class="form-group">
                                <label for="jawaban_E">Jawaban E:</label>
                                <input type="text" class="form-control" id="jawaban_E" name="jawaban_E">
                                <div class="error-message text-danger mt-1" data-field="jawaban_E"></div>
                            </div>
                        </div>
                        <div class="col-xs-12 col-sm-12 col-md-12">
                            <div class="form-group">
                                <label>Jawaban Benar:</label>
                                <div>
                                    <label class="radio-inline">
                                        <input type="radio" name="jawaban_benar" value="A"> A
                                    </label>
                                    <label class="radio-inline">
                                        <input type="radio" name="jawaban_benar" value="B"> B
                                    </label>
                                    <label class="radio-inline">
                                        <input type="radio" name="jawaban_benar" value="C"> C
                                    </label>
                                    <label class="radio-inline">
                                        <input type="radio" name="jawaban_benar" value="D"> D
                                    </label>
                                    <label class="radio-inline">
                                        <input type="radio" name="jawaban_benar" value="E"> E
                                    </label>
                                </div>
                                <div class="error-message text-danger mt-1" data-field="jawaban_benar"></div>
                            </div>
                        </div>
                    </form>
                </div>
            `;
            $('#questionForms').append(newQuestionForm);
        });

        // Submit all forms handler
        $('#submitAllFormsBtn').click(function() {
            // Bersihkan pesan error sebelumnya
            $('.error-message').text('');
            $('.form-control').removeClass('is-invalid'); // Hapus kelas is-invalid dari input

            var forms = $('.questionForm');
            var formsToSubmit = forms.length;
            var formsSubmitted = 0;
            var successCount = 0;
            var errorOccurred = false;

            forms.each(function(index) {
                var currentForm = $(this);
                var formData = new FormData(this);

                $.ajax({
                    url: currentForm.attr('action'),
                    method: currentForm.attr('method'),
                    data: formData,
                    processData: false,
                    contentType: false,
                    success: function(response) {
                        console.log('Form ' + (index + 1) + ' success:', response);
                        successCount++;
                    },
                    error: function(xhr, status, error) {
                        console.error('Form ' + (index + 1) + ' error:', xhr.responseText);
                        errorOccurred = true;

                        // Tampilkan pesan error validasi
                        if (xhr.status === 422) { // Unprocessable Entity (Validasi gagal)
                            var errors = xhr.responseJSON.errors;
                            $.each(errors, function(key, value) {
                                // Cari input berdasarkan name
                                currentForm.find('[name="' + key + '"]').addClass('is-invalid');
                                // Tampilkan error di placeholder yang sudah disiapkan
                                currentForm.find('.error-message[data-field="' + key + '"]').text(value[0]);
                            });
                            // Gulir ke form yang memiliki error
                            $('html, body').animate({
                                scrollTop: currentForm.offset().top - 100 // -100 untuk sedikit offset dari atas
                            }, 500);
                        } else {
                            // Tampilkan error umum jika bukan validasi
                            alert('Terjadi kesalahan saat menyimpan data soal. Silakan coba lagi.');
                        }
                    },
                    complete: function() {
                        formsSubmitted++;
                        if (formsSubmitted === formsToSubmit) {
                            if (!errorOccurred) {
                                // Jika semua form berhasil disubmit tanpa error
                                alert('Semua pertanyaan postest berhasil ditambahkan!');
                                window.location.href = "{{ route('postest.index') }}";
                            } else {
                                // Jika ada setidaknya satu form yang gagal validasi
                                // Pesan error sudah ditampilkan di bawah field masing-masing
                            }
                        }
                    }
                });
            });
        });

        // Fungsi hapus form
        $(document).on('click', '.hapus-form', function() {
            $(this).closest('div.mt-4').remove();
        });
    });
</script>
@stop