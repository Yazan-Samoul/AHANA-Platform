@extends('admin.layout')

@section('content')
    <div class="container-fluid">

        <div class="d-flex justify-content-between align-items-center">
            <h1 class="h3 m-0 text-gray-800">الكورسات</h1>
            <a href="{{ route('admin.course.create') }}" class="btn btn-primary btn-sm">إضافة كورس</a>
        </div>

        <div class="card mt-4 shadow">
            <div class="card-body">
                <table class=" table table-striped table-bordered text-center">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>القسم</th>
                            <th>عنوان الكورس</th>
                            <th>المستوى</th>
                            <th>خاص</th>
                            <th>المدرب</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($courses as $course)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $course->Section->section }}</td>
                                <td>{{ $course->name }}</td>
                                <td>{{ $course->level }}</td>
                                <td class={{ $course->special ? 'text-success' : 'text-danger' }}>
                                    {{ $course->special ? 'نعم' : 'لا' }}
                                </td>
                                <td>{{ $course->Trainer->name }}</td>
                                <td>
                                    <form onSubmit="if(!confirm('Confirm Delete')){return false;}"
                                        action="{{ route('admin.course.delete', $course->id) }}" method="POST">
                                        @csrf
                                        <button type="submit" class="btn btn-sm btn-danger p-0 px-1"><i
                                                class="fa fa-trash"></i></button>
                                        <button type="button" class="btn btn-sm btn-primary p-0 px-1" data-toggle="modal"
                                            data-target="#infoModal{{ $course->id }}"><i class="fa fa-eye"></i></button>
                                        <button type="button" class="btn btn-sm btn-dark p-0 px-1" data-toggle="modal"
                                            data-target="#editModal{{ $course->id }}"><i class="fa fa-edit"></i></button>
                                    </form>
                                </td>
                            </tr>

                            <!-- Modal -->
                            <div class="modal" id="editModal{{ $course->id }}" tabindex="-1"
                                aria-labelledby="exampleModalLabel" aria-hidden="true">
                                <div class="modal-dialog">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title" id="exampleModalLabel">{{ $course->name }} تعديل
                                                الكلمات المفتاحية</h5>
                                        </div>
                                        <form action="{{ route('admin.edit_course', $course->id) }}" method="POST">
                                            @csrf
                                            <div class="modal-body">
                                                @php
                                                    $keywords = json_decode($course->keywords) ?? [];
                                                @endphp
                                                <select name="keywords[]" required class="js-example-basic-multiple"
                                                    style="width: 100%" multiple="multiple">
                                                    @foreach (App\Models\Keyword::all() as $k)
                                                        <option value="{{ $k->key }}"
                                                            @if (in_array($k->key, $keywords)) selected @endif>
                                                            {{ $k->key }}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-secondary"
                                                    data-dismiss="modal">إغلاق</button>
                                                <button type="submit" class="btn btn-primary">حفظ البيانات</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                            <div class="modal" id="infoModal{{ $course->id }}" tabindex="-1"
                                aria-labelledby="exampleModalLabel" aria-hidden="true">
                                <div class="modal-dialog modal-xl">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title" id="exampleModalLabel">{{ $course->name }} تفاصيل كورس
                                            </h5>

                                        </div>
                                        <div class="modal-body">
                                            <div class="row align-items-center">
                                                <div class="col-md-9 mb-2">
                                                    الوصف:
                                                    <textarea class=" form-control" disabled>{{ $course->desc }}</textarea>
                                                </div>
                                                <div class="col-md-3 mb-2">
                                                    صورة الغلاف:
                                                    <img src="/attachment/courses/{{ $course->id }}/{{ $course->cover }}"
                                                        class=" img-fluid" style="max-height: 150px">
                                                </div>
                                                <div class="col-md-6 mb-2">
                                                    نص 1:
                                                    <textarea class=" form-control" disabled>{{ $course->Details->text1 }}</textarea>
                                                </div>
                                                <div class="col-md-6 mb-2">
                                                    نص 2:
                                                    <textarea class=" form-control" disabled>{{ $course->Details->text2 ?? 'none' }}</textarea>
                                                </div>
                                                <div class="col-md-6 mb-2 card p-3">
                                                    الميزات:
                                                    @php
                                                        $features = [];
                                                        $features = explode('&', $course->Details->features);
                                                    @endphp
                                                    <ul>
                                                        @foreach ($features as $f)
                                                            <li>{{ $f }}</li>
                                                        @endforeach
                                                    </ul>
                                                </div>
                                                <div class="col-md-6 mb-2">
                                                    صورة إضافية:
                                                    <img src="/attachment/courses/{{ $course->id }}/{{ $course->Details->img }}"
                                                        class=" img-fluid" style="max-height: 150px">
                                                </div>
                                            </div>
                                            <hr>
                                            <h4>التمارين:</h4>
                                            @foreach ($course->Exercises as $ex)
                                                <div class="row align-items-center">
                                                    <div class="col-md-4 d-flex align-items-center mb-2">
                                                        <span class="bold">{{ $loop->iteration }} .</span>
                                                        <input type="text" disabled class="ml-2 w-75 form-control"
                                                            value="العنوان: {{ $ex->title }}">
                                                    </div>
                                                    <div class="col-md-4 mb-2">
                                                        <input type="text" disabled class="ml-2 w-75 form-control"
                                                            value="الوصف: {{ $ex->desc }}">
                                                    </div>
                                                    <div class="col-md-4 mb-2 card p-3">
                                                        التفاصيل:
                                                        @php
                                                            $details = [];
                                                            $details = explode('&', $ex->details);
                                                        @endphp
                                                        <ul>
                                                            @foreach ($details as $d)
                                                                <li>{{ $d }}</li>
                                                            @endforeach
                                                        </ul>
                                                    </div>
                                                    <div class="col-md-12 mb-2">
                                                        <input type="text" disabled class="form-control"
                                                            value="عدد الجولات: {{ $ex->rounds }}, مدة الجولة: {{ $ex->round_duration }}, مدة الاستراحة: {{ $ex->rest_duration }}">
                                                    </div>
                                                    <div class="col-md-4 mb-2">
                                                        <img src="/attachment/courses/{{ $course->id }}/{{ $ex->img1 }}"
                                                            class=" img-fluid" style="max-height: 150px">
                                                    </div>
                                                    <div class="col-md-4 mb-2">
                                                        <img src="/attachment/courses/{{ $course->id }}/{{ $ex->img2 }}"
                                                            class=" img-fluid" style="max-height: 150px">
                                                    </div>
                                                    <div class="col-md-4 mb-2">
                                                        <audio class="" controls autoplay>
                                                            <source
                                                                src="/attachment/courses/{{ $course->id }}/{{ $ex->music }}"
                                                                type="audio/mpeg">
                                                            Your browser does not support the audio element.
                                                        </audio>
                                                    </div>
                                                </div>
                                                <hr>
                                            @endforeach
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary"
                                                data-dismiss="modal">إغلاق</button>
                                        </div>
                                    </div>
                                </div>
                            </div>

                        @empty
                            <tr>
                                <td colspan="7">لا يوجد بيانات</td>
                            </tr>
                        @endforelse
                    </tbody>

                </table>
            </div>
        </div>

    </div>
    @push('js')
        <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
        <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
        <script>
            $(document).ready(function() {
                $('.js-example-basic-multiple').select2();
            });
        </script>
    @endpush
@endsection
