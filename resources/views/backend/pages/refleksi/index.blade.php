@extends('backend.layouts.app')
@section('title', 'SSI Refeleksi')
@section('content')
<div id="main">
    <header class="mb-3">
        <a href="#" class="burger-btn d-block d-xl-none">
            <i class="bi bi-justify fs-3"></i>
        </a>
    </header>

    <div class="page-heading d-flex justify-content-between align-items-center">
        <h3>Daftar Refleksi</h3>
        <a href="{{ route('refleksi.edit') }}" class="btn btn-primary mb-3"><i class="bi bi-plus-square-fill me-2"></i> Tambah Refleksi</a>
    </div>

    <div class="page-content">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">Daftar Refeleksi</div>

                    <div class="card-body">
                        

                        <table class="table">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th scope="col">File</th>
                                    <th scope="col">Link</th>
                                    <th scope="col">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($refleksi as $index => $row)
                                    <tr>
                                        <td>{{ $index+1 }}</td>
                                        <td>
                                            <a href="{{ asset('storage/refleksi_files/' . $row->file) }}" target="_blank" ><i class="fs-6 bi bi-file-earmark-pdf-fill"></i> Lihat file Refleksi   </a>
                                        </td>
                                        <td>
                                            <a href="{{ $row->link}}" target="_blank" ><i class="fs-6 bi bi-newspaper"></i> Berita</a>
                                        </td>
                                        <td class="d-flex gap-2">
                                                <!-- Button Edit dengan ikon pensil -->
                                                <a href="{{ route('refleksi.edit', $row->id) }}" class="btn btn-primary btn-active-primary btn-sm">
                                                    <i class="bi bi-pencil"></i> Edit
                                                </a>

                                                <button class="btn btn-danger btn-delete btn-sm" data-id="{{ $row->id }}">
                                                    <i class="bi-trash dropdown-item-icon"></i> Hapus
                                                </button>
                                        </td>

                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5">Tidak ada Refleksi</td>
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
<form id="frmDelete" method="POST">
    @csrf
    @method('DELETE')
    <input type="hidden" name="id"/>
</form>
@endsection

@section('script')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    $(function(){
        $(document).on("click", ".btn-delete", function(){
            let id = $(this).data("id");

            Swal.fire({
                title: 'Apakah Anda yakin?',
                text: "Anda yakin ingin menghapus data ini? Tindakan ini tidak dapat dibatalkan. Apakah Anda tetap ingin melanjutkan?",
                icon: 'info',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Ya, hapus!',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    $("#frmDelete").attr("action", "{{ route('refleksi.single_destroy', '_id_') }}".replace("_id_", id));
                    $("#frmDelete").find('input[name="id"]').val(id);
                    $("#frmDelete").submit();
                }
            })
        });
    });
</script>
@endsection
