@extends('main.layouts.main', ['page' => 'sections', 'title' => 'LHBS | التمارين العكسية'])

@section('content')
    <section class="page-top-section set-bg" data-setbg="/main/img/page-top-bg.jpg">
        <div class="container">
            <div class="row">
                <div class="col-lg-7 m-auto text-white">
                    <h2>التمارين العكسية</h2>
                    <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore
                        et dolore magna aliqua.</p>
                </div>
            </div>
        </div>
    </section>

    <div class="container">
        <div class="event-filter-warp">
            <div class="row">
                <div class="col-xl-3">
                    <p>أخبرني ماذا تناولت اليوم؟!</p>
                </div>
                <div class="col-xl-9">
                    <form class="event-filter-form" action="{{ route('reverse_exercises') }}">
                        <div class="ef-item w-50">
                            <select name="food" class="form-control w-100" required>
                                <option value="" selected disabled>اختر الوجبة</option>
                                @foreach ($foods as $item)
                                    <option value="{{ $item }}"
                                        {{ (Request::has('food') and Request::get('food') == $item) ? 'selected' : '' }}>
                                        {{ $item }}</option>
                                @endforeach
                            </select>
                            <i class="material-icons">search</i>
                        </div>
                        <button class="btn-sm site-btn sb-gradient">عرض التمارين المقترحة</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <section class="spad overflow-hidden py-5">
        <div class="container">
            <div class="row">
                @isset($exercises)
                    @forelse ($exercises as $item)
                        <div class="col-lg-4 col-md-6">
                            <div class="blog-item">
                                <img src="/attachment/courses/{{ $item->course_id }}/{{ $item->img1 }}" alt="">
                                <div class="bi-text">
                                    <h2>{{ $item->title }}</h2>
                                    <p>{{ $item->desc }}</p>
                                </div>
                                <div class="bi-footer">
                                    <div class="bi-cata">{{ $item->Course->Section->section }}</div>
                                    <div class="bi-social d-flex">
                                        <div class="ci-meta"><i class="fa fa-check-square-o me-1"></i>{{ $item->Course->level }}
                                        </div>
                                        <a data-bs-toggle="modal" data-bs-target="#infoModal{{ $item->id }}"><i
                                                class="fa fa-info"></i></a>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="modal" id="infoModal{{ $item->id }}" tabindex="-1"
                            aria-labelledby="exampleModalLabel" aria-hidden="true">
                            <div class="modal-dialog modal-lg">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title" id="exampleModalLabel">{{ $item->title }}</h5>
                                    </div>
                                    <div class="modal-body">
                                        <ul class="ps-5">
                                            @php
                                                $details = explode('&', $item->details);
                                            @endphp
                                            @foreach ($details as $d)
                                                <li>{{ $d }}</li>
                                            @endforeach
                                        </ul>
                                        @if ($item->img2)
                                            <div class="my-2 text-center">
                                                <img src="/attachment/courses/{{ $item->course_id }}/{{ $item->img2 }}"
                                                    class=" img-fluid" style="border-radius: 30px" alt="">
                                            </div>
                                        @endif
                                        <div class="my-2">
                                            الكورس: <a
                                                href="{{ route('course_details', $item->course_id) }}">{{ $item->Course->name }}</a>
                                        </div>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">إغلاق</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @empty
                        <h4>لا يوجد بيانات...</h4>
                    @endforelse
                @endisset
            </div>
        </div>
    </section>

@endsection
