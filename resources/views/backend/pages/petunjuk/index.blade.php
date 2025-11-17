@extends('backend.layouts.app')
@section('title', 'E-Learning')
@section('content')
    <div id="main">
        <header class="mb-3">
            <a href="#" class="burger-btn d-block d-xl-none">
                <i class="bi bi-justify fs-3"></i>
            </a>
        </header>

        <div class="page-heading">
            <h3>Petunjuk </h3>
        </div>

        <div class="page-content">
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header">Daftar Petunjuk</div>

                        <div class="card-body">
                            <a href="{{ route('petunjuk.create') }}" class="btn btn-primary mb-3">Tambah Petunjuk</a>

                            <table class="table">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th scope="col">File</th>
                                        <th scope="col">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($petunjuks as $petunjuk)
                                        <tr>
                                            <td>{{ $loop->iteration }}</td>
                                            <td>
                                                <a href="{{ asset($petunjuk->media) }}" target="_blank" >Lihat file  <i class="fs-6 bi bi-box-arrow-up-right"></i> </a>
                                            </td>
                                            <td>
                                                {{-- <a href="{{ route('petunjuk.show', $petunjuk) }}"
                                                    class="btn btn-info btn-sm">Detail</a> --}}
                                                <a href="{{ route('petunjuk.edit', $petunjuk) }}"
                                                    class="btn btn-primary btn-sm">Edit</a>
                                                <form action="{{ route('petunjuk.destroy', $petunjuk) }}" method="POST"
                                                    class="d-inline">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-danger btn-sm"
                                                        onclick="return confirm('Apakah Anda yakin ingin menghapus E-Learning ini?')">Hapus</button>
                                                </form>
                                            </td>

                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="5">Tidak ada petunjuk</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
