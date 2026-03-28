@extends('admin.layout')

@section('content')
    <div class="container-fluid">

        <!-- Page Heading -->
        <h1 class="h3 mb-4 text-gray-800">إضافة كورس جديد</h1>

        <form id="addCourse" action="{{ route('admin.course.create') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="card shadow p-4">
                <div class="row align-items-center">
                    <div class="col-md-3 mb-2">
                        <label for="">القسم</label>
                        <select name="section_id" class=" form-control" required>
                            @foreach (App\Models\Section::all() as $sec)
                                <option value="{{ $sec->id }}">{{ $sec->section }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-4 mb-2">
                        <x-form.input label='العنوان' required name='name' />
                    </div>
                    <div class="col-md-3 mb-2">
                        <label for="">المستوى</label>
                        <select name="level" class=" form-control" required>
                            <option value="beginner">مبتدئ</option>
                            <option value="medium">متوسط</option>
                            <option value="advanced">متقدم</option>
                        </select>
                    </div>
                    <div class="col-md-2 mb-2 pt-5">
                        <input type="checkbox" value="1" class=" form-check-inline" id="special" name="special">
                        <label for="special">خاص</label>
                    </div>

                    <div class="col-md-4 mb-2">
                        <label for="">المدرب</label>
                        <select name="trainer_id" class=" form-control" required>
                            @foreach (App\Models\Trainer::all() as $t)
                                <option value="{{ $t->id }}">{{ $t->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-3 mb-2">
                        <x-form.input label='عدد ايام التدريب في الاسبوع' type="number" min="1" max="7"
                            required name='days_per_week' />
                    </div>
                    <div class="col-md-3 mb-2">
                        <x-form.input label='السعر' type="number" min="0" required name='price' />
                    </div>
                    <div class="col-md-2 mb-2">
                        <x-form.input label='صورة الغلاف' type="file" required name='cover' accept="image\*" />
                    </div>
                    <div class="col-md-12 mb-2">
                        <x-form.input label='الوصف' required name='desc' />
                    </div>

                    @php
                        $keywords = DB::table('keywords')->pluck('key');
                    @endphp

                    <div class="row targetDiv" id="div1">
                        <div class="col-md-12">
                            <div id="group2" class="fvrduplicate">
                                <div class="d-flex justify-content-between align-items-center entry mb-1"
                                    style="width: 100%">
                                    <div>
                                        <select name="keywords[]" class="form-control" required>
                                            <option value="" selected disabled>كلمات مفتاحية</option>
                                            @foreach ($keywords as $k)
                                                <option value="{{ $k }}">{{ $k }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="ml-5">
                                        <button type="button" class="btn btn-success btn-sm btn2-add">
                                            <i class="fa fa-plus" aria-hidden="true"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
            </div>

            <div class="card shadow mt-4 p-4">
                <h5>تفاصيل الكورس:</h5>
                <div class="row align-items-center">
                    <div class="col-md-12 mb-2">
                        <textarea name="text1" placeholder="نص 1..." class=" form-control" cols="30" rows="2" required></textarea>
                    </div>
                    <div class="col-md-12 mb-2">
                        <textarea name="text2" placeholder="نص 2 (اختياري)..." class=" form-control" cols="30" rows="2"></textarea>
                    </div>
                    <div class="col-md-12 mb-2">
                        <textarea name="features" placeholder="الميزات (افصل بينها بعلامة &)..." class=" form-control" cols="30"
                            rows="2" required></textarea>
                    </div>
                    <div class="col-md-4 mb-2">
                        <x-form.input label='صورة إضافية' type="file" name='img2' />
                    </div>
                </div>
            </div>

            <div class="card shadow mt-4 p-4">
                <h5>تمارين الكورس:</h5>
                <div class="row targetDiv" id="div0">
                    <div class="col-md-12">
                        <div id="group1" class="fvrduplicate">
                            <div class="row align-items-center entry pt-4">
                                <div class="col-md-3 mb-2">
                                    <div class="form-group">
                                        <input class="form-control" name="ex_title[]" type="text"
                                            placeholder="العنوان" required>
                                    </div>
                                </div>
                                <div class="col-md-9 mb-2">
                                    <div class="form-group">
                                        <input class="form-control" name="ex_desc[]" type="text" placeholder="الوصف"
                                            required>
                                    </div>
                                </div>
                                <div class="col-md-12 mb-2">
                                    <div class="form-group">
                                        <input class="form-control" name="ex_details[]" type="text"
                                            placeholder="التفاصيل (افصل بينها بعلامة &)" required>
                                    </div>
                                </div>
                                <div class="col-md-4 mb-2">
                                    <div class="form-group">
                                        <input name="rounds[]" class="form-control" type="number" min="1"
                                            max="6" required placeholder="عدد الجولات">
                                    </div>
                                </div>
                                <div class="col-md-4 mb-2">
                                    <div class="form-group">
                                        <input name="round_duration[]" class="form-control" type="number"
                                            min="10" max="600" required placeholder="مدة الجولة (ثانية)">
                                    </div>
                                </div>
                                <div class="col-md-4 mb-2">
                                    <div class="form-group">
                                        <input name="rest_duration[]" class="form-control" type="number" min="10"
                                            max="600" required placeholder="مدة الاستراحة (ثانية)">
                                    </div>
                                </div>
                                <div class="col-md-4 mb-2">
                                    <div class="form-group">
                                        <label for="">صورة 1</label>
                                        <input name="ex_img1[]" type="file" accept="image\*" required>
                                    </div>
                                </div>
                                <div class="col-md-4 mb-2">
                                    <div class="form-group">
                                        <label for="">صورة 2 (اختياري)</label>
                                        <input name="ex_img2[]" type="file" accept="image\*">
                                    </div>
                                </div>
                                <div class="col-md-4 mb-2">
                                    <div class="form-group">
                                        <label for="">موسيقا (اختياري)</label>
                                        <input name="ex_music[]" type="file">
                                    </div>
                                </div>
                                <div class="col-12 border-bottom border-danger pb-2 text-center">
                                    <div class="form-group">
                                        <label>&nbsp;</label>
                                        <button type="button" class="btn btn-success btn-sm btn-add">
                                            <i class="fa fa-plus" aria-hidden="true"></i> إضافة تمرين
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="my-4 text-center">
                <button type="submit" class="btn btn-primary btn-lg">حفظ البيانات</button>
            </div>
        </form>

    </div>

    @push('js')
        <script>
            $(function() {
                $(document).on('click', '.btn2-add', function(e) {
                    e.preventDefault();
                    var controlForm = $(this).closest('.fvrduplicate'),
                        currentEntry = $(this).parents('.entry:first'),
                        newEntry = $(currentEntry.clone()).appendTo(controlForm);
                    newEntry.find('input').val('');
                    newEntry.find('textarea').val('');
                    controlForm.find('.entry:not(:last) .btn2-add')
                        .removeClass('btn2-add').addClass('btn2-remove')
                        .removeClass('btn-success').addClass('btn-danger')
                        .html('<i class="fa fa-minus" aria-hidden="true"></i>');
                }).on('click', '.btn2-remove', function(e) {
                    $(this).closest('.entry').remove();
                    return false;
                });
            });
        </script>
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
                        .html('<i class="fa fa-minus" aria-hidden="true"></i> حذف التمرين');
                }).on('click', '.btn-remove', function(e) {
                    $(this).closest('.entry').remove();
                    return false;
                });
            });
        </script>

        <script>
            $(document).ready(function() {
                $('#addCourse').on('submit', function(e) {
                    e.preventDefault();

                    let formData = new FormData(this);

                    Swal.fire({
                        html: '<h5>Loading...</h5>',
                        cancelButtonText: `
                            <i class="fa fa-thumbs-down"></i>
                        `,
                    });

                    $.ajax({
                        url: "{{ route('admin.course.create') }}",
                        type: "POST",
                        data: formData,
                        contentType: false,
                        processData: false,
                        success: function(response) {
                            Swal.fire({
                                icon: 'success',
                                text: 'Added Success',
                                timer: 1500,
                                showConfirmButton: false
                            });
                            $('#addCourse')[0].reset();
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
                });
            });
        </script>
    @endpush
@endsection
