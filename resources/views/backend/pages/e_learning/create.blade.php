<!-- resources/views/e_learning/create.blade.php -->

@extends('backend.layouts.app')
@section('title', 'Tambah E-Learning')
@section('content')
    <div id="main">
        <header class="mb-3">
            <a href="#" class="burger-btn d-block d-xl-none">
                <i class="bi bi-justify fs-3"></i>
            </a>
        </header>

        <div class="page-heading">
            <h3>Tambah E-Learning</h3>
        </div>

        <div class="page-content">
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header">Tambah E-Learning</div>

                        <div class="card-body">
                            <form method="POST" action="{{ route('e_learning.store') }}" enctype="multipart/form-data">
                                @csrf

                                <div class="form-group">
                                    <label for="mata_pelajaran">Materi Pembelajaran</label>
                                    <input type="text" class="form-control" id="mata_pelajaran" name="mata_pelajaran" required>

                                </div>
                                <div class="form-group">
                                    <label for="gambar">Gambar Cover</label>
                                    <input type="file" class="form-control" id="gambar_cover" name="gambar_cover" required>
                                  </div>
                                <button type="submit" class="btn btn-primary">Simpan</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
