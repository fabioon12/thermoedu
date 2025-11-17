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
        <h3>Tambah Petunjuk</h3>
    </div>
    <div class="page-content">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">Edit Petunjuk</div>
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

                        <form method="POST" action="{{ route('petunjuk.update', ['id' => $petunjuk->id]) }}" enctype="multipart/form-data">
                            @csrf
                            @method('PATCH')

                            <div class="mb-3">
                                <label for="media" class="form-label">Pilih Gambar</label>
                                <input type="file" class="form-control" id="media" name="media" accept="pdf/*">

                                {{-- Preview gambar saat ini --}}
                                @if($petunjuk->media)
                                    <div class="mt-3">
                                        <div style="width: 100%; max-width: 900px; margin: 0 auto; border: 1px solid #ccc;">
                                                <iframe
                                                    src="{{ asset($petunjuk->media) }}"
                                                    frameborder="0"
                                                    width="100%"
                                                    height="500px"
                                                    style="display: block; border: none; overflow: auto;"
                                                    allowfullscreen
                                                ></iframe>
                                            </div>
                                        <!-- tampilkan pdf -->
                                         <!-- <iframe src="{{ asset($petunjuk->media) }}" frameborder="0" width="100%" ></iframe> -->
                                        <!-- <img src="{{ asset($petunjuk->media) }}" alt="Preview Gambar" class="img-fluid rounded" style="max-height: 400px;"> -->
                                    </div>
                                @endif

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
