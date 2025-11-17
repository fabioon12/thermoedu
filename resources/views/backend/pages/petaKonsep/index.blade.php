<!-- resources/views/Peta Konsep/index.blade.php -->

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
            <h3>Peta Konsep </h3>
        </div>

        <div class="page-content">
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header">Daftar Peta Konsep</div>

                        <div class="card-body">
                            <a href="{{ route('petaKonsep.create') }}" class="btn btn-primary mb-3">Tambah Peta Konsep</a>

                            <table class="table">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th scope="col">Gambar</th>
                                        <th scope="col">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($petaKonseps as $petaKonsep)
                                        <tr>
                                            <td>{{ $loop->iteration }}</td>
                                            <td>
                                                <img src="{{asset($petaKonsep->media) }}" alt="Gambar Peta Konsep" width="100" height="100">
                                            </td>
                                            <td>
                                                {{-- <a href"{{ route('Peta Konsep.show', $petaKonsep) }}"
                                                    class="btn btn-info btn-sm">Detail</a> --}}
                                                <a href="{{ route('petaKonsep.edit', $petaKonsep) }}"
                                                    class="btn btn-primary btn-sm">Edit</a>
                                                <form action="{{ route('petaKonsep.destroy', $petaKonsep) }}" method="POST"
                                                    class="d-inline">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-danger btn-sm"
                                                        onclick="return confirm('Apakah Anda yakin ingin menghapus Peta Konsep ini ini?')">Hapus</button>
                                                </form>
                                            </td>

                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="5">Tidak ada Peta Konsep</td>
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
