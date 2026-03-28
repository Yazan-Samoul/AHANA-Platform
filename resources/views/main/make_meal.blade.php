@extends('main.layouts.main', ['page' => 'sections', 'title' => 'LHBS | اصنع وجبتك'])

@section('content')
    <section class="page-top-section set-bg" data-setbg="/main/img/page-top-bg.jpg">
        <div class="container">
            <div class="row">
                <div class="col-lg-7 m-auto text-white">
                    <h2>اصنع وجبتك الخاصة</h2>
                    <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore
                        et dolore magna aliqua.</p>
                </div>
            </div>
        </div>
    </section>

    <section class="spad overflow-hidden py-5">
        <div class="container">
            <ul class="nav nav-pills mb-3" id="pills-tab" role="tablist">
                <li class="nav-item me-2" role="presentation">
                    <button class="site-btn sb-gradient active" id="pills-all-tab" data-bs-toggle="pill"
                        data-bs-target="#pills-all" type="button" role="tab" aria-controls="pills-all"
                        aria-selected="true">الوجبات</button>
                </li>
                <li class="nav-item me-2" role="presentation">
                    <button class="site-btn sb-gradient" id="add-meal-tab" data-bs-toggle="pill" data-bs-target="#add-meal"
                        type="button" role="tab" aria-controls="add-meal" aria-selected="true">وجبة جديدة</button>
                </li>
            </ul>

            <div class="tab-content" id="pills-tabContent">
                <div class="tab-pane fade show active" id="pills-all" role="tabpanel" aria-labelledby="pills-all-tab">
                    <div class="row align-items-center">
                        @forelse ($cus_meals as $item)
                            <div class="col-md-6">
                                <div class="card shadow">
                                    <div class="card-body row align-items-center">
                                        <div class="col-4">
                                            <a href="" data-bs-toggle="modal"
                                                data-bs-target="#infoModal{{ $item->id }}" class="">
                                                <h5>{{ $item->title }}</h5>
                                            </a>
                                            <h6 class="my-3">{{ $item->public ? 'Public' : 'Private' }}</h6>
                                            <p>{{ $item->desc }}</p>
                                        </div>
                                        <div class="col-4">
                                            <img src="/attachment/meals/{{ $item->img ?? '1.jpg' }}" class=" img-fluid"
                                                alt="">
                                        </div>
                                        <div class="col-4">
                                            {{-- <p class="text-center"><b>Compared to a regular meal</b></p> --}}
                                            <div class="">
                                                @php
                                                    $meal_scales = [];
                                                    foreach ($item->Content as $key => $content) {
                                                        foreach ($content->Item->Scales as $scale) {
                                                            $meal_scales[$scale->Scale->name] =
                                                                ($meal_scales[$scale->Scale->name] ?? 0) +
                                                                ($scale->ammount * $content->ammount) / 100;
                                                        }
                                                    }
                                                @endphp
                                                @foreach ($meal_scales as $key => $val)
                                                    <div class="single-progress-item p-2">
                                                        <p>{{ $key }}</p>
                                                        <div class="progress-bar-style" dir="ltr"
                                                            data-progress="{{ $val }}" data-bgcolor="#f76d63">
                                                        </div>
                                                    </div>
                                                @endforeach
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>


                            <!-- Modal -->
                            <div class="modal fade" id="infoModal{{ $item->id }}" tabindex="-1"
                                aria-labelledby="exampleModalLabel" aria-hidden="true">
                                <div class="modal-dialog">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title" id="exampleModalLabel">{{ $item->title }}</h5>
                                        </div>
                                        <div class="modal-body">
                                            <ul class="ps-4">
                                                @foreach ($item->Content as $val)
                                                    <li>{{ $val->Item->name }} ({{ $val->Item->desc }}) :
                                                        {{ $val->ammount }} غرام</li>
                                                @endforeach
                                            </ul>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary"
                                                data-bs-dismiss="modal">إغلاق</button>
                                            @if ($item->cus_id == Auth::id())
                                                <form action="{{ route('deleteCustomerMeal', $item->id) }}" method="POST">
                                                    @csrf
                                                    @method('delete')
                                                    <button class="btn btn-danger">حذف الوجبة</button>
                                                </form>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @empty
                            <h4>لا يوجد بيانات...</h4>
                        @endforelse
                    </div>
                </div>

                <div class="tab-pane fade " id="add-meal" role="tabpanel" aria-labelledby="add-meal-tab">
                    <form action="{{ route('addCustomerMeal') }}" method="POST" class="singup-form" id="addMealForm"
                        enctype="multipart/form-data">
                        <div class="row align-items-center">
                            <div class="card shadow-sm mt-4 p-4 col-md-9">
                                @csrf
                                <input type="hidden" name="meal_id">
                                <div class="card-body row">
                                    <div class="col-md-12 row mb-3 ">
                                        <div class="col-8">
                                            <input type="text" name="title" required placeholder="العنوان...">
                                        </div>
                                        <div class="col-4 d-flex justify-content-between align-items-center">
                                            <input type="radio" style="height: fit-content" class=" form-check"
                                                name="public" id="public" value="1">
                                            <label for="public">عامة</label>
                                            <input type="radio" style="height: fit-content" class=" form-check"
                                                name="public" id="private" value="0" checked>
                                            <label for="private">خاصة</label>
                                        </div>
                                        <div class="col-9">
                                            <select name="main_meal" class="circle-select w-100" required>
                                                <option value="" disabled selected>الوجبة الرئيسية</option>
                                                @foreach ($meal_items->where('main', 1) as $item)
                                                    <option value="{{ $item->id }}">{{ $item->name }}
                                                        ({{ $item->desc }})
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="col-3">
                                            <input type="number" min="1" name="main_ammount"
                                                placeholder="الكمية (غرام)" required>
                                        </div>
                                    </div>
                                    <p>محتويات الوجبة</p>
                                    <div class="form-group w-100" id="template">
                                        <div class="row w-100 align-items-center">
                                            <div class="col-5">
                                                <select name="meals[]" class=" form-select w-100 mb-3" required>
                                                    <option value="" disabled selected>العناصر</option>
                                                    @foreach ($meal_items->where('main', 0) as $item)
                                                        <option value="{{ $item->id }}">{{ $item->name }}
                                                            ({{ $item->desc }})
                                                        </option>
                                                    @endforeach
                                                </select>
                                            </div>
                                            <div class="col-5">
                                                <input type="number" min="1" name="ammount[]"
                                                    placeholder="الكمية (غرام)" required>
                                            </div>
                                            <div class="col-2">
                                                <button type="button"
                                                    class="btn btn-danger btn-sm ms-2 mb-3 remove-btn"><i
                                                        class="fa fa-trash"></i></button>
                                            </div>
                                        </div>
                                    </div>

                                    <div id="repeater-container">
                                    </div>
                                    <div class="mb-3 text-center">
                                        <button type="button" class="btn btn-sm btn-light" id="add-btn"><i
                                                class="fa fa-plus-square"></i> المزيد</button>
                                    </div>
                                    <div class="col-md-12 text-center">
                                        <textarea placeholder="الملاحظات" name="desc"></textarea>
                                        <div class="text-start">
                                            <label for="">إضافة صورة</label>
                                            <input type="file" accept="image/*" name="img">
                                        </div>
                                        <button type="submit" id="addMealBtn" class="site-btn sb-gradient">حفظ
                                            البيانات</button>
                                        <button type="submit" id="updateMealBtn" class="site-btn btn-dark"
                                            style="display: none">تحديث البيانات</button>
                                    </div>
                                </div>
                            </div>
                            <div class=" mt-4 p-4 col-md-3">
                                <div>
                                    <ul id="mealScales">
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </form>


                    @push('js')
                        <script>
                            $(document).ready(function() {

                                $('#addMealForm').on('submit', function(e) {
                                    e.preventDefault();
                                    let formData = new FormData(this);
                                    Swal.fire({
                                        html: '<h5>جار التحميل...</h5>',
                                        showConfirmButton: false
                                    });

                                    $.ajax({
                                        url: "{{ route('addCustomerMeal') }}",
                                        type: "POST",
                                        data: formData,
                                        contentType: false,
                                        processData: false,
                                        success: function(response) {
                                            $('#addMealBtn').hide();
                                            $('#updateMealBtn').show();
                                            $('input[name="meal_id"]').val(response.meal_id);
                                            $('#mealScales').empty();
                                            console.log(response)
                                            $.each(response.scales, function(key, value) {
                                                $('#mealScales').append(`
                                                    <li>${key}: ${value}
                                                `);
                                            });
                                            Swal.fire({
                                                icon: 'success',
                                                text: 'تمتالاضافة بنجاح',
                                                timer: 1500,
                                                showConfirmButton: false
                                            });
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

                        <script>
                            document.addEventListener('DOMContentLoaded', function() {
                                const template = document.getElementById('template');
                                const container = document.getElementById('repeater-container');
                                const addBtn = document.getElementById('add-btn');


                                // حدث إضافة سطر جديد
                                addBtn.addEventListener('click', addNewRow);

                                // حدث حذف سطر
                                container.addEventListener('click', function(e) {
                                    if (e.target.classList.contains('remove-btn')) {
                                        e.target.closest('.form-group').remove();
                                        updateIndexes();
                                    }
                                });

                                // دالة إضافة سطر جديد مع تفريغ الحقول
                                function addNewRow() {
                                    const newRow = template.cloneNode(true);
                                    newRow.style.display = 'flex';
                                    newRow.removeAttribute('id');

                                    // تفريغ جميع حقول الإدخال في السطر الجديد
                                    const inputs = newRow.querySelectorAll('input');
                                    inputs.forEach(input => {
                                        input.value = ''; // تفريغ قيمة الحقل

                                        // إعادة تعيين حالة التحقق إذا كان الحقل مطلوباً
                                        if (input.hasAttribute('required')) {
                                            input.setCustomValidity('');
                                        }
                                    });

                                    container.appendChild(newRow);
                                    updateIndexes();
                                }

                                // دالة تحديث الأرقام المؤشرة للحقول
                                // function updateIndexes() {
                                //     const rows = container.querySelectorAll('.form-group');
                                //     rows.forEach((row, index) => {
                                //         row.querySelectorAll('input').forEach(input => {
                                //             const name = input.name.replace(/\[\d*\]/, `[${index}]`);
                                //             input.name = name;
                                //         });
                                //     });
                                // }

                                // معالجة إرسال الفورم
                                document.getElementById('myForm').addEventListener('submit', function(e) {
                                    e.preventDefault();
                                    const formData = new FormData(this);
                                    const data = {};

                                    formData.forEach((value, key) => {
                                        if (!data[key]) data[key] = [];
                                        data[key].push(value);
                                    });

                                    console.log('البيانات المرسلة:', data);
                                    alert('تم حفظ البيانات بنجاح!');
                                });
                            });
                        </script>
                    @endpush

                </div>
            </div>


        </div>
    </section>
@endsection
