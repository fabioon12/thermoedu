@extends('frontend.layouts.app')
@section('title', 'Course')
@section('content')
    <!--- #COURSE-->
    <section class="section course" id="courses" aria-label="course"
        style="background-image: url('{{ asset('frontend/assets/images/course-bg.jpg') }}')" style="margin-top: 20%;">
        <div class="container">

            <p class="section-subtitle">SELECT CARD BELOW</p>

            <h2 class="h2 section-title">Courses</h2>

            <div class="row d-flex justify-content-center align-items-center text-center">
                {{-- <div class="col-lg-4 col-md-4">
                  <ul>
                    <li>
                      <div class="course-card">
                        <figure class="card-banner">
                          <img src={{asset("frontend\assets\images\ujuanpembelajaran.png")}} width="370" height="270" loading="lazy" alt="Gambar kursus" class="img-cover">
                        </figure>
                        <div class="card-actions">
                          <span class="badge">Tujuan Pembelajaran</span>
                          <button class="whishlist-btn" aria-label="Add to whishlist" data-whish-btn>
                            <ion-icon name="heart"></ion-icon>
                          </button>
                        </div>
                        <div class="card-content">
                          <h3 class="h3">
                            <a href="{{route('petaKonsep.showPetaKonsep',['id' => $Elearning->id])}}" class="card-title">Tujuan Pembelajaran</a>
                          </h3>
                          <div class="card-footer">
                            <div class="card-price">
                              <a href="{{route('petaKonsep.showPetaKonsep',['id' => $Elearning->id])}}" class="span">Lihat Tujuan</a>
                            </div>
                          </div>
                        </div>
                      </div>
                    </li>
                  </ul>
                </div> --}}

                {{-- <div class="col-lg-6 col-md-6 col-12">
                  <ul>
                    <li>
                      <div class="course-card">
                        <figure class="card-banner">
                          <img src={{asset("frontend\assets\images\cp.png")}} width="370" height="270" loading="lazy" alt="Gambar kursus" class="img-cover">
                        </figure>
                        <div class="card-actions">
                          <span class="badge">CP</span>
                          <button class="whishlist-btn" aria-label="Add to whishlist" data-whish-btn>
                            <ion-icon name="heart"></ion-icon>
                          </button>
                        </div>
                        <div class="card-content">
                          <h3 class="h3">
                            <a href="{{route('capaian.showCapaian',['id' => $Elearning->id])}}" class="card-title">Capaian Pembelajaran</a>
                          </h3>
                          <div class="card-footer">
                            <div class="card-price">
                              <a href="{{route('capaian.showCapaian',['id' => $Elearning->id])}}" class="span">Lihat CP</a>
                            </div>
                          </div>
                        </div>
                      </div>
                    </li>
                  </ul>
                </div> --}}

                <div class="col-lg-6 col-md-8 col-sm-10">
                    <ul>
                        <li>
                          <div class="course-card">
                            <figure class="card-banner">
                              <img src={{asset("frontend\assets\images\materi.png")}} width="370" height="270" loading="lazy" alt="Gambar kursus" class="img-cover">
                            </figure>
                            <div class="card-actions">
                              <span class="badge">Kursus</span>
                              <button class="whishlist-btn" aria-label="Add to whishlist" data-whish-btn>
                                <ion-icon name="heart"></ion-icon>
                              </button>
                            </div>
                            <div class="card-content">
                              <h3 class="h3">
                                <a href="{{route('course.showImagesMateri', ['elearningId'=>$Elearning->id] ) }}" class="card-title">Materi Pembelajaran</a>
                              </h3>
                              <div class="card-footer">
                                <div class="card-price">
                                  <a href={{route('course.showImagesMateri', ['elearningId'=>$Elearning->id] ) }} class="span">Lihat Materi</a>
                                </div>
                              </div>
                            </div>
                          </div>
                        </li>
                      </ul>
                </div>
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
