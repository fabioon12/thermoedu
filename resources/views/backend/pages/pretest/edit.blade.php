@extends('backend.layouts.app')
@section('title', 'Edit Soal')
@section('content')
    <div id="main">
        <header class="mb-3">
            <a href="#" class="burger-btn d-block d-xl-none">
                <i class="bi bi-justify fs-3"></i>
            </a>
        </header>

        <div class="page-heading">
            <h3>Edit Pretest</h3>
        </div>
        <div class="page-content">
            <div class="row">
                <div id="questionForms">
                    @foreach($pretests as $pretest)
                    <form action="{{ route('pretest.destroy', $pretest->id) }}" method="POST" class="deleteForm" enctype="multipart/form-data">

                        @csrf
                        @method('DELETE')
                        <button type="button" class="btn btn-danger hapus-form">Hapus</button>
                    </form>
                    <div class="single-form-wrapper">
                        <form action="{{ route('pretest.update', $pretest->id) }}" method="POST" class="questionForm">
                            @csrf
                            @method('PUT')

                            <div class="col-xs-12 col-sm-12 col-md-12">
                                <div class="form-group">
                                    <label for="pertanyaan">Pertanyaan:</label>
                                    <textarea class="form-control" id="pertanyaan" name="pertanyaan" rows="3" required>{{ $pretest->pertanyaan }}</textarea>
                                </div>
                            </div>
                            <div class="col-xs-12 col-sm-12 col-md-12">
                                <div class="form-group">
                                    <label for="gambar">Tambahkan Gambar</label>
                                    <input type="file" class="form-control" id="gambar" name="gambar" accept="image/*" onchange="previewImage(event)">
                                </div>

                                @if ($pretest->gambar)
                                    <div class="form-group">
                                        <label>Gambar Sebelumnya:</label>
                                        <br>
                                        <img id="preview" src="{{ asset($pretest->gambar) }}" alt="Gambar Sebelumnya" style="max-width: 200px; display: block;">
                                    </div>
                                @else
                                    <img id="preview" src="#" alt="Preview Gambar" style="max-width: 200px; display: none;">
                                @endif
                            </div>
                            <div class="col-xs-12 col-sm-12 col-md-12">
                                <div class="form-group">
                                    <label for="jawaban_A">Jawaban A:</label>
                                    <input type="text" class="form-control" id="jawaban_A" name="jawaban_A" value="{{ $pretest->jawaban_A }}" required>
                                </div>
                            </div>
                            <div class="col-xs-12 col-sm-12 col-md-12">
                                <div class="form-group">
                                    <label for="jawaban_B">Jawaban B:</label>
                                    <input type="text" class="form-control" id="jawaban_B" name="jawaban_B" value="{{ $pretest->jawaban_B }}" required>
                                </div>
                            </div>
                            <div class="col-xs-12 col-sm-12 col-md-12">
                                <div class="form-group">
                                    <label for="jawaban_C">Jawaban C:</label>
                                    <input type="text" class="form-control" id="jawaban_C" name="jawaban_C" value="{{ $pretest->jawaban_C }}" required>
                                </div>
                            </div>
                            <div class="col-xs-12 col-sm-12 col-md-12">
                                <div class="form-group">
                                    <label for="jawaban_D">Jawaban D:</label>
                                    <input type="text" class="form-control" id="jawaban_D" name="jawaban_D" value="{{ $pretest->jawaban_D }}" required>
                                </div>
                            </div>
                            <div class="col-xs-12 col-sm-12 col-md-12">
                                <div class="form-group">
                                    <label for="jawaban_E">Jawaban E:</label>
                                    <input type="text" class="form-control" id="jawaban_E" name="jawaban_E" value="{{ $pretest->jawaban_E }}" required>
                                </div>
                            </div>
                            <div class="col-xs-12 col-sm-12 col-md-12">
                                <div class="form-group">
                                    <label>Jawaban Benar:</label>
                                    <div>
                                        <label class="radio-inline">
                                            <input type="radio" name="jawaban_benar" value="A" {{ $pretest->jawaban_benar == 'A' ? 'checked' : '' }} required> A
                                        </label>
                                        <label class="radio-inline">
                                            <input type="radio" name="jawaban_benar" value="B" {{ $pretest->jawaban_benar == 'B' ? 'checked' : '' }} required> B
                                        </label>
                                        <label class="radio-inline">
                                            <input type="radio" name="jawaban_benar" value="C" {{ $pretest->jawaban_benar == 'C' ? 'checked' : '' }} required> C
                                        </label>
                                        <label class="radio-inline">
                                            <input type="radio" name="jawaban_benar" value="D" {{ $pretest->jawaban_benar == 'D' ? 'checked' : '' }} required> D
                                        </label>
                                        <label class="radio-inline">
                                            <input type="radio" name="jawaban_benar" value="E" {{ $pretest->jawaban_benar == 'E' ? 'checked' : '' }} required> E
                                        </label>
                                    </div>
                                </div>
                            </div>

                        </form>
                    </div>
                    @endforeach
                </div>
                <!-- Tombol Simpan Perubahan -->
                <button type="button" id="simpan-perubahan" class="btn btn-primary mt-4">Simpan Perubahan</button>
            </div>
        </div>
    </div>
@endsection

@section('script')
<script src="{{ asset('jquery/jquery-3.7.1.min.js') }}"></script>
<script>
    $(document).ready(function() {
        // Hapus soal
        $(document).on('click', '.hapus-form', function() {
            if (confirm('Apakah Anda yakin ingin menghapus soal ini?')) {
                var form = $(this).closest('form');
                var deleteUrl = form.attr('action').replace('update', 'destroy'); // Pastikan URL mengarah ke route destroy

                $.ajax({
                    url: deleteUrl,
                    method: 'POST',
                    data: {
                        _method: 'DELETE',
                        _token: $('meta[name="csrf-token"]').attr('content')
                    },
                    success: function(response) {
                        form.closest('.single-form-wrapper').remove();
                        alert('Soal berhasil dihapus.');
                    },
                    error: function(xhr) {
                        console.error(xhr.responseText);
                        alert('Terjadi kesalahan saat menghapus soal.');
                    }
                });
            }
        });

        // Simpan perubahan dengan FormData agar bisa upload gambar
        $('#simpan-perubahan').click(function() {
            $('.questionForm').each(function() {
                var form = $(this);
                var formData = new FormData(form[0]); // Gunakan FormData untuk menangani teks & file
                var updateUrl = form.attr('action');

                $.ajax({
                    url: updateUrl,
                    method: 'POST',
                    data: formData,
                    processData: false, // Harus false agar tidak diproses secara otomatis oleh jQuery
                    contentType: false, // Harus false agar bisa upload file
                    success: function(response) {
                        console.log('Perubahan berhasil disimpan.');
                        window.location.href = "{{ route('materi.index',['id'=>$materiId]) }}";
                    },
                    error: function(xhr) {
                        console.error(xhr.responseText);
                        alert('Terjadi kesalahan saat menyimpan perubahan.');
                    }
                });
            });
            alert('Semua perubahan berhasil disimpan.');
        });
    });
    function previewImage(event) {
        var preview = document.getElementById('preview');
        var file = event.target.files[0];
        if (file) {
            var reader = new FileReader();
            reader.onload = function(e) {
                preview.src = e.target.result;
                preview.style.display = 'block';
            };
            reader.readAsDataURL(file);
        } else {
            preview.style.display = 'none';
        }
    }
</script>
<script>
    function previewImage(event) {
        var preview = document.getElementById('preview');
        var file = event.target.files[0];
        if (file) {
            var reader = new FileReader();
            reader.onload = function(e) {
                preview.src = e.target.result;
                preview.style.display = 'block';
            };
            reader.readAsDataURL(file);
        } else {
            preview.style.display = 'none';
        }
    }
</script>
@endsection
