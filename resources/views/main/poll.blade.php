@extends('main.layouts.main', ['page' => 'index', 'title' => 'LHBS | استبيان اقتراح كورس رياضي'])

@section('content')
    <section class="page-top-section set-bg" data-setbg="/main/img/page-top-bg.jpg">
        <div class="container">
            <div class="row">
                <div class="col-lg-7 m-auto text-white">
                    <h2>استبيان اقتراح الكورسات الرياضية</h2>
                    <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore
                        et dolore magna aliqua.</p>
                </div>
            </div>
        </div>
    </section>

    <div class="container my-3">
        @isset($course)
            <div class="d-flex justify-content-between align-items-center">
                <h4>الكورس المقترح لك:</h4>
                <a href="{{ route('poll') }}" class="btn btn-sm btn-dark">عودة إلى الاستبيان</a>
            </div>
            <div class="row justify-content-center mb-4">
                <div class="col-md-6">
                    <div class="">
                        <div class="classes-item shadow">
                            <div class="ci-img">
                                <img src="/attachment/courses/{{ $course->id }}/{{ $course->cover }}" alt="">
                            </div>
                            <div class="ci-text">
                                <h4><a href="{{ route('course_details', $course->id) }}">{{ $course->name }}</a>
                                </h4>
                                <div class="ci-metas">
                                    <div class="ci-meta"><i class="fa fa-check-square-o"></i>{{ $course->level }}
                                    </div>
                                    <div class="ci-meta"><i class="material-icons">alarm_on</i>{{ $course->days_per_week }}
                                        أايام
                                    </div>
                                </div>
                                <p>{{ $course->desc }}</p>
                            </div>
                            <div class="ci-bottom">
                                <div class="ci-author">
                                    <img src="/attachment/trainers/{{ $course->Trainer->img }}" alt="">
                                    <div class="author-text">
                                        <h6>{{ $course->Trainer->name }}</h6>
                                        <p>{{ $course->Trainer->Section->section }}</p>
                                    </div>
                                </div>
                                <a href="{{ route('course_details', $course->id) }}" class="site-btn sb-gradient">عرض
                                    التفاصيل</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            @if (count($course->SimilarCourses) > 0)
                <h4>كورسات مشابهة:</h4>
                <div class="classes-other-slider owl-carousel" dir="ltr">
                    @forelse ($course->SimilarCourses as $item)
                        <div class="classes-item" dir="rtl">
                            <div class="ci-img">
                                <img src="/attachment/courses/{{ $item->id }}/{{ $item->cover }}" alt="">
                            </div>
                            <div class="ci-text">
                                <h4><a href="{{ route('course_details', $item->id) }}">{{ $item->name }}</a></h4>
                                <div class="ci-metas">
                                    <div class="ci-meta"><i class="fa fa-check-square-o"></i>{{ $item->level }}</div>
                                    <div class="ci-meta"><i class="material-icons">alarm_on</i>{{ $item->days_per_week }} أيام
                                    </div>
                                </div>
                                <p>{{ $item->desc }}</p>
                            </div>
                            <div class="ci-bottom">
                                <div class="ci-author">
                                    <img src="/main/img/classes/author/1.jpg" alt="">
                                    <div class="author-text">
                                        <h6>{{ $item->Trainer->name }}</h6>
                                        <p>{{ $item->Trainer->Section->section }} مدرب بقسم</p>
                                    </div>
                                </div>
                                <a href="{{ route('course_details', $item->id) }}" class="site-btn sb-gradient">عرض
                                    التفاصيل</a>
                            </div>
                        </div>
                    @empty
                    @endforelse
                </div>
            @endif
        @else
            <div class="event-filter-warp d-flex justify-content-center">
                <form action="{{ route('poll') }}" method="POST">
                    @csrf
                    @foreach ($questions as $qs)
                        <div class="text-center">
                            <div class="my-4">
                                <label for="">{{ $loop->iteration }} - {{ $qs->question }}</label>
                                <select name="{{ $qs->name }}" id="" class="form-select my-2" required>
                                    <option value="" selected disabled>اختر الاجابة</option>
                                    @foreach (json_decode($qs->answers) as $item)
                                        <option value="{{ $item }}">{{ $item }}</option>
                                    @endforeach
                                </select>
                            </div>
                            @if ($loop->iteration == count($questions))
                                <button class="sb-gradient site-btn" type="submit">عرض النتيجة</button>
                            @else
                                {{-- <button class="sb-gradient site-btn" type="button">Next Question</button> --}}
                            @endif
                        </div>
                    @endforeach
                </form>
            </div>
        @endisset
    </div>

@endsection
