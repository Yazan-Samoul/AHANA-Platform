@extends('admin.layout')

@section('content')
    <div class="container-fluid">

        <div class="d-flex justify-content-between align-items-center">
            <h1 class="h3 m-0 text-gray-800">الوجبات</h1>
            <div class="d-flex">
                <button data-toggle="modal" data-target="#AddScale" class="btn btn-primary btn-sm">إضافة عنصر وجبة</button>
            </div>
        </div>
        <div class="card mt-4 shadow">
            <div class="card-body">
                <table class=" table table-striped table-bordered text-center">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>الاسم</th>
                            <th>الوصف</th>
                            <th>عنصر رئيسي</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($meals as $m)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $m->name }}</td>
                                <td>{{ $m->desc }}</td>
                                <td class={{ $m->main ? 'text-success' : 'text-danger' }}>
                                    {{ $m->main ? 'نعم' : 'لا' }}
                                </td>
                                <td>
                                    <form onSubmit="if(!confirm('Confirm Delete')){return false;}"
                                        action="{{ route('admin.meals.delete', $m->id) }}" method="POST">
                                        @csrf
                                        <button type="submit" class="btn btn-sm btn-danger p-0 px-1"><i
                                                class="fa fa-trash"></i></button>
                                        <button type="button" class="btn btn-sm btn-primary p-0 px-1" data-toggle="modal"
                                            data-target="#infoModal{{ $m->id }}"><i class="fa fa-eye"></i></button>
                                    </form>
                                </td>
                            </tr>
                            <div class="modal" id="infoModal{{ $m->id }}" tabindex="-1"
                                aria-labelledby="exampleModalLabel" aria-hidden="true">
                                <div class="modal-dialog">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title" id="exampleModalLabel">{{ $m->name }}</h5>
                                        </div>
                                        <div class="modal-body">
                                            <div class="w-50">
                                                <div class="d-flex justify-content-between">
                                                    <span><b>المقياس</b></span>
                                                    <span class="mr-n5"><b>الكمية لكل 100 غرام</b></span>
                                                </div>
                                                @foreach ($m->Scales as $ms)
                                                    <div class="d-flex justify-content-between">
                                                        <span>{{ $ms->Scale->name }}</span>
                                                        <span>{{ $ms->ammount }}</span>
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


    <div class="modal" id="AddScale" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">إضافة عنصر وجبة جديد</h5>
                </div>
                <form action="{{ route('admin.meals.add') }}" method="POST">
                    @csrf
                    <div class="modal-body">
                        <div class="row align-items-center">
                            <div class="col-md-9 mb-2">
                                <input type="text" name="name" class=" form-control" required placeholder="الاسم">
                            </div>
                            <div class="col-md-3 mb-2">
                                <input type="checkbox" value="1" name="main" id="mainMeal">
                                <label for="mainMeal">رئيسي</label>
                            </div>
                            <div class="col-md-12 mb-2">
                                <input type="text" name="desc" class=" form-control" required placeholder="الوصف">
                            </div>
                        </div>
                        <div class="row targetDiv" id="div0">
                            <div class="col-md-12">
                                <div id="group1" class="fvrduplicate">
                                    <div class="row align-items-center entry ">
                                        <div class="col-md-5 mb-2">
                                            <div class="form-group">
                                                <select class="form-control" name="scale_id[]" required>
                                                    <option value="" selected disabled>المقياس</option>
                                                    @foreach ($scales as $sc)
                                                        <option value="{{ $sc->id }}">{{ $sc->name }}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-md-6 mb-2">
                                            <div class="form-group">
                                                <input type="number" min="0" class="form-control" name="ammount[]"
                                                    placeholder="الكمية لكل 100 غرام" required>
                                            </div>
                                        </div>
                                        <div class="col-md-1 mb-2">
                                            <button type="button" class="btn btn-success btn-sm btn-add">
                                                <i class="fa fa-plus" aria-hidden="true"></i>
                                            </button>
                                        </div>
                                    </div>
                                </div>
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
        <script>
            $(function() {
                $(document).on('click', '.btn-add', function(e) {
                    e.preventDefault();
                    var controlForm = $(this).closest('.fvrduplicate'),
                        currentEntry = $(this).parents('.entry:first'),
                        newEntry = $(currentEntry.clone()).appendTo(controlForm);
                    newEntry.find('input').val('');
                    newEntry.find('textarea').val('');
                    controlForm.find('.entry:not(:last) .btn-add')
                        .removeClass('btn-add').addClass('btn-remove')
                        .removeClass('btn-success').addClass('btn-danger')
                        .html('<i class="fa fa-minus" aria-hidden="true"></i>');
                }).on('click', '.btn-remove', function(e) {
                    $(this).closest('.entry').remove();
                    return false;
                });
            });
        </script>
    @endpush
@endsection
