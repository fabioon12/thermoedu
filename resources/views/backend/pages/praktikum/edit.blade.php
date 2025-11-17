@extends('backend.layouts.app')
@section('title')
    {{ isset($praktikum) ? 'Ubah Praktikum: ' . $praktikum->nama_praktikum : 'Tambah Praktikum' }}
@endsection
@section('content')
    <div id="main">
        <header class="mb-3">
            <a href="#" class="burger-btn d-block d-xl-none">
                <i class="bi bi-justify fs-3"></i>
            </a>
        </header>

        <div class="page-heading">
            <h3>{{ isset($praktikum) ? 'Ubah Praktikum: ' . $praktikum->nama_praktikum : 'Tambah Praktikum' }}</h3>
        </div>

        <div class="page-content">
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header">{{ isset($praktikum) ? 'Ubah Praktikum: ' . $praktikum->nama_praktikum : 'Tambah Praktikum' }}</div>

                        <div class="card-body">
                            <form method="POST" action="{{ route('praktikum.store') }}" enctype="multipart/form-data">
                                @csrf

                                @if (isset($praktikum))
                                    <input type="hidden" name="id" value="{{ $praktikum->id }}" autocomplete="off">
                                @endif

                                <div class="form-group mb-3">
                                    <label for="nama_praktikum" class="mb-2 ">Nama Praktikum *</label>
                                    <input type="text" class="form-control @error('nama_praktikum') is-invalid @enderror" id="nama_praktikum" name="nama_praktikum" value="{{ old('nama_praktikum') ? old('nama_praktikum') : (isset($praktikum) ? $praktikum->nama_praktikum : '') }}">
                                    <div class="invalid-feedback">@error('nama_praktikum'){{ $message }}@enderror</div>
                                </div>
                                <div class="form-group mb-3">
                                    <label for="link" class="mb-2 ">Link Youtube *</label>
                                    <input type="text" class="form-control @error('link') is-invalid @enderror" id="link" name="link" value="{{ old('link') ? old('link') : (isset($praktikum) ? $praktikum->link : '') }}">
                                    <div class="invalid-feedback">@error('link'){{ $message }}@enderror</div>
                                </div>
                                <div class="form-group mb-3">
                                    <label for="file" class="mb-2">Petunjuk Praktikum</label>
                                    <input type="file" class="form-control @error('file') is-invalid @enderror" id="file" name="file">
                                    {{-- Display current file if it exists --}}
                                    @if (isset($praktikum) && $praktikum->file)
                                        <div class="mt-2">
                                            File saat ini: <a href="{{ asset('storage/praktikum_files/' . $praktikum->file) }}" target="_blank">{{ $praktikum->file }}</a>
                                            <small class="text-muted">(Biarkan kosong jika tidak ingin mengubah file)</small>
                                        </div>
                                    @else
                                        <small class="text-muted">Tidak ada file yang diunggah.</small>
                                    @endif
                                    <div class="invalid-feedback">@error('file'){{ $message }}@enderror</div>
                                    <small id="fileHelp" class="form-text text-muted">Unggah file PDF. Maksimal ukuran 5MB.</small>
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
