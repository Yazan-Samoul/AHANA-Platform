@extends('main.layouts.main', ['page' => 'courses', 'title' => 'LHBS | ' . $course->name])

@section('content')
    <section class="page-top-section set-bg" data-setbg="/main/img/page-top-bg.jpg">
        <div class="container">
            <div class="row">
                <div class="col-lg-7 m-auto text-white">
                    <h2>{{ $course->name }}</h2>
                    <p>{{ $course->desc }}</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Classes Details Section -->
    <section class="classes-details-section spad overflow-hidden py-5">
        <div class="container">
            <div class="row">
                <div class="col-lg-9">
                    <div class="classes-details">
                        <div class="classes-preview">
                            <img src="/attachment/courses/{{ $course->id }}/{{ $course->cover }}" alt="">
                        </div>
                        <div class="row">
                            <div class="col-lg-8">
                                <h2>{{ $course->name }}</h2>
                                <div class="cd-meta">
                                    <p><i class="material-icons">alarm_on</i>{{ $course->days_per_week }} أيام </p>
                                </div>
                                <div class="cd-meta">
                                    <p><i class="material-icons">people_outline</i>{{ count($course->CustomerCourses) }}
                                        أشخاص مشتركين</p>
                                </div>
                            </div>
                            <div class="col-lg-4 text-left text-md-right">
                                <div class="cd-price">${{ $course->price }}</div>
                            </div>
                        </div>
                        <p>
                            {{ $course->Details->text1 }}
                        </p>
                        <div class="row mb-5">
                            <div class="col-lg-5">
                                <img src="/attachment/courses/{{ $course->id }}/{{ $course->Details->img }}"
                                    alt="">
                            </div>
                            <div class="col-lg-7">
                                <blockquote>
                                    {{ $course->Details->text2 }}
                                </blockquote>
                                <h3> تمارين تناسب كل مستوى وأهدافك:</h3>
                                <ul>
                                    @php
                                        $features = explode('&', $course->Details->features);
                                    @endphp
                                    @foreach ($features as $item)
                                        <li><i class="material-icons">done_all</i>{{ $item }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-sm-7">
                                <div class="cd-cata">
                                    <p><i class="material-icons">local_offer</i>{{ $course->Section->section }}</p>
                                </div>
                            </div>
                            <div class="col-sm-5 text-left text-sm-right pt-4 pt-sm-0">
                                <div class="cd-social">
                                    <a href="#"><i class="fa fa-facebook"></i></a>
                                    <a href="#"><i class="fa fa-instagram"></i></a>
                                    <a href="#"><i class="fa fa-twitter"></i></a>
                                    <a href="#"><i class="fa fa-linkedin"></i></a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <h3 class="comment-title">كورسات مشابهة</h3>
                    <div class="classes-other-slider owl-carousel" dir="ltr">
                        @foreach ($course->SimilarCourses as $item)
                            <div class="classes-item" dir="rtl">
                                <div class="ci-img">
                                    <img src="/attachment/courses/{{ $item->id }}/{{ $item->cover }}" alt="">
                                </div>
                                <div class="ci-text">
                                    <h4><a href="{{ route('course_details', $item->id) }}">{{ $item->name }}</a></h4>
                                    <div class="ci-metas">
                                        <div class="ci-meta"><i class="fa fa-check-square-o"></i>{{ $item->level }}</div>
                                        <div class="ci-meta"><i
                                                class="material-icons">alarm_on</i>{{ $item->days_per_week }} أيام</div>
                                    </div>
                                    <p>{{ $item->desc }}</p>
                                </div>
                                <div class="ci-bottom">
                                    <div class="ci-author">
                                        <img src="/main/img/classes/author/1.jpg" alt="">
                                        <div class="author-text">
                                            <h6>{{ $item->Trainer->name }}</h6>
                                            <p>{{ $item->Trainer->Section->section }} المدرب</p>
                                        </div>
                                    </div>
                                    <a href="{{ route('course_details', $item->id) }}" class="site-btn sb-gradient"> عرض
                                        التفاصيل</a>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
                <div class="col-lg-3 col-md-5 col-sm-8 sidebar">
                    <div class="sb-widget">
                        <div class="classes-info text-center">
                            @if (Auth::guard('web')->check() and !empty(Auth::user()->Course($course->id)))
                                <a href="{{ route('exercises', $course->id) }}" class="btn btn-dark">مواصلة التدريب</a>
                            @else
                                <div class="row">
                                    <h5>اشترك بالكورس:</h5>
                                    <div class="text-center my-2" style="font-size: 24px">
                                        <i class="fa fa-cc-visa" style="color:navy;"></i>
                                        <i class="fa fa-cc-amex" style="color:blue;"></i>
                                        <i class="fa fa-cc-mastercard" style="color:red;"></i>
                                        <i class="fa fa-cc-discover" style="color:orange;"></i>
                                    </div>
                                    <label for="cname">رقم البطاقة</label>
                                    <input type="text" id="cname" class=" form-control mb-2" name="cardname"
                                        placeholder="John More Doe">
                                    <label for="ccnum">الرقم الإتماني</label>
                                    <input type="text" id="ccnum" class=" form-control mb-2" name="cardnumber"
                                        placeholder="1111-2222-3333-4444">
                                    <label for="expmonth">شهر النهاية</label>
                                    <input type="text" id="expmonth" class=" form-control mb-2" name="expmonth"
                                        placeholder="September">

                                    <div class="row">
                                        <div class="col-6">
                                            <label for="expyear">سنة النهاية</label>
                                            <input type="text" class=" form-control mb-2" id="expyear"
                                                name="expyear" placeholder="2026">
                                        </div>
                                        <div class="col-6">
                                            <label for="cvv">CVV</label>
                                            <input type="text" id="cvv" class=" form-control mb-2"
                                                name="cvv" placeholder="352">
                                        </div>
                                    </div>
                                    <a href="{{ route('exercises', $course->id) }}"
                                        class="site-btn sb-gradient btn-sm mt-3">اشترك</a>
                                </div>
                            @endif


                        </div>
                    </div>
                    <div class="sb-widget">
                        <h2 class="sb-title">حول المدرب</h2>
                        <div class="about-instructor-widget">
                            <img src="/attachment/trainers/{{ $course->Trainer->img }}" alt="">
                            <h4>{{ $course->Trainer->name }}</h4>
                            <h6>{{ $course->Trainer->Section->section }} مدرب بقسم</h6>
                            <p>{{ $course->Trainer->desc }}</p>
                            <div class="ai-social">
                                <a href="#"><i class="fa fa-facebook"></i></a>
                                <a href="#"><i class="fa fa-instagram"></i></a>
                                <a href="#"><i class="fa fa-twitter"></i></a>
                                <a href="#"><i class="fa fa-linkedin"></i></a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- Classes Details Section end -->
@endsection
