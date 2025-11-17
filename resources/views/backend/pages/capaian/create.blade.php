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
        <h3>Tambah Capaian</h3>
    </div>
    <div class="page-content">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">Tambah Capaian</div>
                    <div class="card-body">
                        @if(session('success'))
                            <div class="alert alert-success">
                                {{ session('success') }}
                            </div>
                        @endif

                        @if(session('error'))
                            <div class="alert alert-danger">
                                {{ session('error') }}
                            </div>
                        @endif
                        <form method="POST" action="{{ route('capaian.store') }}"  enctype="multipart/form-data">
                            @csrf
                            <input type="hidden" name="fk_Elearning_id" value="{{ $Elearning->id }}">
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
