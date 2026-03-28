@extends('admin.layout')

@section('content')
    <div class="container-fluid mb-4">

        <!-- Page Heading -->
        <h1 class="h3 mb-4 text-gray-800">الرئيسية</h1>

        <div class="card">
            <div class="card-header">
                <div class="d-flex justify-content-between align-items-center">
                    <h5 class="m-0">المدربين</h5>
                    <button class="btn btn-primary btn-sm" data-toggle="modal" data-target="#addTrainerModal">إضافة
                        جديد</button>
                </div>
            </div>
            <div class="card-body">
                <table class=" table table-bordered text-center">
                    <tr>
                        <th>#</th>
                        <th>القسم</th>
                        <th>الاسم</th>
                        <th>الايميل</th>
                        <th>الوصف</th>
                        <th>الصورة</th>
                        <th>
                        </th>
                    </tr>
                    @foreach ($trainers as $t)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $t->Section->section }}</td>
                            <td>{{ $t->name }}</td>
                            <td>{{ $t->email }}</td>
                            <td>{{ $t->desc }}</td>
                            <td><img src="/attachment/trainers/{{ $t->img }}" class="img-fluid"
                                    style="width: 50px;height:50px"></td>
                            <td>
                                <form onSubmit="if(!confirm('Confirm Delete')){return false;}"
                                    action="{{ route('admin.deleteTrainer', $t->id) }}" method="POST">
                                    @csrf
                                    <button class="btn btn-sm btn-danger p-0 px-1"><i class="fa fa-trash"></i></button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </table>
            </div>
        </div>

        <div class="card mt-4 w-50">
            <div class="card-header">
                <div class="d-flex justify-content-between align-items-center">
                    <h5 class="m-0">الأقسام</h5>
                    <button class="btn btn-primary btn-sm" data-toggle="modal" data-target="#addSectionModal">إضافة
                        جديد</button>
                </div>
            </div>
            <div class="card-body">
                <table class=" table table-bordered text-center">
                    <tr>
                        <th>#</th>
                        <th>اسم القسم</th>
                        <th></th>
                    </tr>
                    @foreach ($sections as $sec)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $sec->section }}</td>
                            <td>
                                <form onSubmit="if(!confirm('Confirm Delete')){return false;}"
                                    action="{{ route('admin.deleteSection', $sec->id) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="btn btn-sm btn-danger p-0 px-1"><i
                                            class="fa fa-trash"></i></button>
                                    <button type="button" class="btn btn-sm btn-primary p-0 px-1" data-toggle="modal"
                                        data-target="#editSectionModal{{ $sec->id }}"><i
                                            class="fa fa-edit"></i></button>
                                </form>
                            </td>
                        </tr>

                        <div class="modal" id="editSectionModal{{ $sec->id }}" tabindex="-1"
                            aria-labelledby="exampleModalLabel" aria-hidden="true">
                            <div class="modal-dialog">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title" id="exampleModalLabel">تعديل بيانات القسم</h5>
                                    </div>
                                    <form action="{{ route('admin.editSection', $sec->id) }}" method="POST">
                                        @csrf
                                        <div class="modal-body">
                                            <div class="row">
                                                <div class="col-md-12 mb-2">
                                                    <input type="text" class=" form-control" name="sec_name"
                                                        value="{{ old('sec_name', $sec->section) }}" required
                                                        placeholder="اسم القسم">
                                                </div>
                                            </div>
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
                    @endforeach
                </table>
            </div>
        </div>
    </div>


    <!-- Modal -->
    <div class="modal" id="addTrainerModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">إضافة مدرب</h5>
                </div>
                <form action="{{ route('admin.addTrainer') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-md-6 mb-2">
                                <input type="text" class=" form-control" name="name" value="{{ old('name') }}"
                                    required placeholder="الاسم">
                            </div>
                            <div class="col-md-6 mb-2">
                                <input type="email" class=" form-control" name="email" value="{{ old('email') }}"
                                    required placeholder="الايميل">
                            </div>
                            <div class="col-md-6 mb-2">
                                <input type="password" class=" form-control" name="password" required
                                    placeholder="كلمة المرور">
                            </div>
                            <div class="col-md-6 mb-2">
                                <select name="section_id" class=" form-control" required>
                                    <option value="" selected disabled>القسم</option>
                                    @foreach ($sections as $sec)
                                        <option value="{{ $sec->id }}">{{ $sec->section }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-12 mb-2">
                                <input type="text" class=" form-control" name="desc" value="{{ old('desc') }}"
                                    required placeholder="الوصف">
                            </div>
                            <div class="col-md-12 mb-2">
                                <label for="">الصورة</label>
                                <input type="file" class=" form-control" name="img" required accept="image\*">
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

    <!-- Modal -->
    <div class="modal" id="addSectionModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">إضافة قسم جديد</h5>
                </div>
                <form action="{{ route('admin.addSection') }}" method="POST">
                    @csrf
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-md-12 mb-2">
                                <input type="text" class=" form-control" name="sec_name"
                                    value="{{ old('sec_name') }}" required placeholder="اسم القسم">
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
