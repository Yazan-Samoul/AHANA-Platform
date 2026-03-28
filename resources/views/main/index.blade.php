@extends('main.layouts.main', ['page' => 'index', 'title' => 'LHBS | الرئيسية'])

@section('content')
    <!-- Hero Section -->
    <section class="hero-section" dir="ltr">
        <div class="hero-social-warp">
            <div class="hero-social">
                <a href="#"><i class="fa fa-facebook"></i></a>
                <a href="#"><i class="fa fa-instagram"></i></a>
                <a href="#"><i class="fa fa-twitter"></i></a>
                <a href="#"><i class="fa fa-linkedin"></i></a>
            </div>
        </div>
        <div class="arrow-buttom">
            <img src="/main/img/icons/arrows-buttom.png" alt="">
        </div>
        <div class="hero-slider owl-carousel">
            <div class="hs-item">
                <div class="hs-style-1 text-center">
                    <img src="/main/img/hero-slider/1.png" alt="">
                </div>
            </div>
            <div class="hs-item" dir="rtl">
                <div class="hs-style-2">
                    <div class="container-fluid h-100">
                        <div class="row h-100">
                            <div class="col-lg-6 h-100 d-none d-lg-flex align-items-xl-end align-items-lg-center">
                                <div class="hs-img">
                                    <img src="/main/img/1.png" style="height: 120vh;" alt="">
                                </div>
                            </div>
                            <div class="col-lg-6 d-flex align-items-center">
                                <div class="hs-text-warp">
                                    <div class="hs-text">
                                        <h2>رحلة لياقتك تبدأ من هنا</h2>
                                        <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod
                                            tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam,
                                            quis nos-trud exercitation ullamco laboris nisi ut aliquip ex ea commodo
                                            consequat. </p>
                                        <a href="{{ route('register') }}" class="site-btn sb-white">سجل الآن</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="hs-item">
                <div class="hs-style-3 text-center">
                    <div class="container">
                        <div class="hs-text">
                            <h2>ليس مجرد منصة... إنها رحلتك نحو حياة أفضل</h2>
                            <p>Sed ut perspiciatis unde omnis iste natus error sit voluptatem accusantium doloremque
                                laudantium, totam rem aperiam, eaque ipsa quae ab illo inventore veritatis et quasi.</p>
                            <a href="{{ route('register') }}" class="site-btn sb-white">سجل الآن</a>
                        </div>
                    </div>
                    <div class="hs-img">
                        <img src="/main/img/hero-slider/3.png" alt="">
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- Hero Section end -->

    <!-- About Section -->
    <section class="about-section spad" id="about">
        <div class="container">
            <div class="section-title text-center">
                <img src="/main/img/icons/logo-icon.png" alt="">
                <h2>أهلا بك في منتصتنا</h2>
                <p>Lorem ipsum dolor sit amet consectetur adipisicing elit. iiso vitae labore</p>
            </div>
            <div class="row">
                <div class="col-lg-6">
                    <div class="about-img">
                        <img src="/main/img/about.png" alt="">
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="about-item">
                        <div class="ai-icon">
                            <img src="/main/img/icons/about-1.png" alt="">
                        </div>
                        <div class="ai-text">
                            <h4>تمارين تناسب كل مستوى وأهدافك</h4>
                            <p>Excepteur sint occaecat cupidatat non proident, sunt in culpa qui officia deserunt mollit
                                anim id est laborum.</p>
                        </div>
                    </div>
                    <div class="about-item">
                        <div class="ai-icon">
                            <img src="/main/img/icons/about-2.png" alt="">
                        </div>
                        <div class="ai-text">
                            <h4>تدريبات شخصية مصممة خصيصًا لك</h4>
                            <p>Sed ut perspiciatis unde omnis iste natus error sit voluptatem a cusantium doloremque.
                            </p>
                        </div>
                    </div>
                    <div class="about-item">
                        <div class="ai-icon">
                            <img src="/main/img/icons/about-3.png" alt="">
                        </div>
                        <div class="ai-text">
                            <h4>تتبع تقدمك وحقق أهدافك بسهولة</h4>
                            <p>Nemo enim ipsam voluptatem quia voluptas sit aspernatur aut odit aut fugit.</p>
                        </div>
                    </div>
                    <a href="#" class="site-btn sb-gradient mt-5">اكتشف المزيد</a>
                </div>
            </div>
        </div>
    </section>
    <!-- About Section end -->

    <!-- Classes Section -->
    <section class="classes-section spad">
        <div class="container">
            <div class="section-title text-center">
                <img src="/main/img/icons/logo-icon.png" alt="">
                <h2>الكورسات الرائجة</h2>
                <p>صحتك هدفنا، ولياقتك شغفنا ، اجعل كل حركة تُحدث فرقاً</p>
            </div>
            <div class="classes-slider owl-carousel align-items-center" dir="ltr">
                @foreach ($popularCourse as $item)
                    <div class="classes-item" dir="rtl">
                        <div class="ci-img">
                            <img src="/attachment/courses/{{ $item->id }}/{{ $item->cover }}" alt="">
                        </div>
                        <div class="ci-text">
                            <h4><a href="classes-details.html">{{ $item->name }}</a></h4>
                            <div class="ci-metas">
                                <div class="ci-meta"><i class="fa fa-check-square-o"></i>{{ $item->level }}</div>
                                <div class="ci-meta"><i class="material-icons">alarm_on</i>{{ $item->days_per_week }} أيام
                                </div>
                            </div>
                            <p>{{ $item->desc }}</p>
                        </div>
                        <div class="ci-bottom">
                            <div class="ci-author">
                                <img src="/attachment/trainers/{{ $item->Trainer->img }}" alt="">
                                <div class="author-text">
                                    <h6>{{ $item->Trainer->name }}</h6>
                                    <p>{{ $item->Trainer->Section->section }}</p>
                                </div>
                            </div>
                            <a href="{{ route('course_details', $item->id) }}" class="site-btn sb-gradient">عرض
                                التفاصيل</a>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
    <!-- Classes Section end -->

    <!-- Trainer Section -->
    <section class="trainer-section overflow-hidden spad">
        <div class="container">
            <div class="section-title text-center">
                <img src="/main/img/icons/logo-icon.png" alt="">
                <h2>مدربينا المميزين</h2>
                <p>Lorem ipsum dolor, sit amet consectetur adipisicing elit. perspiciatis unde doloribus delectus
                    deserunt dolore natus cumque</p>
            </div>
            <div class="trainer-slider owl-carousel" dir="ltr">
                @foreach (App\Models\Trainer::all() as $item)
                    <div class="ts-item" dir="rtl">
                        <div class="trainer-item">
                            <div class="ti-img">
                                <img src="/attachment/trainers/{{ $item->img }}" alt="">
                            </div>
                            <div class="ti-text">
                                <h4>{{ $item->name }}</h4>
                                <h6>{{ $item->Section->section }} مدرب بقسم</h6>
                                <p>{{ $item->desc }}</p>
                                <div class="ti-social">
                                    <a href="#"><i class="fa fa-facebook"></i></a>
                                    <a href="#"><i class="fa fa-instagram"></i></a>
                                    <a href="#"><i class="fa fa-twitter"></i></a>
                                    <a href="#"><i class="fa fa-linkedin"></i></a>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
    <!-- Trainer Section end -->

    <!-- Review Section -->
    <section class="review-section spad set-bg" data-setbg="img/review-bg.jpg">
        <div class="container">
            <div class="row">
                <div class="col-lg-8 m-auto">
                    <div class="review-slider owl-carousel" dir="ltr">
                        <div class="review-item" dir="rtl">
                            <div class="ri-img">
                                <img src="/main/img/classes/author/1.jpg" alt="">
                            </div>
                            <div class="ri-text text-white">
                                <p>
                                    "ما يميز هذه المنصة هو التكامل الرائع بين التمارين الرياضية والنظام الغذائي. لم أعد
                                    بحاجة إلى تطبيقات متفرقة، فكل شيء موجود في مكان واحد! خطة التمارين تتوافق بشكل مثالي مع
                                    برنامجي الغذائي، مما ساعدني على بناء العضلات وحرق الدهون في وقت قياسي. الدعم المستمر من
                                    المدربين عبر البث المباشر ومن خلال تخصيص الخطط كان عاملاً محوريًا في التزامي. لقد أصبحت
                                    رحلتي الصحية أسلوب حة، وليس مجرد برنامج مؤقت."
                                </p>
                                <h4>حلا علي</h4>
                                <h6>طبيبة</h6>
                            </div>
                        </div>
                        <div class="review-item" dir="rtl">
                            <div class="ri-img">
                                <img src="/main/img/classes/author/2.jpg" alt="">
                            </div>
                            <div class="ri-text text-white">
                                <p>
                                    "كنت أعاني من صعوبة في إيجاد نظام غذائي صحي يتناسب مع ذوقي ويحقق نتائج دون حرمان. منذ أن
                                    اشتركت في المنصة، أصبحت وجباتي أكثر تنظيمًا وتنوعًا! الوصفات سهلة التحضير وشهية، ولم أعد
                                    أفكر في ما سآكله كل يوم. خسرت وزني الزائد بطريقة صحية ومستدامة، واختفت مشاكل الهضم التي
                                    كانت تؤرقني. أشعر الآن أنني أكثر نشاطًا وحيوية خلال يومي. أنصح أي شخص يبحث عن حياة صحية
                                    أن يبدأ رحلته من هنا."

                                </p>
                                <h4>نور محمد</h4>
                                <h6>مهندسة</h6>
                            </div>
                        </div>
                        <div class="review-item" dir="rtl">
                            <div class="ri-img">
                                <img src="/main/img/classes/author/3.jpg" alt="">
                            </div>
                            <div class="ri-text text-white">
                                <p>
                                    "لم أكن أتصور أن بمقدوري تحقيق مثل هذا التقدم من المنزل! بسبب عملي المرهق، لم أكن
                                    أجد وقتًا للنادي الرياضي، ولكن منصتك غيرت مفهومي تمامًا. التمارين متنوعة ومحفزة، والخطط
                                    واضحة وتتناسب مع جدولي. الأهم من ذلك، تتبع التقدم شجعني بشكل لا يصدق، حيث رأيت تحسنًا
                                    مستمرًا في قوتي وتحملّي. فقدت أكثر من 15 كيلوغرامًا واكتسبت ثقة لم أعتدها من قبل. شكرًا
                                    لكم على جعل اللياقة جزءًا سهلاً وممتعًا من حياتي!"
                                </p>
                                <h4>حلا علي</h4>
                                <h6>مصممة</h6>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- Review Section end -->

    <!-- Event Section -->
    <section class="event-section spad">
        <div class="container">
            <div class="section-title text-center">
                <img src="/main/img/icons/logo-icon.png" alt="">
                <h2>المقالات الأخيرة</h2>
                <p>استثمر في نفسك، فأنت تستحق الأفضل</p>
            </div>
            <div class="row">
                @foreach ($latestArticles as $item)
                    <div class="col-md-6 mb-2">
                        <div class="event-item ">
                            <div class="ei-img">
                                <img src="/attachment/articles/{{ $item->img }}" style="height: 200px;width:100%"
                                    alt="">
                            </div>
                            <div class="ei-text">
                                <h4><a href="{{ route('article', $item->title) }}">{{ $item->title }}</a></h4>
                                <ul>
                                    <li><i class="material-icons">person</i>{{ $item->Trainer->name }}</li>
                                    <li><i
                                            class="material-icons">event_available</i>{{ $item->created_at->format('d F, Y') }}
                                    </li>
                                    <li><i class="material-icons">map</i>{{ $item->Section->section }}</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
    <!-- Event Section end -->


    <!-- Pricing Section -->
    {{-- <section class="pricing-section spad">
        <div class="container">
            <div class="section-title text-center">
                <img src="/main/img/icons/logo-icon.png" alt="">
                <h2>Pricing plans</h2>
                <p>Practice Yoga to perfect physical beauty, take care of your soul and enjoy life more fully!</p>
            </div>
            <div class="row">
                <div class="col-lg-3 col-sm-6">
                    <div class="pricing-item begginer">
                        <div class="pi-top">
                            <h4>Begginer</h4>
                        </div>
                        <div class="pi-price">
                            <h3>$59</h3>
                            <p>Per month</p>
                        </div>
                        <ul>
                            <li>Take Up To 7 Classes</li>
                            <li>Available To Anyone</li>
                            <li>Towels Included</li>
                            <li>Never Expires</li>
                        </ul>
                        <a href="#" class="site-btn sb-line-gradient">Get started</a>
                    </div>
                </div>
                <div class="col-lg-3 col-sm-6">
                    <div class="pricing-item entermediate">
                        <div class="pi-top">
                            <h4>Entermediate</h4>
                        </div>
                        <div class="pi-price">
                            <h3>$99</h3>
                            <p>Per month</p>
                        </div>
                        <ul>
                            <li>Take Up To 7 Classes</li>
                            <li>Available To Anyone</li>
                            <li>Towels Included</li>
                            <li>Never Expires</li>
                        </ul>
                        <a href="#" class="site-btn sb-line-gradient">Get started</a>
                    </div>
                </div>
                <div class="col-lg-3 col-sm-6">
                    <div class="pricing-item advanced">
                        <div class="pi-top">
                            <h4>Advanced</h4>
                        </div>
                        <div class="pi-price">
                            <h3>$159</h3>
                            <p>Per month</p>
                        </div>
                        <ul>
                            <li>Take Up To 7 Classes</li>
                            <li>Available To Anyone</li>
                            <li>Towels Included</li>
                            <li>Never Expires</li>
                        </ul>
                        <a href="#" class="site-btn sb-line-gradient">Get started</a>
                    </div>
                </div>
                <div class="col-lg-3 col-sm-6">
                    <div class="pricing-item professional">
                        <div class="pi-top">
                            <h4>Professional</h4>
                        </div>
                        <div class="pi-price">
                            <h3>$199</h3>
                            <p>Per month</p>
                        </div>
                        <ul>
                            <li>Take Up To 7 Classes</li>
                            <li>Available To Anyone</li>
                            <li>Towels Included</li>
                            <li>Never Expires</li>
                        </ul>
                        <a href="#" class="site-btn sb-line-gradient">Get started</a>
                    </div>
                </div>
            </div>
        </div>
    </section> --}}
    <!-- Pricing Section end -->

    <!-- Sign up Section -->
    <section class="signup-section bg-light spad" id="contact">
        <div class="container">
            <div class="row">
                <div class="col-lg-6">
                    <div class="signup-map"><iframe
                            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d33245.297803635964!2d-73.76987401620775!3d40.704774398815005!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x89c24fa5d33f083b%3A0xc80b8f06e177fe62!2sNew%20York%2C%20NY%2C%20USA!5e0!3m2!1sen!2sbd!4v1575866843291!5m2!1sen!2sbd"
                            style="border:0;" allowfullscreen=""></iframe></div>
                </div>
                <div class="col-lg-6">
                    <div class="singup-text">
                        <h3>لديك استفسار؟ لا تتردد في مراسلتنا</h3>
                        <p>
                            Lorem ipsum dolor cumque dolores assumenda architecto minus consectetur voluptates modi, hic
                            quae provident ipsum amet suscipit harum
                        </p>
                    </div>
                    <form class="singup-form">
                        <div class="row">
                            <div class="col-md-6">
                                <input type="text" placeholder="الاسم">
                            </div>
                            <div class="col-md-6">
                                <input type="text" placeholder="البريد الإلكتروني">
                            </div>
                            <div class="col-md-12">
                                <textarea placeholder="الرسالة"></textarea>
                                <a href="#" class="site-btn sb-gradient">إرسال</a>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </section>
    <!-- Sign up Section end -->
@endsection
