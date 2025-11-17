<!-- resources/views/backend/pages/e_learning/edit.blade.php -->

@extends('backend.layouts.app')

@section('title', 'Edit E-Learning')

@section('content')
<div id="main">
    <header class="mb-3">
        <a href="#" class="burger-btn d-block d-xl-none">
            <i class="bi bi-justify fs-3"></i>
        </a>
    </header>

    <div class="page-heading">
        <h3>Edit E-Learning</h3>
    </div>

    <div class="page-content">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">Edit E-Learning</div>

                    <div class="card-body" >
                        <form method="POST" action="{{ route('e_learning.update', $eLearning) }}" enctype="multipart/form-data">
                            @csrf
                            @method('PUT')



                            <div class="form-group">
                                <label for="mata_pelajaran">Mata Pelajaran</label>
                                <input type="text" class="form-control @error('mata_pelajaran') is-invalid @enderror" id="mata_pelajaran" name="mata_pelajaran" required>
                                @error('mata_pelajaran')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            {{-- <div class="form-group">
                                <label for="jenjang">Jenjang</label>
                                <select class="form-control @error('jenjang') is-invalid @enderror" id="jenjang" name="jenjang" required>
                                    <option value="SMP" @if ($eLearning->jenjang === 'SMP') selected @endif>SMP</option>
                                    <option value="SMA" @if ($eLearning->jenjang === 'SMA') selected @endif>SMA</option>
                                </select>
                                @error('jenjang')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div> --}}

                            <div class="form-group">
                                <label for="gambar">Gambar</label>
                                <input type="file" class="form-control @error('gambar_cover') is-invalid @enderror" id="gambar_cover" name="gambar_cover">
                                <img src="{{ asset('upload/gambar_cover/' . $eLearning->gambar_cover) }}" alt="Gambar" width="100">
                                @error('gambar_cover')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
