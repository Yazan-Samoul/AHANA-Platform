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

    <section class="spad overflow-hidden py-5">
        <div class="container">
            <div class="row">
                <div class="col-md-9">
                    <h4 class="mb-4 text-center">{{ $exercise->title }}</h4>
                    <div class="row">
                        <div class="col-md-5">
                            <div class="text-center mb-2">
                                <button class="site-btn sb-gradient btn-sm" id="startBtn">ابدأ التمرين</button>
                            </div>
                            <div>
                                <img src="/attachment/courses/{{ $course->id }}/{{ $exercise->img1 }}" class=" img-fluid"
                                    style="border-radius: 30px" alt="">
                                @if ($exercise->img2)
                                    <img src="/attachment/courses/{{ $course->id }}/{{ $exercise->img2 }}"
                                        class=" img-fluid" style="border-radius: 30px" alt="">
                                @endif
                            </div>
                        </div>
                        <div class="col-md-7">
                            <p>
                                {{ $exercise->desc }}
                            </p>
                            <ul class="ps-5">
                                @php
                                    $details = explode('&', $exercise->details);
                                @endphp
                                @foreach ($details as $item)
                                    <li>{{ $item }}</li>
                                @endforeach
                            </ul>
                            @if ($exercise->music)
                                <p class="mt-4 mb-1 p-0">Play The Music With Tranning:</p>
                                <audio class="" controls autoplay>
                                    <source src="/attachment/courses/{{ $course->id }}/{{ $exercise->music }}"
                                        type="audio/mpeg">
                                    Your browser does not support the audio element.
                                </audio>
                            @endif
                        </div>
                    </div>
                    <div class="text-center mt-4">
                        @if ($prevEx)
                            <a href="{{ route('exercises', [$course->id, $prevEx]) }}"
                                class="btn btn-outline-dark rounded-pill">التمرين السابق </a>
                        @endif
                        @if ($nextEx)
                            <a href="{{ route('exercises', [$course->id, $nextEx]) }}"
                                class="btn btn-outline-primary rounded-pill ms-2">التمرين التالي </a>
                        @endif
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="sb-widget">
                        <h2 class="sb-title">تمارين الكورس</h2>
                        <div class="classes-info">
                            <ul>
                                @foreach ($course->Exercises as $item)
                                    <li><a class="{{ $item->id != $exercise->id ? 'text-primary' : 'text-danger' }} "
                                            href="{{ route('exercises', [$course->id, $item->id]) }}"><i
                                                class="fa fa-check-circle"></i>{{ $item->title }}</a>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <div class="modal" id="startTrainingModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel"></h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div id="startTraining" style="height: 400px"
                        class="d-flex flex-column justify-content-center align-items-center">
                        <span id="roundSpan" style="font-size:32px" class="mb-3"></span>
                        <span id="startTrainingTitle" style="font-size:32px" class="mb-3"></span>
                        <span id="startTrainingSpan"
                            class="border border-3 d-flex justify-content-center align-items-center"
                            style="width: 100px;height: 100px;border-radius: 100%;font-size:40px"></span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @push('js')
        <script>
            function closeBtn() {
                document.getElementById('startTraining').style.display = 'none';
            };

            $(document).ready(function() {
                $('#startBtn').on('click', function(e) {
                    $('#startTrainingModal').modal('show');
                    $('#startTrainingTitle').text('تدريب...');
                    let round_duration = parseInt('{{ $exercise->round_duration }}');
                    let rest_duration = parseInt('{{ $exercise->rest_duration }}');
                    let rounds = '{{ $exercise->rounds }}';

                    let counter = round_duration;
                    let i = 1;
                    setInterval(function() {
                        if (i > rounds) {
                            $('#startTrainingTitle').text('النهاية...');
                            $('#roundSpan').hide();
                            $('#startTrainingSpan').text(0);
                            return;
                        } else {
                            if (counter > 0) {
                                $('#startTrainingSpan').text(counter);
                            } else {
                                if ($('#startTrainingTitle').text() == 'تدريب...') {
                                    counter = counter + rest_duration + 1;
                                    $('#startTrainingTitle').text('استراحة...');
                                } else {
                                    if (i <= rounds)
                                        i++;
                                    counter = counter + round_duration + 1;
                                    $('#startTrainingTitle').text('تدريب...');
                                }
                            }
                            counter--;
                            if (i <= rounds)
                                $('#roundSpan').text('الجولة: ' + i);

                        }
                    }, 1000); // Execute every 1 second

                });
            });
        </script>
    @endpush
@endsection
