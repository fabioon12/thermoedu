@extends('frontend.layouts.app')
@section('title', 'Select Materi')
@section('styles')
<style>
    .card img {
    width: 100%;
    height: 300px; /* Sesuaikan tinggi gambar */
    object-fit: cover;
    border-radius: 5px; /* Opsional untuk sudut membulat */
}
</style>

@endsection
@section('content')
    <!--- #COURSE-->
    <section class="section course" id="courses" aria-label="course"
        style="background-image: url('{{ asset('frontend/assets/images/course-bg.jpg') }}')" style="margin-top: 20%;">
        <div class="container">

            <p class="section-subtitle">PILIH MATERI</p>

            {{-- <h2 class="h2 section-title">Pilih Materi</h2> --}}

            <div class="row">
                @foreach ($materis as $materi)
                    <div class="col-6 col-md-3 mb-3">
                        <div class="card">
                            <a href="{{route('course.materi',['materiId'=>$materi->id])}}">
                                <img src="{{ asset('storage/' . $materi->gambar_materi) }}" class="img-fluid img-thumbnail" alt="Materi">
                            </a>

                        </div>
                    </div>
                @endforeach
            </div>


            <ul class="grid-list ">

            </ul>

            <a href={{route('course.frontend')}} class="btn btn-primary">
                <span class="span">View All Courses</span>
                <ion-icon name="arrow-forward-outline" aria-hidden="true"></ion-icon>
            </a>

        </div>
    </section>

@endsection
