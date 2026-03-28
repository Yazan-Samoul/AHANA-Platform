@extends('main.layouts.main', ['page' => 'profile', 'title' => 'LHBS | الملف الشخصي'])

@push('css')
    <style>
        #chat3 .form-control {
            border-color: transparent;
        }

        #chat3 .form-control:focus {
            border-color: transparent;
            box-shadow: inset 0px 0px 0px 1px transparent;
        }

        .badge-dot {
            border-radius: 50%;
            height: 10px;
            width: 10px;
            margin-left: 2.9rem;
            margin-top: -.75rem;
        }
    </style>
@endpush

@section('content')
    <section class="page-top-section set-bg" data-setbg="/main/img/page-top-bg.jpg">
        <div class="container">
            <div class="row">
                <div class="col-lg-7 m-auto text-white">
                    <h2>{{ auth()->user()->name }}</h2>
                    <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore
                        et dolore magna aliqua.</p>
                    <a href="{{ route('poll') }}" class="btn btn-outline-light">بدء الاستبيان</a>
                </div>
            </div>
        </div>
    </section>

    <div class="container mt-3">
        <div class="event-filter-warp d-flex justify-content-center">
            <ul class="nav nav-pills" id="pills-tab" role="tablist">
                <li class="nav-item mb-2 me-2" role="presentation">
                    <button class="site-btn sb-gradient {{ !Request::is('User-Profile/Messages/*') ? 'active' : '' }}"
                        id="pills-edit-tab" data-bs-toggle="pill" data-bs-target="#pills-edit" type="button" role="tab"
                        aria-controls="pills-edit" aria-selected="true">تعديل الملف الشخصي</button>
                </li>
                <li class="nav-item mb-2 me-2" role="presentation">
                    <button class="site-btn sb-gradient" id="pills-courses-tab" data-bs-toggle="pill"
                        data-bs-target="#pills-courses" type="button" role="tab" aria-controls="pills-courses"
                        aria-selected="true">الكورسات</button>
                </li>
                <li class="nav-item mb-2 me-2" role="presentation">
                    <button class="site-btn sb-gradient" id="pills-special-courses-tab" data-bs-toggle="pill"
                        data-bs-target="#pills-special-courses" type="button" role="tab"
                        aria-controls="pills-special-courses" aria-selected="true">تمارين مخصصة</button>
                </li>
                <li class="nav-item mb-2 me-2" role="presentation">
                    <button class="site-btn sb-gradient" id="pills-diets-tab" data-bs-toggle="pill"
                        data-bs-target="#pills-diets" type="button" role="tab" aria-controls="pills-diets"
                        aria-selected="false">الأنظمة الغذائية</button>
                </li>
                <li class="nav-item mb-2 me-2" role="presentation">
                    <button class="site-btn sb-gradient {{ Request::is('User-Profile/Messages/*') ? 'active' : '' }}"
                        id="pills-messages-tab" data-bs-toggle="pill" data-bs-target="#pills-messages" type="button"
                        role="tab" aria-controls="pills-messages" aria-selected="false">المراسلات</button>
                </li>
            </ul>
        </div>
    </div>

    <section class="spad  py-5">
        <div class="container">
            <div class="tab-content" id="pills-tabContent">

                <div class="tab-pane fade {{ !Request::is('User-Profile/Messages/*') ? 'show active' : '' }}"
                    id="pills-edit" role="tabpanel" aria-labelledby="pills-edit-tab">
                    <div class="card shadow-md">
                        <div class=" card-header">تعديل الملف الشخصي</div>
                        <div class="card-body">
                            <form action="{{ route('profile') }}" method="POST" class="singup-form">
                                @csrf
                                <div class="row">
                                    <div class="col-md-4">
                                        <input type="text" placeholder="الاسم" name="name"
                                            value="{{ old('name', auth()->user()->name) }}" required>
                                    </div>
                                    <div class="col-md-4">
                                        <input type="email" placeholder="الايميل" readonly
                                            value="{{ auth()->user()->email }}">
                                    </div>
                                    <div class="col-md-4">
                                        <input type="password" placeholder="تغيير كلمة المرور" name="password">
                                    </div>
                                    <div class="col-md-3">
                                        <select name="job" class="form-select circle-select w-100" required>
                                            <option value="{{ auth()->user()->job }}" selected>{{ auth()->user()->job }}
                                            </option>
                                            <option value="إداري">عمل إداري</option>
                                            <option value="مجهود بدني">مجهود بدني</option>
                                            <option value="رياضي">رياضي</option>
                                            <option value="ربة منزل">ربة منزل</option>
                                            <option value="طالب">طالب</option>
                                        </select>
                                    </div>
                                    <div class="col-md-2">
                                        <input type="number" min="10" max="90" placeholder="العمر"
                                            value="{{ old('age', auth()->user()->age) }}" required name="age">
                                    </div>
                                    <div class="col-md-2">
                                        <input type="number" min="90" max="220" placeholder="الطول"
                                            name="tall" value="{{ old('tall', auth()->user()->tall) }}" required>
                                    </div>
                                    <div class="col-md-2">
                                        <input type="number" placeholder="الوزن" name="weight"
                                            value="{{ old('weight', auth()->user()->weight) }}" min="20"
                                            max="300" required>
                                    </div>
                                    <div class="col-md-3">
                                        <select name="food_type" required class="circle-select w-100" id="">
                                            <option value="" disabled selected>النمط الغذائي</option>
                                            @foreach (App\Models\DietType::distinct('type')->pluck('type') as $item)
                                                <option value="{{ $item }}"
                                                    {{ auth()->user()->food_type == $item ? 'selected' : '' }}>
                                                    {{ $item }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-md-12 text-center">
                                        <button class="site-btn sb-gradient">حفظ البيانات</button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>

                <div class="tab-pane fade" id="pills-courses" role="tabpanel" aria-labelledby="pills-courses-tab">
                    <div class="row">
                        @foreach (auth()->user()->CustomerCourses as $item)
                            <div class="col-md-4">
                                <div class="classes-item-warp">
                                    <div class="classes-item">
                                        <div class="ci-img">
                                            <img src="/attachment/courses/{{ $item->Course->id }}/{{ $item->Course->cover }}"
                                                alt="">
                                        </div>
                                        <div class="ci-text">
                                            <h4><a href="classes-details.html">{{ $item->Course->name }}</a></h4>
                                            <div class="ci-metas">
                                                <div class="ci-meta"><i
                                                        class="fa fa-check-square-o"></i>{{ $item->Course->level }}
                                                </div>
                                                <div class="ci-meta"><i
                                                        class="material-icons">alarm_on</i>{{ $item->Course->days_per_week }}
                                                    أيام
                                                </div>
                                            </div>
                                            <p>{{ $item->Course->desc }}</p>
                                        </div>
                                        <div class="ci-bottom">
                                            <div class="ci-author">
                                                <img src="/attachment/trainers/{{ $item->Course->Trainer->img }}"
                                                    alt="">
                                                <div class="author-text">
                                                    <h6>{{ $item->Course->Trainer->name }}</h6>
                                                    <p>{{ $item->Course->Trainer->Section->section }}</p>
                                                </div>
                                            </div>
                                            <a href="{{ route('course_details', $item->Course->id) }}"
                                                class="site-btn sb-gradient">عرض التفاصيل</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

                <div class="tab-pane fade" id="pills-special-courses" role="tabpanel"
                    aria-labelledby="pills-special-courses-tab">
                    @foreach ($specialCourse as $id)
                        @php
                            $exercises = Auth::user()
                                ->SpecialCourses()
                                ->with(['Course', 'Trainer'])
                                ->where('trainer_id', $id)
                                ->get();
                        @endphp
                        <div class="card shadow-md mb-3">
                            <div class=" card-header">تمارين من قبل المدرب
                                <b>{{ $exercises[0]->Trainer->name . ' - ' . $exercises[0]->Trainer->email }}</b>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    @foreach ($exercises as $item)
                                        <div class="col-lg-4 col-md-6">
                                            <div class="blog-item">
                                                <img src="/attachment/courses/{{ $item->Course->course_id }}/{{ $item->Course->img1 }}"
                                                    alt="">
                                                <div class="bi-text">
                                                    <h2>{{ $item->Course->title }}</h2>
                                                    <p>{{ $item->notic ?? $item->Course->desc }}</p>
                                                </div>
                                                <div class="bi-footer">
                                                    <div class="bi-cata">{{ $item->Course->Course->Section->section }}
                                                    </div>
                                                    <div class="bi-social d-flex">
                                                        <div class="ci-meta"><i
                                                                class="fa fa-check-square-o me-1"></i>{{ $item->Course->Course->level }}
                                                        </div>
                                                        <a data-bs-toggle="modal"
                                                            data-bs-target="#infoModal{{ $item->id }}"><i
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
                                                        <h5 class="modal-title" id="exampleModalLabel">
                                                            {{ $item->Course->title }}
                                                        </h5>

                                                    </div>
                                                    <div class="modal-body">
                                                        <ul class="ps-5">
                                                            <p>{{ $item->Course->desc }}</p>
                                                            @php
                                                                $details = explode('&', $item->Course->details);
                                                            @endphp
                                                            @foreach ($details as $d)
                                                                <li>{{ $d }}</li>
                                                            @endforeach
                                                        </ul>
                                                        @if ($item->img2)
                                                            <div class="my-2 text-center">
                                                                <img src="/attachment/courses/{{ $item->Course->course_id }}/{{ $item->Course->img2 }}"
                                                                    class=" img-fluid" style="border-radius: 30px"
                                                                    alt="">
                                                            </div>
                                                        @endif
                                                        <div class="my-2">
                                                            الكورس: <a
                                                                href="{{ route('course_details', $item->Course->course_id) }}">{{ $item->Course->Course->name }}</a>
                                                        </div>
                                                    </div>
                                                    <div class="modal-footer">
                                                        <button type="button" class="btn btn-secondary"
                                                            data-bs-dismiss="modal">إغلاق</button>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                <div class="tab-pane fade" id="pills-diets" role="tabpanel" aria-labelledby="pills-diets-tab">
                    <div class="row">
                        @foreach (Auth::user()->CustomerDiets as $item)
                            <div class="col-lg-4 col-md-6">
                                <div class="blog-item">
                                    <img src="/attachment/diets/{{ $item->Diet->img }}" style="height: 300px;width:100%"
                                        alt="">
                                    <div class="bi-text">
                                        <h2><a href="single-blog.html">{{ $item->Diet->title }}
                                                {{ $item->fav ? '(نظامك الحالي)' : '' }}</a></h2>
                                        <p>{{ $item->Diet->desc }}</p>
                                    </div>
                                    <div class="bi-footer">
                                        <div class="bi-cata">
                                            {{ $item->Diet->Type->type . ' | ' . $item->Diet->Type->food_type }}</div>
                                        <div class="bi-social">
                                            <form action="{{ route('remove_diet', $item->id) }}" method="POST">
                                                @csrf
                                                <div class="d-flex align-items-center">
                                                    <button class="btn"> <i title="Remove From Favs"
                                                            class="fa fa-trash"></i></button>
                                                    @if (!$item->fav)
                                                        <a href="#"
                                                            onclick="addDietToFav('{{ $item->diet_id }}')"><i
                                                                class="fa fa-heart"></i></a>
                                                    @endif
                                                    <a data-bs-toggle="modal"
                                                        data-bs-target="#dietModal{{ $item->Diet->id }}"><i
                                                            class="fa fa-info"></i></a>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="modal fade" id="dietModal{{ $item->Diet->id }}" tabindex="-1"
                                aria-labelledby="exampleModalLabel" aria-hidden="true">
                                <div class="modal-dialog modal-xl">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title" id="exampleModalLabel">{{ $item->Diet->title }}</h5>
                                        </div>
                                        <div class="modal-body">
                                            {{ $item->Diet->details }}
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary"
                                                data-bs-dismiss="modal">إغلاق</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

                <div class="tab-pane fade {{ Request::is('User-Profile/Messages/*') ? 'show active' : '' }}"
                    id="pills-messages" role="tabpanel" aria-labelledby="pills-messages-tab">
                    <div class="">
                        <section>
                            <div class="container">
                                <div class="row">
                                    <div class="col-md-12">
                                        <div class="card bg-light" id="chat3" style="border-radius: 15px;">
                                            <div class="card-body">
                                                <div class="row">
                                                    <div class="col-md-6 col-lg-5 col-xl-4 mb-4 mb-md-0">
                                                        <div class="p-3">
                                                            <div data-mdb-perfect-scrollbar-init
                                                                style="position: relative">
                                                                <ul class="list-unstyled mb-0">
                                                                    @foreach ($convs as $c)
                                                                        <li class="p-2 border-bottom">
                                                                            <a href="{{ route('profile.messages', [$c->id]) }}"
                                                                                class="d-flex justify-content-between">
                                                                                <div class="d-flex flex-row">
                                                                                    <div class="pt-1">
                                                                                        <p class="fw-bold mb-0">
                                                                                            {{ $c->Trainer->name }}
                                                                                        </p>
                                                                                        <p class="small text-muted">
                                                                                            {{ $c->LastMessage->msg }}
                                                                                        </p>
                                                                                    </div>
                                                                                </div>
                                                                                <div class="pt-1">
                                                                                    <p class="small text-muted mb-1">
                                                                                        {{ $c->LastMessage->created_at->diffForHumans() }}
                                                                                    </p>
                                                                                </div>
                                                                            </a>
                                                                        </li>
                                                                    @endforeach
                                                                </ul>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    @isset($conv)
                                                        <div class="col-md-6 col-lg-7 col-xl-8">
                                                            <div class="pt-3 pe-3" data-mdb-perfect-scrollbar-init
                                                                style="position: relative;max-height: 100vh;overflow-y: scroll">
                                                                @foreach ($conv->Messages as $m)
                                                                    @if ($m->sender == 'trainer')
                                                                        <div class="d-flex flex-row justify-content-start">
                                                                            <div>
                                                                                @if ($m->msg)
                                                                                    <p
                                                                                        class="small p-2 ms-3 mb-1 rounded-3 border bg-body-tertiary">
                                                                                        {{ $m->msg }}
                                                                                    </p>
                                                                                @else
                                                                                    <img src="/attachment/messages/{{ $m->img }}"
                                                                                        width="150px" alt="">
                                                                                @endif
                                                                                <p
                                                                                    class="small ms-3 mb-3 rounded-3 text-muted float-end">
                                                                                    {{ $m->created_at->format('H:i') }}
                                                                                    | {{ $m->created_at->format('M d') }}</p>
                                                                            </div>
                                                                        </div>
                                                                    @else
                                                                        <div class="d-flex flex-row justify-content-end">
                                                                            <div>
                                                                                @if ($m->msg)
                                                                                    <p
                                                                                        class="small p-2 ms-3 mb-1 rounded-3 bg-primary text-white">
                                                                                        {{ $m->msg }}
                                                                                    </p>
                                                                                @else
                                                                                    <img src="/attachment/messages/{{ $m->img }}"
                                                                                        width="150px" alt="">
                                                                                @endif
                                                                                <p
                                                                                    class="small ms-3 mb-3 rounded-3 text-muted float-end">
                                                                                    {{ $m->created_at->format('H:i') }}
                                                                                    | {{ $m->created_at->format('M d') }}</p>
                                                                            </div>
                                                                        </div>
                                                                    @endif
                                                                @endforeach
                                                            </div>
                                                            <div class="text-muted p-3 mt-2 bg-primary">
                                                                <form action="{{ route('profile.messages', $conv->id) }}"
                                                                    class="row align-items-center" method="POST"
                                                                    enctype="multipart/form-data">
                                                                    @csrf
                                                                    <div class="col-9">
                                                                        <input type="text" name="msg"
                                                                            class="form-control" placeholder="اكتب رسالتك..">
                                                                    </div>
                                                                    <div class="col-1">
                                                                        <button type="button" onclick="open_file()"
                                                                            class="btn btn-light"><i
                                                                                class="	fa fa-file-image-o"></i></button>
                                                                        <input type="file" accept="image\*" name="img"
                                                                            id='input_file' hidden>
                                                                        <script type="text/javascript">
                                                                            function open_file() {
                                                                                document.getElementById('input_file').click();
                                                                            }
                                                                        </script>
                                                                    </div>
                                                                    <div class="col-2">
                                                                        <button type="submit" class="btn btn-light"><i
                                                                                class="fa fa-send-o"></i></button>
                                                                    </div>
                                                                </form>
                                                            </div>
                                                        </div>
                                                    @endisset
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </section>
                    </div>
                </div>

            </div>
    </section>



    @push('js')
        <script>
            function addDietToFav(id) {
                $.ajax({
                    url: "/addDietToFav/" + id + '/' + 1,
                    type: "GET",
                    success: function(response) {
                        Swal.fire({
                            icon: 'success',
                            text: 'تمت العملية بنجاح',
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
