@extends('admin.layout')

@section('content')
    <div class="container-fluid">

        <div class="d-flex justify-content-between align-items-center">
            <h1 class="h3 m-0 text-gray-800">الأنظمة الغذائية</h1>
            <div class="d-flex">
                <button data-toggle="modal" data-target="#AddDiet" class="btn btn-primary btn-sm">إضافة نظام</button>
                <button data-toggle="modal" data-target="#AddType" class="btn btn-outline-primary btn-sm ml-2">إضافة
                    نوع</button>
            </div>
        </div>
        <div class="card mt-4 shadow">
            <div class="card-body">
                <table class=" table table-striped table-bordered text-center">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>النوع</th>
                            <th>العنوان</th>
                            <th>الوصف</th>
                            <th>الصورة</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($diets as $diet)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $diet->Type->type . ' - ' . $diet->Type->food_type }}</td>
                                <td>{{ $diet->title }}</td>
                                <td>{{ $diet->desc }}</td>
                                <td>
                                    <img src="/attachment/diets/{{ $diet->img }}" width="50" height="50"
                                        alt="">
                                </td>
                                <td>
                                    <form onSubmit="if(!confirm('Confirm Delete')){return false;}"
                                        action="{{ route('admin.diets.delete', $diet->id) }}" method="POST">
                                        @csrf
                                        <button type="submit" class="btn btn-sm btn-danger p-0 px-1"><i
                                                class="fa fa-trash"></i></button>
                                        <button type="button" class="btn btn-sm btn-primary p-0 px-1" data-toggle="modal"
                                            data-target="#infoModal{{ $diet->id }}"><i class="fa fa-eye"></i></button>
                                    </form>
                                </td>
                            </tr>
                            <div class="modal" id="infoModal{{ $diet->id }}" tabindex="-1"
                                aria-labelledby="exampleModalLabel" aria-hidden="true">
                                <div class="modal-dialog">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title" id="exampleModalLabel">{{ $diet->title }}</h5>
                                        </div>
                                        <div class="modal-body">
                                            <p>التفاصيل:</p>
                                            {{ $diet->details }}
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
                                <td colspan="6">لا يوجد بيانات</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>


    <div class="modal" id="AddType" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">إضافة نوع</h5>
                </div>
                <form action="{{ route('admin.diets.addType') }}" method="POST">
                    @csrf
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-md-12 mb-2">
                                <input type="text" name="type" class=" form-control" required
                                    placeholder="نوع النظام">
                            </div>
                            <div class="col-md-12 mb-2">
                                <input type="text" name="food_type" class=" form-control" required
                                    placeholder="نمط النظام">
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
    <div class="modal" id="AddDiet" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">إضافة نظام غذائي</h5>
                </div>
                <form action="{{ route('admin.diets.add') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-md-6 mb-2">
                                <select name="type_id" class=" form-control" required>
                                    <option value="" selected disabled>النوع</option>
                                    @foreach ($types as $type)
                                        <option value="{{ $type->id }}">{{ $type->type }} - {{ $type->food_type }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-6 mb-2">
                                <input type="text" name="title" class=" form-control" required placeholder="العنوان">
                            </div>
                            <div class="col-md-12 mb-2">
                                <input type="text" name="desc" class=" form-control" required placeholder="الوصف">
                            </div>
                            <div class="col-md-12 mb-2">
                                <textarea name="details" class=" form-control" rows="3" placeholder="التفاصيل"></textarea>
                            </div>
                            <div class="col-md-6 mb-2">
                                <input type="file" name="img" class=" form-control" required accept="image\*">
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
@endsection
