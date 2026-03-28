@extends('admin.layout')

@section('content')
    <div class="container-fluid">

        <div class="row align-items-center">
            <div class="col-md-5 mb-2">
                <h1 class="h3 m-0 text-gray-800">التمارين العكسية</h1>
            </div>
            <div class="col-md-7 mb-2">
                <form action="{{ route('admin.reverse_exercises') }}" method="POST">
                    @csrf
                    <div class="row align-items-center">
                        <div class="col-4">
                            <input type="text" class=" form-control" placeholder="اسم الوجبة" name="name" required>
                        </div>
                        <div class="col-5">
                            <select class="js-example-basic-multiple" style="width: 100%" name="exercises[]"
                                multiple="multiple">
                                @foreach ($exercises as $ex)
                                    <option value="{{ $ex->id }}">{{ $ex->title }} - {{ $ex->desc }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-3">
                            <button type="submit" class="btn btn-primary btn-sm">حفظ البيانات</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
        <div class="card mt-4 shadow">
            <div class="card-body">
                <table class=" table table-striped table-bordered text-center">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>الوجبة</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($foods as $m)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $m->name }}</td>
                                <td>
                                    <form onSubmit="if(!confirm('Confirm Delete')){return false;}"
                                        action="{{ route('admin.reverse_exercises') }}" method="POST">
                                        @csrf
                                        @method('delete')
                                        <input type="hidden" value="{{ $m->id }}" name="id" id="">
                                        <button type="submit" class="btn btn-sm btn-danger p-0 px-1"><i
                                                class="fa fa-trash"></i></button>
                                        <button type="button" class="btn btn-sm btn-primary p-0 px-1" data-toggle="modal"
                                            data-target="#infoModal{{ $m->id }}"><i class="fa fa-eye"></i></button>
                                    </form>
                                </td>
                            </tr>
                            <div class="modal" id="infoModal{{ $m->id }}" tabindex="-1"
                                aria-labelledby="exampleModalLabel" aria-hidden="true">
                                <div class="modal-dialog modal-lg">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title" id="exampleModalLabel">{{ $m->name }} - تمارين
                                                عكسية
                                            </h5>
                                        </div>
                                        <div class="modal-body">
                                            <div class="">
                                                @foreach ($m->Exercises as $ex)
                                                    <div class="d-flex justify-content-between mb-2 w-100">
                                                        <span>{{ $ex->Exercise->title }}</span>
                                                        <span class="mx-2">{{ $ex->Exercise->desc }}</span>
                                                        <span>
                                                            <form onSubmit="if(!confirm('Confirm Delete')){return false;}"
                                                                action="{{ route('admin.deleteReverseExercise', $ex->id) }}"
                                                                method="POST">
                                                                @csrf
                                                                <button class="btn btn-sm btn-danger p-0 px-1"><i
                                                                        class="fa fa-trash"></i></button>
                                                            </form>
                                                        </span>
                                                    </div>
                                                @endforeach
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @empty
                            <tr>
                                <td colspan="5">لا يوجد بيانات..</td>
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
