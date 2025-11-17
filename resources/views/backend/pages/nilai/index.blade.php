@extends('backend.layouts.app')
@section('title', 'Daftar nilai')
@section('content')
    <div id="main">
        <header class="mb-3">
            <a href="#" class="burger-btn d-block d-xl-none">
                <i class="bi bi-justify fs-3"></i>
            </a>
        </header>

        <div class="page-heading">
            <h3>Daftar Nilai</h3>
        </div>

        <div class="page-content">
            <div class="row">
                <div class="col-md-12">
                    <div class="card">
                        <div class="card-header">Nilai</div>

                        <div class="card-body">
                            <a href="{{ route('export.nilai') }}" class="btn btn-success mb-3">Export ke Excel</a>

                            <table class="table">
                                <thead>
                                    <tr>
                                        <th scope="col">#</th>
                                        <th scope="col">Nama</th>
                                        <th scope="col">Mata Pelajaran</th>
                                        <th scope="col">Materi</th>
                                        <th scope="col">Tipe</th>
                                        <th scope="col">Nilai</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($nilais as $nilai)
                                        <tr>
                                            <th scope="row">{{ $nilai->id }}</th>
                                            <td>{{ optional($nilai->user)->username ?? '-' }}</td>
                                            <td>{{ optional($nilai->elearning)->mata_pelajaran ?? '-' }}</td>
                                            <td>{{ optional($nilai->materi)->urutan ?? '-' }}</td>
                                            <td>{{ $nilai->type}}</td>
                                            <td>{{ $nilai->nilai_exercise}}</td>
                                            {{-- <td>
                                                <a href="{{ route('nilai.show', $nilai->id) }}"
                                                    class="btn btn-info">Detail</a>
                                                <a href="{{ route('nilai.edit', $nilai->id) }}"
                                                    class="btn btn-primary">Edit</a>
                                                <form action="{{ route('nilai.destroy', $nilai->id) }}" method="POST"
                                                    style="display: inline;">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-danger"
                                                        onclick="return confirm('Are you sure?')">Delete</button>
                                                </form>
                                            </td> --}}
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
