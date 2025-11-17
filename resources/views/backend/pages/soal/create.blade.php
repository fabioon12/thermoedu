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
            <h3>Pretest</h3>
        </div>
        <div class="page-content">
            <div class="row">
                <div class="col-lg-12 margin-tb">
                    <div class="pull-right mb-2">
                        <a class="btn btn-primary" href="{{ route('soal.index') }}"> Back</a>
                    </div>
                </div>
            </div>

            {{-- @if ($errors->any())
                <div class="alert alert-danger">
                    <strong>Whoops!</strong> There were some problems with your input.<br><br>
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif --}}
            <div class="row">
                <div id="questionForms">
            <form action="{{ route('soal.store') }}" method="POST" class="questionForm">
                @csrf



                        <div class="col-xs-12 col-sm-12 col-md-12">
                            <div class="form-group">
                                <label for="pertanyaan">Pertanyaan:</label>
                                <textarea class="form-control" id="pertanyaan" name="pertanyaan" rows="3" required></textarea>
                            </div>
                        </div>
                        <div class="col-xs-12 col-sm-12 col-md-12">
                            <div class="form-group">
                                <label for="jawaban_A">Jawaban A:</label>
                                <input type="text" class="form-control" id="jawaban_A" name="jawaban_A" required>
                            </div>
                        </div>
                        <div class="col-xs-12 col-sm-12 col-md-12">
                            <div class="form-group">
                                <label for="jawaban_B">Jawaban B:</label>
                                <input type="text" class="form-control" id="jawaban_B" name="jawaban_B" required>
                            </div>
                        </div>
                        <div class="col-xs-12 col-sm-12 col-md-12">
                            <div class="form-group">
                                <label for="jawaban_C">Jawaban C:</label>
                                <input type="text" class="form-control" id="jawaban_C" name="jawaban_C" required>
                            </div>
                        </div>
                        <div class="col-xs-12 col-sm-12 col-md-12">
                            <div class="form-group">
                                <label for="jawaban_D">Jawaban D:</label>
                                <input type="text" class="form-control" id="jawaban_D" name="jawaban_D" required>
                            </div>
                        </div>
                        <div class="col-xs-12 col-sm-12 col-md-12">
                            <div class="form-group">
                                <label>Jawaban Benar:</label>
                                <div>
                                    <label class="radio-inline">
                                        <input type="radio" name="jawaban_benar" value="A" required> A
                                    </label>
                                    <label class="radio-inline">
                                        <input type="radio" name="jawaban_benar" value="B" required> B
                                    </label>
                                    <label class="radio-inline">
                                        <input type="radio" name="jawaban_benar" value="C" required> C
                                    </label>
                                    <label class="radio-inline">
                                        <input type="radio" name="jawaban_benar" value="D" required> D
                                    </label>
                                </div>
                            </div>
                        </div>
                    </div>


                </div>

            </form>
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
        // Function to add new question form

        $(document).ready(function() {
            $('#addQuestionBtn').click(function() {
                var newQuestionForm = `
                    <div class="mt-4">

                            <form class="questionForm" action="{{ route('soal.store') }}" method="POST" enctype="multipart/form-data">
                                @csrf
                    <div class="col-xs-12 col-sm-12 col-md-12">
                        <div class="form-group">
                            <label for="pertanyaan">Pertanyaan:</label>
                            <textarea class="form-control" id="pertanyaan" name="pertanyaan" rows="3" required></textarea>
                        </div>
                    </div>
                    <div class="col-xs-12 col-sm-12 col-md-12">
                        <div class="form-group">
                            <label for="jawaban_A">Jawaban A:</label>
                            <input type="text" class="form-control" id="jawaban_A" name="jawaban_A" required>
                        </div>
                    </div>
                    <div class="col-xs-12 col-sm-12 col-md-12">
                        <div class="form-group">
                            <label for="jawaban_B">Jawaban B:</label>
                            <input type="text" class="form-control" id="jawaban_B" name="jawaban_B" required>
                        </div>
                    </div>
                    <div class="col-xs-12 col-sm-12 col-md-12">
                        <div class="form-group">
                            <label for="jawaban_C">Jawaban C:</label>
                            <input type="text" class="form-control" id="jawaban_C" name="jawaban_C" required>
                        </div>
                    </div>
                    <div class="col-xs-12 col-sm-12 col-md-12">
                        <div class="form-group">
                            <label for="jawaban_D">Jawaban D:</label>
                            <input type="text" class="form-control" id="jawaban_D" name="jawaban_D" required>
                        </div>
                    </div>
                    <div class="col-xs-12 col-sm-12 col-md-12">
                        <div class="form-group">
                            <label>Jawaban Benar:</label>
                            <div>
                                <label class="radio-inline">
                                    <input type="radio" name="jawaban_benar" value="A" required> A
                                </label>
                                <label class="radio-inline">
                                    <input type="radio" name="jawaban_benar" value="B" required> B
                                </label>
                                <label class="radio-inline">
                                    <input type="radio" name="jawaban_benar" value="C" required> C
                                </label>
                                <label class="radio-inline">
                                    <input type="radio" name="jawaban_benar" value="D" required> D
                                </label>
                            </div>
                        </div>
                            </form>
                        </div>
                    </div>
                `;
                $('#questionForms').append(newQuestionForm);
            });

            // Submit all forms handler
            $('#submitAllFormsBtn').click(function() {
                $('.questionForm').each(function() {
                    var formData = $(this).serialize();
                    $.ajax({
                        url: $(this).attr('action'),
                        method: $(this).attr('method'),
                        data: formData,
                        success: function(response) {
                            console.log(response);
                            // Redirect to guru.index after successful submission
                            window.location.href = "{{ route('guru.index') }}";
                        },
                        error: function(xhr, status, error) {
                            console.error(xhr.responseText);
                        }
                    });
                });
            });
        });
    </script>
@stop
