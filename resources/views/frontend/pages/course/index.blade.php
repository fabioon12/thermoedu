@extends('frontend.layouts.app')
@section('title', 'Course')
@section('content')
    <!--- #COURSE-->
    <section class="section course" id="courses" aria-label="course"
        style="background-image: url('{{ asset('frontend/assets/images/course-bg.jpg') }}')" style="margin-top: 20%;">
        <div class="container">
            
            <p class="section-subtitle">Pick a course to</p>

            <h2 class="h2 section-title">Get your study</h2>
   
            <ul class="grid-list">

                @foreach ( $Elearnings as $Elearning )
                <li>
                    <div class="course-card">

                        <figure class="card-banner">
                            <img src="{{ asset('upload/gambar_cover/' . $Elearning->gambar_cover) }}" width="370" height="270"
                                loading="lazy" alt="Competitive Strategy law for all students" class="img-cover">
                        </figure>

                        <div class="card-actions">

                            <span class="badge">{{$Elearning->mata_pelajaran}}</span>

                            <button class="whishlist-btn" aria-label="Add to whishlist" data-whish-btn>
                                <ion-icon name="heart"></ion-icon>
                            </button>

                        </div>

                        <div class="card-content">

                            {{-- <ul class="card-meta-list">

                                <li class="card-meta-item">
                                    <ion-icon name="reader-outline" aria-hidden="true"></ion-icon>

                                    <span class="card-meta-text">35 Lessons</span>
                                </li>

                                <li class="card-meta-item">
                                    <ion-icon name="time-outline" aria-hidden="true"></ion-icon>

                                    <time datetime="PT18H15M44S" class="card-meta-text">18h 15m 44s</time>
                                </li>

                            </ul>  --}}

                            <h3 class="h3">
                                <a href="#" class="card-title">{{$Elearning->mata_pelajaran}}</a>
                            </h3>

                            {{-- <div class="rating-wrapper">

                                <div class="rating">
                                    <ion-icon name="star"></ion-icon>
                                    <ion-icon name="star"></ion-icon>
                                    <ion-icon name="star"></ion-icon>
                                    <ion-icon name="star"></ion-icon>
                                    <ion-icon name="star"></ion-icon>
                                </div>

                                <span class="rating-text">(18 Review)</span>

                            </div>  --}}

                            <div class="card-footer">

                                <div class="card-price">
                                    <a href="{{ route('course.showOption', $Elearning->id) }}" class="span">Join Now</a>
                                </div>

                                {{-- <div class="card-meta-item">
                                    <ion-icon name="people-outline" aria-hidden="true"></ion-icon>

                                    <span class="card-meta-text">47 Students</span>
                                </div>  --}}

                            </div>

                        </div>

                    </div>
                </li>
                @endforeach

            </ul> 

            <a href="#" class="btn btn-primary">
                <span class="span">View All Courses</span>

                <ion-icon name="arrow-forward-outline" aria-hidden="true"></ion-icon>
            </a>

        </div>
    </section>

@endsection
