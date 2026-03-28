@extends('main.layouts.main', ['page' => 'articles', 'title' => 'LHBS | ' . $article->title])

@section('content')
    <section class="page-top-section set-bg" data-setbg="/main/img/page-top-bg.jpg">
        <div class="container">
            <div class="row">
                <div class="col-lg-7 m-auto text-white">
                    <h2>{{ $article->title }}</h2>
                    <p>{{ $article->desc }}</p>
                </div>
            </div>
        </div>
    </section>

    <section class="spad overflow-hidden py-5">
        <div class="container">
            <div class="row">
                <div class="col-lg-9">
                    <div class="blog-details">
                        <div class="blog-preview">
                            <img src="/attachment/articles/{{ $article->img }}" alt="">
                        </div>
                        <h2>{{ $article->title }}</h2>

                        <p>{{ $article->text1 }}</p>
                        <blockquote>{{ $article->text2 }}
                        </blockquote>

                        <div class="blog-gallery">
                            <div class="row">
                                @foreach ($article->Images as $item)
                                    <div class="col-md-4">
                                        <img src="/attachment/articles/{{ $item->img }}" alt="">
                                    </div>
                                @endforeach
                            </div>
                        </div>
                        <p>{{ $article->text3 }}</p>
                        <div class="row">
                            <div class="col-sm-7">
                                <div class="ed-cata">
                                    <p><i class="material-icons">local_offer</i>{{ $article->Section->section }}</p>
                                </div>
                            </div>
                            <div class="col-sm-5 text-left text-sm-right pt-4 pt-sm-0">
                                <div class="ed-social">
                                    <a href="#"><i class="fa fa-facebook"></i></a>
                                    <a href="#"><i class="fa fa-instagram"></i></a>
                                    <a href="#"><i class="fa fa-twitter"></i></a>
                                    <a href="#"><i class="fa fa-linkedin"></i></a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="blog-author-card">
                        <div class="blog-author">
                            <img src="/attachment/trainers/{{ $article->Trainer->img }}" alt="">
                            <div class="ba-text">
                                <h3>{{ $article->Trainer->name }}</h3>
                                <p>{{ $article->Trainer->desc }}</p>
                                <div class="ba-social">
                                    <a href="#"><i class="fa fa-facebook"></i></a>
                                    <a href="#"><i class="fa fa-instagram"></i></a>
                                    <a href="#"><i class="fa fa-twitter"></i></a>
                                    <a href="#"><i class="fa fa-linkedin"></i></a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="sb-widget">
                        <h2 class="sb-title">التصنيفات</h2>
                        <ul class="sb-list ps-4">
                            @foreach (App\Models\Section::with('Articles')->get() as $item)
                                <li><a
                                        href="{{ route('articles', ['Section' => $item->section]) }}">{{ $item->section }}<span>({{ count($item->Articles) }})</span></a>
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
