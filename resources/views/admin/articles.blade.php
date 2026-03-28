@extends('admin.layout')

@section('content')
    <div class="container-fluid">

        <div class="d-flex justify-content-between align-items-center mb-3">
            <h1 class="h3 m-0 text-gray-800">المقالات</h1>
            <div class="d-flex">
                <button data-toggle="modal" data-target="#AddArticle" class="btn btn-primary btn-sm">إضافة مقالة</button>
            </div>
        </div>

        <div class="row">
            @foreach ($articles as $article)
                <div class="col-md-4 mb-2">
                    <div class="card">
                        <div class="card-header">
                            {{ $article->title }}
                        </div>
                        <div class="card-body">
                            <p>{{ $article->desc }}</p>
                            <form onSubmit="if(!confirm('Confirm Delete')){return false;}"
                                action="{{ route('admin.articles') }}" method="POST">
                                @csrf
                                @method('delete')
                                <input type="hidden" value="{{ $article->id }}" name="id" id="">
                                <button type="submit" class="btn btn-sm btn-danger p-0 px-1"><i
                                        class="fa fa-trash"></i></button>
                            </form>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>


    <div class="modal" id="AddArticle" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">إضافة مقالة</h5>
                </div>
                <form action="{{ route('admin.articles') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="modal-body">
                        <div class="row align-items-center">
                            <div class="col-md-4 mb-2">
                                <select name="section_id" required class=" form-control">
                                    <option value="" disabled selected>القسم</option>
                                    @foreach (App\Models\Section::all() as $sec)
                                        <option value="{{ $sec->id }}">{{ $sec->section }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-8 mb-2">
                                <input type="text" name="title" class=" form-control" required placeholder="العنوان">
                            </div>
                            <div class="col-md-12 mb-2">
                                <input type="text" name="desc" class=" form-control" required placeholder="الوصف">
                            </div>
                            <div class="col-md-12 mb-2">
                                <textarea name="text1" class=" form-control" cols="30" rows="3" placeholder="نص 1" required></textarea>
                            </div>
                            <div class="col-md-12 mb-2">
                                <textarea name="text2" class=" form-control" cols="30" rows="1" placeholder="نص 2"></textarea>
                            </div>
                            <div class="col-md-12 mb-2">
                                <textarea name="text3" class=" form-control" cols="30" rows="1" placeholder="نص 3"></textarea>
                            </div>
                            <div class="col-md-6 mb-2">
                                <label for="">صورة اساسية</label>
                                <input type="file" accept="image\*" name="img" class=" form-control" required>
                            </div>
                            <div class="col-md-6 mb-2">
                                <label for="">صور إضافية</label>
                                <input type="file" accept="image\*" name="images[]" multiple class=" form-control"
                                    required>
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
