@extends('backend.layouts.app')
@section('title', 'Edit Mata Pelajaran')
@section('content')
    <div id="main">
        <header class="mb-3">
            <i class="bi bi-justify fs-3"></i>
        </header>

        <div class="page-heading">
            <h3>Edit Materi</h3>
        </div>

        <div class="page-content">
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header">Edit Materi</div>

                        <div class="card-body">
                            <form method="POST" action="{{ route('materi.update', $materi->id) }}" enctype="multipart/form-data">
                                @csrf
                                @method('PUT')

                                <input type="hidden" name="fk_Elearning_id" value="{{ $materi->fk_Elearning_id }}">

                                <div class="form-group">
                                    <label for="urutan">Urutan ke</label>
                                    <input type="number" class="form-control @error('urutan') is-invalid @enderror"
                                           id="urutan" name="urutan" value="{{ old('urutan', $materi->urutan) }}" required>
                                    @error('urutan')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="form-group">
                                    <label for="gambar_materi">Gambar</label>
                                    <input type="file" class="form-control @error('gambar_materi') is-invalid @enderror"
                                           id="gambar_materi" name="gambar_materi">
                                    @error('gambar_materi')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    @if ($materi->gambar_materi)
                                        <div class="mt-2">
                                            <img src="{{ asset('storage/' . $materi->gambar_materi) }}" width="100" height="100">
                                        </div>
                                    @endif
                                </div>

                                <div class="mb-3">
                                    <label for="media" class="form-label">Pilih File PDF</label>
                                    <input type="file" class="form-control @error('media') is-invalid @enderror"
                                           id="media" name="media" accept="application/pdf">
                                    @error('media')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                @if ($materi->media)
                                    <div class="mt-3">
                                        <label>File PDF Saat Ini:</label>
                                        <embed src="{{ asset('storage/' . $materi->media) }}" type="application/pdf" width="100%" height="500px">
                                    </div>
                                @endif

                                <button type="submit" class="btn btn-primary mt-3">Simpan Perubahan</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
