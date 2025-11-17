@extends('backend.layouts.app')
@section('title', 'Dashboard | Soal')
@section('content')
    <div id="main">
        <header class="mb-3">
            <a href="#" class="burger-btn d-block d-xl-none">
                <i class="bi bi-justify fs-3"></i>
            </a>
        </header>

        <div class="page-heading">
            <h3>Daftar Soal</h3>
        </div>
        <div class="page-content">
            <div class="row">
                <div class="col-lg-12 margin-tb">
                    <div class="pull-right mb-2">
                        <a class="btn btn-success" href="{{ route('postest.create') }}">Tambahkan Soal</a>
                    </div>
                </div>
            </div>

            @if ($message = Session::get('success'))
                <div class="alert alert-success">
                    <p>{{ $message }}</p>
                </div>
            @endif

            <table class="table table-bordered">
                <tr>
                    <th>#</th>
                    <th>Pertanyaan</th>
                    <th>Jawaban_A</th>
                    <th>Jawaban_B</th>
                    <th>Jawaban_C</th>
                    <th>Jawaban_D</th>
                    <th>Jawaban_E</th>
                    <th>Benar</th>
                    <th width="280px">Action</th>
                </tr>
                @foreach ($postests as $postest)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $postest->pertanyaan}}</td>
                        <td>
                            @if ($postest->gambar)
                                <img src="{{ asset($postest->gambar) }}" alt="Gambar Soal" width="100">
                            @else
                                <span class="text-muted">Tidak ada gambar</span>
                            @endif
                        </td>
                        <td>{{ $postest->jawaban_A }}</td>
                        <td>{{ $postest->jawaban_B }}</td>
                        <td>{{ $postest->jawaban_C }}</td>
                        <td>{{ $postest->jawaban_D }}</td>
                        <td>{{ $postest->jawaban_E }}</td>
                        <td>{{ $postest->jawaban_benar}}</td>
                        <td>
                            <form action="{{ route('postest.destroy', $postest->id) }}" method="POST">
                                <a class="btn btn-primary" href="{{ route('postest.edit', $postest->id) }}">Edit</a>
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger">Delete</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </table>

            {{-- {!! $soals->links() !!} --}}
        </div>
    </div>
@endsection
