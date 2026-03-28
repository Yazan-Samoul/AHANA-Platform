@extends('admin.layout')

@section('content')
    <div class="container-fluid">

        <div class="d-flex justify-content-between align-items-center">
            <h1 class="h3 m-0 text-gray-800">الاستبيانات</h1>
            <div class="d-flex">
                <button data-toggle="modal" data-target="#AddQs" class="btn btn-primary btn-sm">إضافة سؤال</button>
                <button data-toggle="modal" data-target="#AddKeyword" class="btn btn-outline-primary btn-sm ml-2">إضافة كلمة
                    مفتاحية</button>
            </div>
        </div>

        <div class="card mt-4 shadow">
            <div class="card-body">
                <table class=" table table-striped table-bordered text-center">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>عنوان السؤال</th>
                            <th>اسم الؤال</th>
                            <th>كلمات مفتاحية</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($questions as $q)
                            @php
                                $answers = json_decode($q->answers);
                            @endphp
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $q->question }}</td>
                                <td>{{ $q->name }}</td>
                                <td>
                                    @foreach ($answers as $item)
                                        {{ ' ' . $item . ' ' }}
                                    @endforeach
                                </td>
                                <td>
                                    <form onSubmit="if(!confirm('Confirm Delete')){return false;}"
                                        action="{{ route('admin.Surveys.deleteQs', $q->id) }}" method="POST">
                                        @csrf
                                        <button type="submit" class="btn btn-sm btn-danger p-0 px-1"><i
                                                class="fa fa-trash"></i></button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7">لا يوجد بيانات..</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

    </div>

    <div class="modal" id="AddQs" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">إضافة سؤال</h5>
                </div>
                <form action="{{ route('admin.Surveys.addQs') }}" method="POST">
                    @csrf
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-md-12 mb-2">
                                <input type="text" name="question" class="form-control" required placeholder="السؤال">
                            </div>
                            <div class="col-md-12 mb-2">
                                <input type="text" name="name" class="form-control" required placeholder="اسم السؤال">
                            </div>
                            <div class="col-md-12 mb-2">
                                <label for="">الكلمات المفتاحية:</label>
                                <select name="answers[]" required class="js-example-basic-multiple" style="width: 100%"
                                    multiple="multiple">
                                    @foreach (App\Models\Keyword::all() as $k)
                                        <option value="{{ $k->key }}">{{ $k->key }}</option>
                                    @endforeach
                                </select>
                            </div>
                            {{-- <div class="col-md-6 mb-2">
                                <select name="answer_type" required class=" form-control" id="">
                                    <option value="choose">choose</option>
                                    <option value="text">text</option>
                                </select>
                            </div> --}}
                            {{-- <div class="col-md-12 mb-2">
                                <input type="text" name="answers" class=" form-control" placeholder="answers..">
                            </div>
                            <div class="col-md-12 mb-2">
                                <input type="text" name="true_answer" class=" form-control" placeholder="true answer..">
                            </div> --}}
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">إغلاق</button>
                        <button type="submit" class="btn btn-primary">حفظ البيانات</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="modal" id="AddKeyword" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">إضافة كلمة مفتاحية</h5>
                </div>
                <form action="{{ route('admin.Surveys.addKeyword') }}" method="POST">
                    @csrf
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-md-12 mb-2">
                                <input type="text" name="key" class=" form-control" required placeholder="الكلمة">
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">إغلاق</button>
                        <button type="submit" class="btn btn-primary">حفظ البيانات</button>
                    </div>
                </form>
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
