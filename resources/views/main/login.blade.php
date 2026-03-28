@extends('main.layouts.main', ['page' => '', 'title' => 'LHBS | تسجيل الدخول'])

@section('content')
    <section class="page-top-section set-bg" style="min-height: 100vh" data-setbg="/main/img/page-top-bg.jpg">
        <div class="container">
            <div class="row">
                <div class="col-lg-7 mx-auto text-white">
                    <p>سجل الدخول إلى حسابك الشخصي</p>
                    <div class="">
                        <form action="{{ route('login') }}" method="POST" class="singup-form">
                            @csrf
                            <div class="row">
                                <div class="col-md-12">
                                    <input type="email" placeholder="الايميل" name="email" value="{{ old('email') }}"
                                        required>
                                </div>
                                <div class="col-md-12">
                                    <input type="password" placeholder="كلمة المرور" name="password" required>
                                </div>
                                <div class="col-md-12 d-flex align-items-center">
                                    <div class="d-flex  justify-content-between align-items-center">
                                        <input type="radio" id="customer" name="type" value="customer" checked>
                                        <label for="customer" class="ms-2">عميل</label>
                                    </div>
                                    <div class="ms-5 d-flex align-items-center">
                                        <input type="radio" id="trainer" name="type" value="trainer">
                                        <label for="trainer" class="ms-2">مدرب</label>
                                    </div>
                                </div>
                                <div class="col-md-12 text-center">
                                    <button class="site-btn btn-dark">تسجيل الدخول</button>
                                </div>
                                <p style="text-align: left">ليس لديك حساب ؟ <a href="{{ route('register') }}">سجل الآن</a>
                                </p>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
