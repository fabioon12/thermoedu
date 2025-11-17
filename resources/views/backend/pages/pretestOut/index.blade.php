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
                        <a class="btn btn-success" href="{{ route('pretestOut.create') }}">Tambahkan Soal</a>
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
                    <th>Gambar</th>
                    <th>Jawaban_A</th>
                    <th>Jawaban_B</th>
                    <th>Jawaban_C</th>
                    <th>Jawaban_D</th>
                    <th>Jawaban_E</th>
                    <th>Benar</th>
                    <th width="280px">Action</th>
                </tr>
                @foreach ($pretests as $pretest)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $pretest->pertanyaan}}</td>
                        <td>
                            @if ($pretest->gambar)
                                <img src="{{ asset($pretest->gambar) }}" alt="Gambar Soal" width="100">
                            @else
                                <span class="text-muted">Tidak ada gambar</span>
                            @endif
                        </td>
                        <td>{{ $pretest->jawaban_A }}</td>
                        <td>{{ $pretest->jawaban_B }}</td>
                        <td>{{ $pretest->jawaban_C }}</td>
                        <td>{{ $pretest->jawaban_D }}</td>
                        <td>{{ $pretest->jawaban_E }}</td>
                        <td>{{ $pretest->jawaban_benar}}</td>
                        <td>
                            <form action="{{ route('pretestOut.destroy', $pretest->id) }}" method="POST">

                                <a class="btn btn-primary" href="{{ route('pretestOut.edit', $pretest->id) }}">Edit</a>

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
