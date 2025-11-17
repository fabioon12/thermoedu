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
        <h3>Tambah Peta Konsep</h3>
    </div>
    <div class="page-content">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">Edit Peta Konsep</div>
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

                        <form method="POST" action="{{ route('petaKonsep.update', ['id' => $petaKonsep->id]) }}" enctype="multipart/form-data">
                            @csrf
                            @method('PATCH')

                            <div class="mb-3">
                                <label for="media" class="form-label">Pilih Gambar</label>
                                <input type="file" class="form-control" id="media" name="media" accept="image/*">

                                {{-- Preview gambar saat ini --}}
                                @if($petaKonsep->media)
                                    <div class="mt-3">
                                        <img src="{{ asset($petaKonsep->media) }}" alt="Preview Gambar" class="img-fluid rounded" style="max-height: 400px;">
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
