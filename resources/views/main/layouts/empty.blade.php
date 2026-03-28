@extends('main.layouts.main', ['page' => 'index', 'title' => 'LHBS | index'])

@section('content')

<section class="page-top-section set-bg" data-setbg="/main/img/page-top-bg.jpg">
    <div class="container">
        <div class="row">
            <div class="col-lg-7 m-auto text-white">
                <h2>Page Name</h2>
                <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore
                    et dolore magna aliqua.</p>
            </div>
        </div>
    </div>
</section>

<section class="spad overflow-hidden">
    <div class="container">
        Page Content Here
    </div>
</section>

@endsection