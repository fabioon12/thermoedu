<!-- resources/views/backend/pages/e_learning/show.blade.php -->

@extends('backend.layouts.app')

@section('title', 'Detail E-Learning')

@section('content')
<div id="main">
    <header class="mb-3">
        <a href="#" class="burger-btn d-block d-xl-none">
            <i class="bi bi-justify fs-3"></i>
        </a>
    </header>

    <div class="page-heading">
        <h3>Detail E-Learning</h3>
    </div>

    <div class="page-content">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">Detail E-Learning</div>

                    <div class="card-body">


                        <div class="form-group">
                            <label for="mata_pelajaran">Mata Pelajaran</label>
                            <p>{{ $eLearning->nama }}</p>
                        </div>

                        {{-- <div class="form-group">
                            <label for="jenjang">Jenjang</label>
                            <p>{{ $eLearning->jenjang }}</p>
                        </div> --}}
                        <div class="form-group">
                            <label for="gambar">Gambar Peta Konsep</label>
                            {{-- <input type="file" class="form-control" id="gambar_cover" name="gambar_cover"> --}}
                            <img src="{{ asset('upload/gambar_cover/' . $eLearning->gambar_cover) }}" alt="Gambar" width="100" id="thumbnail" style="cursor: pointer">
                        </div>
                        <a href="{{ route('e_learning.edit', $eLearning) }}" class="btn btn-primary">Edit</a>
                        <form action="{{ route('e_learning.destroy', $eLearning) }}" method="POST" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger" onclick="return confirm('Apakah Anda yakin ingin menghapus E-Learning ini?')">Hapus</button>
                        </form>
                    </div>
                    <div id="imageModal" style="display:none; position:fixed; z-index:1000; left:0; top:0; width:100%; height:100%; background-color:rgba(0,0,0,0.8);">
                        <span style="position:absolute; top:20px; right:35px; color:#fff; font-size:40px; font-weight:bold; cursor:pointer;" onclick="closeModal()">&times;</span>
                        <img id="modalImage" style="margin:auto; display:block; max-width:90%; max-height:90%; margin-top:5%;">
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('script')
<script>
    document.getElementById('thumbnail').addEventListener('click', function () {
        var modal = document.getElementById('imageModal');
        var modalImg = document.getElementById('modalImage');
        modal.style.display = "block";
        modalImg.src = this.src;
    });

    function closeModal() {
        document.getElementById('imageModal').style.display = "none";
    }
</script>

@endsection
