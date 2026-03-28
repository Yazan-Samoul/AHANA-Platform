@extends('admin.layout')

@section('content')
    <div class="container-fluid">

        <div class="d-flex justify-content-between align-items-center">
            <h1 class="h3 m-0 text-gray-800">المقاييس الغذائية</h1>
            <div class="d-flex">
                <button data-toggle="modal" data-target="#AddScale" class="btn btn-primary btn-sm">إضافة جديد</button>
            </div>
        </div>
        <div class="card mt-4 shadow">
            <div class="card-body">
                <table class=" table table-striped table-bordered text-center">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>الاسم</th>
                            <th>الكمية لكل كغ</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($scales as $s)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $s->name }}</td>
                                <td>{{ $s->ammount }}</td>
                                <td>
                                    <form onSubmit="if(!confirm('Confirm Delete')){return false;}"
                                        action="{{ route('admin.scales.delete', $s->id) }}" method="POST">
                                        @csrf
                                        <button type="submit" class="btn btn-sm btn-danger p-0 px-1"><i
                                                class="fa fa-trash"></i></button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4">لا يوجد بيانات</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>


    <div class="modal" id="AddScale" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">إضافة مقياس جديد</h5>
                </div>
                <form action="{{ route('admin.scales.add') }}" method="POST">
                    @csrf
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-md-12 mb-2">
                                <input type="text" name="name" class=" form-control" required placeholder="الاسم">
                            </div>
                            <div class="col-md-12 mb-2">
                                <input type="text" name="ammount" class=" form-control" required
                                    placeholder="الكمية لكل كغ">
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
