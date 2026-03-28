@extends('main.layouts.main', ['page' => 'courses', 'title' => 'LHBS | الكورسات'])

@section('content')
    <section class="page-top-section set-bg" data-setbg="/main/img/page-top-bg.jpg">
        <div class="container">
            <div class="row">
                <div class="col-lg-7 m-auto text-white">
                    <h2>الكورسات</h2>
                    <p>
                        لا مزيد من الملل! اكتشف العديد من التمارين المتنوعة، تدريبات شخصية مصممة خصيصًا لك
                    </p>
                </div>
            </div>
        </div>
    </section>

    <section class="classes-page-section spad overflow-hidden">
        <div class="container">
            <div class="row">
                <div class="col-lg-9">
                    <div class="row">
                        @foreach ($courses as $item)
                            <div class="col-md-6">
                                <div class="classes-item-warp">
                                    <div class="classes-item">
                                        <div class="ci-img">
                                            <img src="/attachment/courses/{{ $item->id }}/{{ $item->cover }}"
                                                alt="">
                                        </div>
                                        <div class="ci-text">
                                            <h4><a href="{{ route('course_details', $item->id) }}">{{ $item->name }}</a>
                                            </h4>
                                            <div class="ci-metas">
                                                <div class="ci-meta"><i class="fa fa-check-square-o"></i>{{ $item->level }}
                                                </div>
                                                <div class="ci-meta"><i
                                                        class="material-icons">alarm_on</i>{{ $item->days_per_week }} أيام
                                                </div>
                                            </div>
                                            <p>{{ $item->desc }}</p>
                                        </div>
                                        <div class="ci-bottom">
                                            <div class="ci-author">
                                                <img src="/attachment/trainers/{{ $item->Trainer->img }}" alt="">
                                                <div class="author-text">
                                                    <h6>{{ $item->Trainer->name }}</h6>
                                                    <p>{{ $item->Trainer->Section->section }}</p>
                                                </div>
                                            </div>
                                            <a href="{{ route('course_details', $item->id) }}"
                                                class="site-btn sb-gradient">عرض التفاصيل</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    {{ $courses->links() }}
                    <div class="site-pagination pt-3">
                        {{-- <a href="#" class="active">1</a>
                        <a href="#">2</a>
                        <a href="#"><i class="material-icons">keyboard_arrow_right</i></a> --}}
                    </div>
                </div>
                <div class="col-lg-3 col-md-5 col-sm-8 sidebar">
                    <div class="sb-widget">
                        <h2 class="sb-title">بحث عن كورسات</h2>
                        <form class="classes-filter">
                            <select class="circle-select" name="section">
                                <option data-display="اختر القسم" value="">اختر القسم</option>
                                @foreach (App\Models\Section::pluck('section') as $sec)
                                    <option value="{{ $sec }}"
                                        {{ request()->section == $sec ? 'selected' : '' }}>
                                        {{ $sec }}</option>
                                @endforeach
                            </select>
                            <select class="circle-select" name="level">
                                <option data-display="اختر المستوى" value="">اختر المستوى</option>
                                <option value="beginner">مبتدئ</option>
                                <option value="medium">متوسط</option>
                                <option value="advanced">متقدم</option>
                            </select>
                            <select class="circle-select" name="trainer">
                                <option data-display="اختر المدرب" value="">اختر المدرب</option>
                                @foreach (App\Models\Trainer::pluck('name') as $item)
                                    <option value="{{ $item }}">{{ $item }}</option>
                                @endforeach
                            </select>
                            <select class="circle-select" name="type">
                                <option data-display="اختر النوع" value="">اختر النوع</option>
                                <option value="normal">عادي</option>
                                <option value="special">خاص</option>
                            </select>
                            <div class="clearfix"></div>
                            <button class="site-btn sb-gradient" type="submit">عرض النتائج</button>
                        </form>
                    </div>
                    <div class="sb-widget">
                        <h2 class="sb-title">رائج الآن</h2>
                        <div class="popular-classes-widget owl-carousel" dir="ltr">
                            @foreach ($popularCourse as $item)
                                <div class="pc-item" dir="rtl">
                                    <div class="pc-thumb set-bg"
                                        data-setbg="/attachment/courses/{{ $item->id }}/{{ $item->cover }}"></div>
                                    <div class="pc-text">
                                        <h4><a href="{{ route('course_details', $item->id) }}">{{ $item->name }}</a>
                                        </h4>
                                        <ul class="">
                                            <li><i class="fa fa-check-square-o"></i>{{ $item->level }}</li>
                                            <li><i class="material-icons">alarm_on</i>{{ $item->days_per_week }} أيام</li>
                                            <li><i class="material-icons">person_outline</i>{{ $item->Trainer->name }}</li>
                                        </ul>
                                    </div>
                                </div>
                            @endforeach

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
