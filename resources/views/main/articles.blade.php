@extends('main.layouts.main', ['page' => 'articles', 'title' => 'LHBS | المقالات'])

@section('content')
    <section class="page-top-section set-bg" data-setbg="/main/img/page-top-bg.jpg">
        <div class="container">
            <div class="row">
                <div class="col-lg-7 m-auto text-white">
                    <h2>المقالات</h2>
                    <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore
                        et dolore magna aliqua.</p>
                </div>
            </div>
        </div>
    </section>

    <section class="spad overflow-hidden">
        <div class="container">
            <div class="row">
                <div class="col-md-9">
                    <div class="row align-items-start">
                        @forelse ($articles as $item)
                            <div class="col-lg-4 col-md-6">
                                <div class="blog-item">
                                    <img src="/attachment/articles/{{ $item->img }}" style="height: 300px;width:100%"
                                        alt="">
                                    <div class="bi-text">
                                        <h2><a href="{{ route('article', $item->title) }}">{{ $item->title }}</a></h2>
                                        <p>{{ $item->desc }}
                                        </p>
                                    </div>
                                    <div class="bi-footer">
                                        <div class="bi-cata">{{ $item->Section->section }}</div>
                                    </div>
                                </div>
                            </div>
                        @empty
                            <h5>لا يوجد بيانات...</h5>
                        @endforelse
                    </div>
                    <div class="site-pagination pt-3">
                        <a href="#" class="active">1</a>
                        <a href="#">2</a>
                        <a href="#"><i class="material-icons">keyboard_arrow_right</i></a>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="sb-widget">
                        <h2 class="sb-title">التصنيفات</h2>
                        <ul class="sb-list ps-4">
                            @foreach (App\Models\Section::with('Articles')->get() as $item)
                                <li><a href="{{ route('articles', ['Section' => $item->section]) }}">
                                        <div class="d-flex justify-content-between ">
                                            <span>{{ $item->section }}</span>
                                            <span>({{ count($item->Articles) }})</span>
                                        </div>
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                    <div class="sb-widget mt-n5">
                        <h2 class="sb-title">المقالات الأخيرة</h2>
                        <div class="latest-post-widget">
                            @foreach ($latestArticles as $item)
                                <div class="lp-item align-items-center">
                                    <div class="lp-thumb set-bg" data-setbg="/attachment/articles/{{ $item->img }}">
                                    </div>
                                    <div class="lp-text pt-0">
                                        <a href="{{ route('article', $item->title) }}">
                                            <h3>{{ $item->title }}</h3>
                                            <p class=""><i
                                                    class="material-icons">event_available</i>{{ $item->created_at->format('d F, Y') }}
                                            </p>
                                        </a>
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
