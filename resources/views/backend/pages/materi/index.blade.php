<!-- resources/views/materi/index.blade.php -->

@extends('backend.layouts.app')
@section('title', 'Mata pelajaran')
@section('content')
    <div id="main">
        <header class="mb-3">
            <a href="#" class="burger-btn d-block d-xl-none">
                <i class="bi bi-justify fs-3"></i>
            </a>
        </header>

        <div class="page-heading">
            <h3>Mata Pelajaran</h3>
        </div>

        <div class="page-content">
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header">Daftar Mata Pelajaran</div>

                        <div class="card-body">
                            <a href="{{ route('materi.create',  $Elearning->id) }}" class="btn btn-primary mb-3">Tambah Materi</a>
                            @if ($materis->isEmpty())
                                <p>Tidak ada data mata pelajaran.</p>
                            @else
                                <div class="table-responsive">
                                    <table class="table table-striped">
                                        <thead>
                                            <tr>
                                                <th scope="col">Urutan</th>
                                                <th scope="col">PDF</th>
                                                <th scope="col">Gambar</th>
                                                <th scope="col">Soal</th>
                                                <th scope="col">Aksi</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($materis as $materi)
                                                <tr>
                                                    <td>{{ $materi->urutan }}</td>
                                                    <td>
                                                        <button type="button" class="btn btn-info btn-sm" data-bs-toggle="modal" data-bs-target="#pdfModal{{ $materi->id }}">
                                                            Click Here
                                                        </button>
                                                        <div class="modal fade" id="pdfModal{{ $materi->id }}" tabindex="-1" aria-labelledby="pdfModalLabel{{ $materi->id }}" aria-hidden="true">
                                                            <div class="modal-dialog modal-lg">
                                                                <div class="modal-content">
                                                                    <div class="modal-header">
                                                                        <h5 class="modal-title" id="pdfModalLabel{{ $materi->id }}">Preview PDF</h5>
                                                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                                    </div>
                                                                    <div class="modal-body">
                                                                        <iframe src="{{ asset('storage/' . $materi->media) }}" width="100%" height="500px"></iframe>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <img src="{{ asset('storage/' . $materi->gambar_materi) }}" alt="Gambar {{ $materi->judul }}" width="100" height="100">
                                                    </td>
                                                    <td>
                                                        @php
                                                            $pretest = $materi->pretests->where('fk_Elearning_id', $Elearning->id)->where('fk_materis_id',$materi->id)->first();
                                                        @endphp

                                                        @if ($pretest)
                                                            <a href="{{ route('pretest.edit', ['elearningId' => $Elearning->id,'materiId'=>$materi->id]) }}" class="btn btn-warning btn-sm">Edit Soal</a>
                                                        @else
                                                            <a href="{{ route('pretest.create',  ['elearningId' => $Elearning->id,'materiId'=>$materi->id]) }}" class="btn btn-success btn-sm">Buat Soal</a>
                                                        @endif
                                                    </td>


                                                    <td>
                                                        <a href="{{ route('materi.edit', $materi->id) }}" class="btn btn-primary btn-sm">Edit</a>
                                                        <form action="{{ route('materi.destroy', $materi) }}" method="POST" class="d-inline">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Apakah Anda yakin ingin menghapus materi ini?')">Hapus</button>
                                                        </form>
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
