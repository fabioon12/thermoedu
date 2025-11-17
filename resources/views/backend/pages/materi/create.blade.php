@extends('backend.layouts.app')
@section('title', 'Tambah Materi')

@section('content')
<div id="main">
    <header class="mb-3">
        <a href="#" class="burger-btn d-block d-xl-none">
            <i class="bi bi-justify fs-3"></i>
        </a>
    </header>
    <div class="page-heading">
        <h3>Tambah Materi</h3>
    </div>
    <div class="page-content">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">Tambah Materi</div>
                    <div class="card-body">
                        <form method="POST" action="{{ route('materi.store') }}" enctype="multipart/form-data">
                            @csrf
                            <input type="hidden" name="fk_Elearning_id" value="{{ $eLearning->id }}">

                            <div class="form-group">
                                <label for="urutan">Urutan ke</label>
                                <input type="number" class="form-control @error('urutan') is-invalid @enderror" id="urutan" name="urutan" rows="3" required>
                                @error('urutan')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="gambar_materi">Gambar</label>
                                <input type="file" class="form-control @error('gambar_materi') is-invalid @enderror" id="gambar_materi" name="gambar_materi" required>
                                @error('gambar_materi')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="mb-3">
                                <label for="media" class="form-label">Pilih File PDF</label>
                                <input type="file" class="form-control" id="media" name="media" accept="application/pdf" required>
                                @error('media')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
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
