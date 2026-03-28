@extends('admin.layout')

@section('content')
    <div class="container-fluid">

        <div class="d-flex justify-content-between align-items-center mb-3">
            <h1 class="h3 m-0 text-gray-800">العملاء</h1>
            <div class="d-flex">
                <select class="form-control" style="width: 100%" id="Customer">
                    <option value="" disabled {{ $customer->id ? '' : 'selected' }}>اختر العميل</option>
                    @foreach (App\Models\Customer::all() as $cus)
                        <option value="{{ $cus->id }}" {{ $customer->id == $cus->id ? 'selected' : '' }}>
                            {{ $cus->name }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        @if ($customer->id)
            <nav>
                <div class="nav nav-tabs" id="nav-tab" role="tablist">
                    <a class="nav-item nav-link active" id="nav-charts-tab" data-toggle="tab" href="#nav-charts"
                        role="tab" aria-controls="nav-charts" aria-selected="true">المخططات</a>
                    <a class="nav-item nav-link" id="nav-s_ex-tab" data-toggle="tab" href="#nav-s_ex" role="tab"
                        aria-controls="nav-s_ex" aria-selected="false">تمارين مخصصة</a>
                </div>
            </nav>
            <div class="tab-content" id="nav-tabContent">
                <div class="tab-pane fade show active" id="nav-charts" role="tabpanel" aria-labelledby="nav-charts-tab">
                    <div class="card shadow my-4">
                        <div class="card-header py-3">
                            <h6 class="m-0 font-weight-bold text-primary">مخطط متوسط تحديثات الوزن</h6>
                        </div>
                        <div class="card-body">
                            <div class="chart-area">
                                <canvas id="myAreaChart"></canvas>
                            </div>

                        </div>
                    </div>
                </div>
                <div class="tab-pane fade my-4" id="nav-s_ex" role="tabpanel" aria-labelledby="nav-s_ex-tab">
                    <div class="card">
                        <div class="card-header">
                            <div class="d-flex justify-content-between">
                                <span>تمارين مخصصة للعميل</span>
                                <button class="btn btn-primary btn-sm" id="AddCourseBtn">إضافة جديد</button>
                            </div>
                        </div>
                        <div class="card-body">
                            <div style="display: none" id="AddCourse">
                                <form action="{{ route('admin.customers') }}" method="POST">
                                    @csrf
                                    <div class="row">
                                        <input type="hidden" name="id" value="{{ $customer->id }}" required>
                                        <div class="col-12 mb-2">
                                            <select name="ex_id" style="width: 100%" required
                                                class="js-example-basic-single">
                                                <option value="">اختر التمرين</option>
                                                @foreach (App\Models\CourseExercise::all() as $c)
                                                    <option value="{{ $c->id }}">{{ $c->title . ' - ' . $c->desc }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="col-10 mb-2">
                                            <input type="text" placeholder="الوصف" class=" form-control" name="notic">
                                        </div>
                                        <div class="col-2 mb-2">
                                            <button class="btn btn-sm btn-primary">حفظ</button>
                                        </div>
                                    </div>
                                </form>
                            </div>
                            <div class="mt-3">
                                <table class=" table">
                                    <tr>
                                        <th>#</th>
                                        <th>التمرين</th>
                                        <th>الوصف</th>
                                        <th></th>
                                    </tr>
                                    @foreach ($customer->SpecialCourses as $item)
                                        <tr>
                                            <td>{{ $loop->iteration }}</td>
                                            <td>{{ $item->Course->title }}</td>
                                            <td>{{ $item->notic }}</td>
                                            <td>
                                                <form onSubmit="if(!confirm('Confirm Delete')){return false;}"
                                                    action="{{ route('admin.customers', $customer->id) }}" method="POST">
                                                    @csrf
                                                    @method('delete')
                                                    <input type="hidden" value="{{ $item->ex_id }}" name="id"
                                                        id="">
                                                    <button type="submit" class="btn btn-sm btn-danger p-0 px-1"><i
                                                            class="fa fa-trash"></i></button>
                                                </form>
                                            </td>
                                        </tr>
                                    @endforeach
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @endif
    </div>



    @push('js')
        <script>
            document.getElementById('Customer').addEventListener('change', function() {
                var selectedValue = this.value;
                if (selectedValue) {
                    window.location.href = "{{ route('admin.customers') }}" + '/' + selectedValue;
                }
            });
            document.getElementById('AddCourseBtn').addEventListener('click', function() {
                document.getElementById('AddCourse').style.display = 'block';
            });
        </script>
        <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
        <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
        <script>
            $(document).ready(function() {
                $('.js-example-basic-single').select2();
            });
        </script>

        <!-- Page level plugins -->
        <script src="/admin/vendor/chart.js/Chart.min.js"></script>

        <script>
            // Set new default font family and font color to mimic Bootstrap's default styling
            Chart.defaults.global.defaultFontFamily = 'Nunito',
                '-apple-system,system-ui,BlinkMacSystemFont,"Segoe UI",Roboto,"Helvetica Neue",Arial,sans-serif';
            Chart.defaults.global.defaultFontColor = '#858796';

            function number_format(number, decimals, dec_point, thousands_sep) {
                // *     example: number_format(1234.56, 2, ',', ' ');
                // *     return: '1 234,56'
                number = (number + '').replace(',', '').replace(' ', '');
                var n = !isFinite(+number) ? 0 : +number,
                    prec = !isFinite(+decimals) ? 0 : Math.abs(decimals),
                    sep = (typeof thousands_sep === 'undefined') ? ',' : thousands_sep,
                    dec = (typeof dec_point === 'undefined') ? '.' : dec_point,
                    s = '',
                    toFixedFix = function(n, prec) {
                        var k = Math.pow(10, prec);
                        return '' + Math.round(n * k) / k;
                    };
                // Fix for IE parseFloat(0.55).toFixed(0) = 0;
                s = (prec ? toFixedFix(n, prec) : '' + Math.round(n)).split('.');
                if (s[0].length > 3) {
                    s[0] = s[0].replace(/\B(?=(?:\d{3})+(?!\d))/g, sep);
                }
                if ((s[1] || '').length < prec) {
                    s[1] = s[1] || '';
                    s[1] += new Array(prec - s[1].length + 1).join('0');
                }
                return s.join(dec);
            }

            // Area Chart Example
            const weightData = JSON.parse({!! json_encode($customer->weightUpdates) !!});

            const labels = weightData.map(item => {
                return new Date(item.month).toLocaleDateString('ar-SY', {
                    month: 'short',
                    year: 'numeric'
                });

            });
            const weights = weightData.map(item => item.avg_weight);


            var ctx = document.getElementById("myAreaChart");
            var myLineChart = new Chart(ctx, {
                type: 'line',
                data: {
                    labels: labels,
                    datasets: [{
                        label: "avg Weight",
                        lineTension: 0.3,
                        backgroundColor: "rgba(78, 115, 223, 0.05)",
                        borderColor: "rgba(78, 115, 223, 1)",
                        pointRadius: 3,
                        pointBackgroundColor: "rgba(78, 115, 223, 1)",
                        pointBorderColor: "rgba(78, 115, 223, 1)",
                        pointHoverRadius: 3,
                        pointHoverBackgroundColor: "rgba(78, 115, 223, 1)",
                        pointHoverBorderColor: "rgba(78, 115, 223, 1)",
                        pointHitRadius: 10,
                        pointBorderWidth: 2,
                        data: weights,
                    }],
                },
                options: {
                    maintainAspectRatio: false,
                    layout: {
                        padding: {
                            left: 10,
                            right: 25,
                            top: 25,
                            bottom: 0
                        }
                    },
                    scales: {
                        xAxes: [{
                            time: {
                                unit: 'date'
                            },
                            gridLines: {
                                display: false,
                                drawBorder: false
                            },
                            ticks: {
                                maxTicksLimit: 7
                            }
                        }],
                        yAxes: [{
                            ticks: {
                                maxTicksLimit: 5,
                                padding: 10,
                                callback: function(value, index, values) {
                                    return number_format(value);
                                }
                            },
                            gridLines: {
                                color: "rgb(234, 236, 244)",
                                zeroLineColor: "rgb(234, 236, 244)",
                                drawBorder: false,
                                borderDash: [2],
                                zeroLineBorderDash: [2]
                            }
                        }],
                    },
                    legend: {
                        display: false
                    },
                    tooltips: {
                        backgroundColor: "rgb(255,255,255)",
                        bodyFontColor: "#858796",
                        titleMarginBottom: 10,
                        titleFontColor: '#6e707e',
                        titleFontSize: 14,
                        borderColor: '#dddfeb',
                        borderWidth: 1,
                        xPadding: 15,
                        yPadding: 15,
                        displayColors: false,
                        intersect: false,
                        mode: 'index',
                        caretPadding: 10,
                        callbacks: {
                            label: function(tooltipItem, chart) {
                                var datasetLabel = chart.datasets[tooltipItem.datasetIndex].label || '';
                                return datasetLabel + ': ' + number_format(tooltipItem.yLabel);
                            }
                        }
                    }
                }
            });
        </script>
    @endpush
@endsection
