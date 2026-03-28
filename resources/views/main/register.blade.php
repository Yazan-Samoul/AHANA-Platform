@extends('main.layouts.main', ['page' => '', 'title' => 'LHBS | إنشاء حساب جديد'])

@section('content')
    <section class="page-top-section set-bg" data-setbg="/main/img/page-top-bg.jpg">
        <div class="container">
            <div class="row">
                <div class="col-lg-7 m-auto text-white">
                    <h2>إنشاب حساب جديد</h2>
                    <p>أنشئ حسابك بشكل مجاني وبكل سهولة</p>
                </div>
            </div>
        </div>
    </section>

    <section class="spad">
        <div class="container">
            <div class="">
                <form action="{{ route('register') }}" method="POST" class="singup-form">
                    @csrf
                    <div class="row">
                        <div class="col-md-4">
                            <input type="text" placeholder="الاسم" name="name" value="{{ old('name') }}" required>
                        </div>
                        <div class="col-md-4">
                            <input type="email" placeholder="الايميل" name="email" value="{{ old('email') }}" required>
                        </div>
                        <div class="col-md-4">
                            <input type="password" placeholder="كلمة المرور" name="password" required>
                        </div>
                        <div class="col-md-3">
                            <select name="job" class="circle-select w-100" required>
                                <option value="" selected disabled>المهنة</option>
                                <option value="إداري">عمل إداري</option>
                                <option value="مجهود بدني">مجهود بدني</option>
                                <option value="رياضي">رياضي</option>
                                <option value="ربة منزل">ربة منزل</option>
                                <option value="طالب">طالب</option>
                            </select>
                        </div>
                        <div class="col-md-2">
                            <input type="number" min="10" max="90" placeholder="العمر"
                                value="{{ old('age') }}" required name="age">
                        </div>
                        <div class="col-md-2">
                            <input type="number" min="90" max="220" placeholder="الطول" name="tall"
                                value="{{ old(key: 'tall') }}" required>
                        </div>
                        <div class="col-md-2">
                            <input type="number" placeholder="الوزن" name="weight" value="{{ old('weight') }}"
                                min="20" max="300" required>
                        </div>
                        <div class="col-md-3">
                            <select name="food_type" required class="circle-select w-100" id="">
                                <option value="" disabled selected>النمط الغذائي</option>
                                <option value="normal">عادي</option>
                                <option value="low fat">قليل الدسم</option>
                                <option value="vegetable">نباتي</option>
                            </select>
                        </div>
                        <div class="col-md-12 text-center">
                            <button class="site-btn sb-gradient">إنشاء الحساب</button>
                        </div>
                        <p>لديك حساب مسبقاً؟ <a href="{{ route('login') }}">تسجيل الدخول</a></p>
                    </div>
                </form>
            </div>
        </div>
    </section>
@endsection
