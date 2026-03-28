@extends('main.layouts.main', ['page' => 'sections', 'title' => 'LHBS | الأنظمة الغذائية'])

@section('content')
    <section class="page-top-section set-bg" data-setbg="/main/img/page-top-bg.jpg">
        <div class="container">
            <div class="row">
                <div class="col-lg-7 m-auto text-white">
                    <h2>الأنظمة الغذائية</h2>
                    <p>لا يوجد نظام غذائي واحد يناسب الجميع... لذلك نصنع نظامك الخاص</p>
                </div>
            </div>
        </div>
    </section>

    <section class="spad overflow-hidden py-5">
        <div class="container">
            <ul class="nav nav-pills mb-3" id="pills-tab" role="tablist">
                <li class="nav-item me-2" role="presentation">
                    <button class="site-btn sb-gradient active" id="pills-all-tab" data-bs-toggle="pill"
                        data-bs-target="#pills-all" type="button" role="tab" aria-controls="pills-all"
                        aria-selected="true">جميع الأنظمة</button>
                </li>
                @foreach ($type_names as $k => $type)
                    <li class="nav-item me-2 mb-2" role="presentation">
                        <button class="site-btn sb-gradient" id="pills-{{ $k }}-tab" data-bs-toggle="pill"
                            data-bs-target="#pills-{{ $k }}" type="button" role="tab"
                            aria-controls="pills-{{ $k }}" aria-selected="true">{{ $type }}</button>
                    </li>
                @endforeach

            </ul>
            <div class="tab-content" id="pills-tabContent">
                <div class="tab-pane fade show active" id="pills-all" role="tabpanel" aria-labelledby="pills-all-tab">

                    <div class="row">
                        @foreach ($types as $type)
                            @foreach ($type->Diets as $diet)
                                <div class="col-lg-4 col-md-6">
                                    <div class="blog-item">
                                        <img src="/attachment/diets/{{ $diet->img }}" style="height: 300px;width:100%"
                                            alt="">
                                        <div class="bi-text">
                                            <h2><a href="#">{{ $diet->title }}</a></h2>
                                            <p>{{ $diet->desc }}</p>
                                        </div>
                                        <div class="bi-footer">
                                            <div class="bi-cata">{{ $type->type . ' | ' . $type->food_type }}</div>
                                            <div class="bi-social">
                                                <a href="#" onclick="addDietToFav('{{ $diet->id }}')"><i
                                                        class="fa fa-heart"></i></a>
                                                <a data-bs-toggle="modal" data-bs-target="#info2Modal{{ $diet->id }}"><i
                                                        class="fa fa-info"></i></a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="modal fade" id="info2Modal{{ $diet->id }}" tabindex="-1"
                                    aria-labelledby="exampleModalLabel" aria-hidden="true">
                                    <div class="modal-dialog modal-xl">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h5 class="modal-title" id="exampleModalLabel">{{ $diet->title }}</h5>
                                            </div>
                                            <div class="modal-body">
                                                {{ $diet->details }}
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-secondary"
                                                    data-bs-dismiss="modal">إغلاق</button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        @endforeach
                    </div>

                </div>

                @foreach ($type_names as $k => $type)
                    @php
                        $diets = $types->where('type', $type);
                    @endphp
                    <div class="tab-pane fade" id="pills-{{ $k }}" role="tabpanel"
                        aria-labelledby="pills-{{ $k }}-tab">
                        <div class="row">
                            @foreach ($diets as $item)
                                @foreach ($item->Diets as $diet)
                                    <div class="col-lg-4 col-md-6">
                                        <div class="blog-item">
                                            <img src="/attachment/diets/{{ $diet->img }}"
                                                style="height: 300px;width:100%" alt="">
                                            <div class="bi-text">
                                                <h2><a href="#">{{ $diet->title }}</a></h2>
                                                <p>{{ $diet->desc }}</p>
                                            </div>
                                            <div class="bi-footer">
                                                <div class="bi-cata">{{ $item->type . ' | ' . $item->food_type }}</div>
                                                <div class="bi-social">
                                                    <a href="#" onclick="addDietToFav('{{ $diet->id }}')"><i
                                                            class="fa fa-heart"></i></a>
                                                    <a data-bs-toggle="modal"
                                                        data-bs-target="#infoModal{{ $diet->id }}"><i
                                                            class="fa fa-info"></i></a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="modal fade" id="infoModal{{ $diet->id }}" tabindex="-1"
                                        aria-labelledby="exampleModalLabel" aria-hidden="true">
                                        <div class="modal-dialog modal-xl">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h5 class="modal-title" id="exampleModalLabel">{{ $diet->title }}</h5>
                                                </div>
                                                <div class="modal-body">
                                                    {{ $diet->details }}
                                                </div>
                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-secondary"
                                                        data-bs-dismiss="modal">إغلاق</button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            @endforeach
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    @push('js')
        <script>
            function addDietToFav(id) {
                $.ajax({
                    url: "/addDietToFav/" + id,
                    type: "GET",
                    success: function(response) {
                        Swal.fire({
                            icon: 'success',
                            text: 'تمت الاضافة بنجاح',
                            timer: 1500,
                            showConfirmButton: false
                        });
                    },
                    error: function(xhr) {
                        let errors = xhr.responseJSON.errors;
                        let errorHtml = '<div><ul>';
                        $.each(errors, function(key, value) {
                            errorHtml += '<li>' + value + '</li>';
                        });

                        errorHtml += '</ul></div>';
                        Swal.fire({
                            icon: 'error',
                            html: errorHtml,
                            cancelButtonText: `
                                    <i class="fa fa-thumbs-down"></i>
                                `,
                        });

                    }
                });
            }
        </script>
    @endpush
@endsection
