@extends('master')
@section('pageTitle')
    آنالیز مشتریان
@endsection
@section('head_scripts')
@endsection

@section('content')

    <!--begin::امنیت summary-->
    <div class="card card-xxl-stretch mb-5 mb-xl-10">
        <!--begin::Header-->
        <div class="card-header card-header-stretch">
            <!--begin::Title-->
            <div class="card-title">
                <h3 class="m-0 text-gray-900">آنالیز مشتریان</h3>
            </div>
            <!--end::Title-->

        </div>
        <!--end::Header-->
        <!--begin::Body-->
        <div class="card-body pt-7 pb-0 px-0">
            <!--begin::Tab content-->
            <div class="tab-content">
                <!--begin::Tab panel-->
                <div class="tab-pane fade active show" id="kt_security_summary_tab_pane_hours" role="tabpanel">
                    <!--begin::Row-->
                    <div class="row p-0 mb-5 px-9">
                        <!--begin::Col-->
                        <div class="col">
                            <div class="border border-dashed border-gray-300 text-center min-w-125px rounded pt-4 pb-2 my-3">
                                <span class="fs-4 fw-semibold text-success d-block">مشتریان فعال</span>
                                <span class="fs-2hx fw-bold text-gray-900" data-kt-countup="true" data-kt-countup-value="{{ sizeof($bestShoppers) }}">0</span>
                            </div>
                        </div>
                        <!--end::Col-->
                        <!--begin::Col-->
                        <div class="col">
                            <div class="border border-dashed border-gray-300 text-center min-w-125px rounded pt-4 pb-2 my-3">
                                <span class="fs-4 fw-semibold text-primary d-block">مشتریانی که این ماه خرید کرده اند</span>
                                <span class="fs-2hx fw-bold text-gray-900" data-kt-countup="true" data-kt-countup-value="{{ sizeof($shopperThisMonth) }}">0</span>
                            </div>
                        </div>
                        <!--end::Col-->
                        <!--begin::Col-->
                        <div class="col">
                            <div class="border border-dashed border-gray-300 text-center min-w-125px rounded pt-4 pb-2 my-3">
                                <span class="fs-4 fw-semibold text-danger d-block">مشتریان غیرفعال</span>
                                <span class="fs-2hx fw-bold text-gray-900" data-kt-countup="true" data-kt-countup-value="{{ sizeof($badestCustomers) }}">0</span>
                            </div>
                        </div>
                        <!--end::Col-->
                    </div>
                    <!--end::Row-->
                    <!--begin::Container-->
                    <div class="pt-2">
                        <!--begin::Tabs-->
                        <div class="d-flex align-items-center pb-6 px-9">
                            <!--begin::Title-->
                            <h3 class="m-0 text-gray-900 flex-grow-1">نمودار کاربران بر اساس خرید</h3>
                            <!--end::Title-->
                            <!--begin::Nav pills-->
                            <ul class="nav nav-pills nav-line-pills border rounded p-1">
                                <li class="nav-item me-2">
                                    <a class="nav-link btn btn-active-light btn-active-color-gray-700 btn-color-gray-400 py-2 px-5 fs-6 fw-semibold active" data-bs-toggle="tab" id="kt_security_summary_tab_hours_agents" href="#kt_security_summary_tab_pane_hours_agents">مشتریان با بیشترین خرید</a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link btn btn-active-light btn-active-color-gray-700 btn-color-gray-400 py-2 px-5 fs-6 fw-semibold" data-bs-toggle="tab" id="kt_security_summary_tab_hours_clients" href="#kt_security_summary_tab_pane_hours_clients">مشتریان با کمترین خرید</a>
                                </li>
                            </ul>
                            <!--end::Nav pills-->
                        </div>
                        <!--end::Tabs-->
                        <!--begin::Tab content-->
                        <div class="tab-content px-3">
                            <!--begin::Tab pane-->
                            <div class="tab-pane fade active show" id="kt_security_summary_tab_pane_hours_agents" role="tabpanel">
                                <!--begin::Chart-->
                                <div id="kt_shopping_summary_most_shoppers" style="height: 300px"></div>
                                <!--end::Chart-->
                            </div>
                            <!--end::Tab pane-->
                            <!--begin::Tab pane-->
                            <div class="tab-pane fade" id="kt_security_summary_tab_pane_hours_clients" role="tabpanel">
                                <!--begin::Chart-->
                                <div id="kt_shopping_summary_less_shoppers" style="height: 300px"></div>
                                <!--end::Chart-->
                            </div>
                            <!--end::Tab pane-->
                        </div>
                        <!--end::Tab content-->
                    </div>
                    <!--end::Container-->
                </div>
                <!--end::Tab panel-->

                    </div>
                    <!--end::Container-->
                </div>
                <!--end::Tab panel-->
            </div>
    <!--end::Tab content-->
    <div class="row">

        <div class="col-6">
            <!--begin::لیست Widget 4-->
            <div class="card mb-5 mb-xl-8">
                <!--begin::Header-->
                <div class="card-header border-0 pt-5">
                    <h3 class="card-title align-items-start flex-column">
                        <span class="card-label fw-bold text-dark">کمترین خرید</span>
                        <span class="text-muted mt-1 fw-semibold fs-7">مشتریانی که کمترین خرید را از شما کرده اند</span>
                    </h3>

                </div>
                <!--end::Header-->
                <!--begin::Body-->
                <div class="card-body pt-5">
                    <!--begin::آیتم-->
                    @foreach($badestCustomers as $user)
                        <div class="d-flex align-items-sm-center mb-7">
                            <!--begin::Symbol-->
                            <div class="symbol symbol-50px me-5">
													<span class="symbol-label">
                                                        @if($user->gender==1)
                                                            <img src="{{ asset("media/svg/avatars/001-boy.svg") }}" class="h-50 align-self-center" alt="" />
                                                        @endif

                                                        @if($user->gender==2)
                                                            <img src="{{ asset("media/svg/avatars/002-girl.svg") }}" class="h-50 align-self-center" alt="" />
                                                        @endif

                                                        @if($user->gender==3)
                                                            <img src="{{ asset("media/svg/avatars/blank.svg") }}" class="h-50 align-self-center" alt="" />
                                                        @endif

													</span>
                            </div>
                            <!--end::Symbol-->
                            <!--begin::Section-->
                            <div class="d-flex align-items-center flex-row-fluid flex-wrap">
                                <div class="flex-grow-1 me-2">
                                    <a href="#" class="text-gray-800 text-hover-primary fs-6 fw-bold">{{ $user->name }}</a>
                                    <span class="text-muted fw-semibold d-block fs-7">{{ $user->phone }}</span>
                                </div>
                                <span class="badge badge-light fw-bold my-2">{{ $user->score }} امتیاز</span>
                                <span class="badge badge-light fw-bold my-2">{{ sizeof($user->shopping) }} خرید</span>
                            </div>
                            <!--end::Section-->
                        </div>
                        <!--end::آیتم-->
                    @endforeach



                </div>
                <!--end::Body-->
            </div>
            <!--end::لیست Widget 4-->

        </div>

        <div class="col-6">
            <!--begin::لیست Widget 4-->
            <div class="card mb-5 mb-xl-8">
                <!--begin::Header-->
                <div class="card-header border-0 pt-5">
                    <h3 class="card-title align-items-start flex-column">
                        <span class="card-label fw-bold text-dark">بیشترین خرید</span>
                        <span class="text-muted mt-1 fw-semibold fs-7">مشتریانی که بیشترین خرید را از شما کرده اند</span>
                    </h3>

                </div>
                <!--end::Header-->
                <!--begin::Body-->
                <div class="card-body pt-5">
                    <!--begin::آیتم-->
                    @foreach($bestShoppers as $user)
                        <div class="d-flex align-items-sm-center mb-7">
                            <!--begin::Symbol-->
                            <div class="symbol symbol-50px me-5">
													<span class="symbol-label">
                                                        @if($user['customer']->gender==1)
                                                            <img src="{{ asset("media/svg/avatars/001-boy.svg") }}" class="h-50 align-self-center" alt="" />
                                                        @endif

                                                        @if($user['customer']->gender==2)
                                                            <img src="{{ asset("media/svg/avatars/002-girl.svg") }}" class="h-50 align-self-center" alt="" />
                                                        @endif

                                                        @if($user['customer']->gender==3)
                                                            <img src="{{ asset("media/svg/avatars/blank.svg") }}" class="h-50 align-self-center" alt="" />
                                                        @endif

													</span>
                            </div>
                            <!--end::Symbol-->
                            <!--begin::Section-->
                            <div class="d-flex align-items-center flex-row-fluid flex-wrap">
                                <div class="flex-grow-1 me-2">
                                    <a href="#" class="text-gray-800 text-hover-primary fs-6 fw-bold">{{ $user['customer']->name }}</a>
                                    <span class="text-muted fw-semibold d-block fs-7">{{ $user['customer']->phone }}</span>
                                </div>
                                <span class="badge badge-light fw-bold my-2">{{ $user['customer']->score }} امتیاز</span>
                                <span class="badge badge-light fw-bold my-2">{{ sizeof($user['customer']->shopping) }} خرید</span>
                            </div>
                            <!--end::Section-->
                        </div>
                        <!--end::آیتم-->
                    @endforeach



                </div>
                <!--end::Body-->
            </div>
            <!--end::لیست Widget 4-->

        </div>
    </div>
    <div class="row">

        <div class="col-6">
            <!--begin::لیست Widget 4-->

            <div class="card mb-5 mb-xl-8">
                <!--begin::Header-->
                <div class="card-header border-0 pt-5">
                    <h3 class="card-title align-items-start flex-column">
                        <span class="card-label fw-bold text-dark">خدمات کم فروش</span>
                        <span class="text-muted mt-1 fw-semibold fs-7">خدماتی که در کم ترین فروش را داشته اند</span>
                    </h3>

                </div>
                <!--end::Header-->
                <!--begin::Body-->
                <div class="card-body pt-5">
                    <!--begin::آیتم-->
                    @foreach($badestServices as $bads)
                        <div class="d-flex align-items-sm-center mb-7">
                            <!--begin::Symbol-->
                            <div class="symbol symbol-50px me-5">
                                <span class="symbol-label">
                                    <img src="{{ asset("media/svg/misc/infography.svg") }}" class="h-50 align-self-center" alt="" />
                                </span>
                            </div>
                            <!--end::Symbol-->
                            <!--begin::Section-->
                            <div class="d-flex align-items-center flex-row-fluid flex-wrap">
                                <div class="flex-grow-1 me-2">
                                    <a href="#" class="text-gray-800 text-hover-primary fs-6 fw-bold">{{ $bads['service']->title }}</a>
                                    <span class="text-muted fw-semibold d-block fs-7">{{ $bads['service']->describe }}</span>
                                </div>
                                <span class="badge badge-light fw-bold my-2">{{ $bads['count'] }} خرید</span>
                            </div>
                            <!--end::Section-->
                        </div>
                        <!--end::آیتم-->
                    @endforeach



                </div>
                <!--end::Body-->
            </div>
            <!--end::لیست Widget 4-->

        </div>

        <div class="col-6">
            <!--begin::لیست Widget 4-->
            <div class="card mb-5 mb-xl-8">
                <!--begin::Header-->
                <div class="card-header border-0 pt-5">
                    <h3 class="card-title align-items-start flex-column">
                        <span class="card-label fw-bold text-dark">بهترین خدمات</span>
                        <span class="text-muted mt-1 fw-semibold fs-7">خدماتی که بیشترین فروش را داشته اند</span>
                    </h3>

                </div>
                <!--end::Header-->
                <!--begin::Body-->
                <div class="card-body pt-5">
                    <!--begin::آیتم-->
                    @foreach($bestServices as $bests)
                        <div class="d-flex align-items-sm-center mb-7">
                            <!--begin::Symbol-->
                            <div class="symbol symbol-50px me-5">
                                <span class="symbol-label">
                                        <img src="{{ asset("media/svg/misc/infography.svg") }}" class="h-50 align-self-center" alt="" />
                                </span>
                            </div>
                            <!--end::Symbol-->
                            <!--begin::Section-->
                            <div class="d-flex align-items-center flex-row-fluid flex-wrap">
                                <div class="flex-grow-1 me-2">
                                    <a href="#" class="text-gray-800 text-hover-primary fs-6 fw-bold">{{ $bests['service']->title }}</a>
                                    <span class="text-muted fw-semibold d-block fs-7">{{ $bests['service']->describe }}</span>
                                </div>
                                <span class="badge badge-light fw-bold my-2">{{ $bests['count'] }} خرید</span>
                            </div>
                            <!--end::Section-->
                        </div>
                        <!--end::آیتم-->
                    @endforeach



                </div>
                <!--end::Body-->
            </div>
            <!--end::لیست Widget 4-->

        </div>
    </div>

    <div class="row">

        <div class="col-6">
            <!--begin::لیست Widget 4-->

            <div class="card mb-5 mb-xl-8">
                <!--begin::Header-->
                <div class="card-header border-0 pt-5">
                    <h3 class="card-title align-items-start flex-column">
                        <span class="card-label fw-bold text-dark">خرید های این ماه گذشته</span>
                        <span class="text-muted mt-1 fw-semibold fs-7">مشتریانی که در ماه گذشته خرید کرده اند</span>
                    </h3>

                </div>
                <!--end::Header-->
                <!--begin::Body-->
                <div class="card-body pt-5">
                    <!--begin::آیتم-->
                    @foreach($shopperThisMonth as $user)
                        <div class="d-flex align-items-sm-center mb-7">
                            <!--begin::Symbol-->
                            <div class="symbol symbol-50px me-5">
													<span class="symbol-label">
                                                        @if($user->gender==1)
                                                            <img src="{{ asset("media/svg/avatars/001-boy.svg") }}" class="h-50 align-self-center" alt="" />
                                                        @endif

                                                        @if($user->gender==2)
                                                            <img src="{{ asset("media/svg/avatars/002-girl.svg") }}" class="h-50 align-self-center" alt="" />
                                                        @endif

                                                        @if($user->gender==3)
                                                            <img src="{{ asset("media/svg/avatars/blank.svg") }}" class="h-50 align-self-center" alt="" />
                                                        @endif

													</span>
                            </div>
                            <!--end::Symbol-->
                            <!--begin::Section-->
                            <div class="d-flex align-items-center flex-row-fluid flex-wrap">
                                <div class="flex-grow-1 me-2">
                                    <a href="#" class="text-gray-800 text-hover-primary fs-6 fw-bold">{{ $user->name }}</a>
                                    <span class="text-muted fw-semibold d-block fs-7">{{ $user->phone }}</span>
                                </div>
                                <span class="badge badge-light fw-bold my-2">{{ $user->score }} امتیاز</span>
                                <span class="badge badge-light fw-bold my-2">{{ sizeof($user->shopping) }} خرید</span>
                            </div>
                            <!--end::Section-->
                        </div>
                        <!--end::آیتم-->
                    @endforeach



                </div>
                <!--end::Body-->
            </div>
            <!--end::لیست Widget 4-->

        </div>

        <div class="col-6">
            <!--begin::لیست Widget 4-->
            <div class="card mb-5 mb-xl-8">
                <!--begin::Header-->
                <div class="card-header border-0 pt-5">
                    <h3 class="card-title align-items-start flex-column">
                        <span class="card-label fw-bold text-dark">در سه ماه گذشته</span>
                        <span class="text-muted mt-1 fw-semibold fs-7">مشتریانی که در سه ماه اخیر خرید نکرده اند</span>
                    </h3>

                </div>
                <!--end::Header-->
                <!--begin::Body-->
                <div class="card-body pt-5">
                    <!--begin::آیتم-->
                    @foreach($shopperThreeMonth as $user)
                        <div class="d-flex align-items-sm-center mb-7">
                            <!--begin::Symbol-->
                            <div class="symbol symbol-50px me-5">
													<span class="symbol-label">
                                                        @if($user->gender==1)
                                                            <img src="{{ asset("media/svg/avatars/001-boy.svg") }}" class="h-50 align-self-center" alt="" />
                                                        @endif

                                                        @if($user->gender==2)
                                                            <img src="{{ asset("media/svg/avatars/002-girl.svg") }}" class="h-50 align-self-center" alt="" />
                                                        @endif

                                                        @if($user->gender==3)
                                                            <img src="{{ asset("media/svg/avatars/blank.svg") }}" class="h-50 align-self-center" alt="" />
                                                        @endif

													</span>
                            </div>
                            <!--end::Symbol-->
                            <!--begin::Section-->
                            <div class="d-flex align-items-center flex-row-fluid flex-wrap">
                                <div class="flex-grow-1 me-2">
                                    <a href="#" class="text-gray-800 text-hover-primary fs-6 fw-bold">{{ $user->name }}</a>
                                    <span class="text-muted fw-semibold d-block fs-7">{{ $user->phone }}</span>
                                </div>
                                <span class="badge badge-light fw-bold my-2">{{ $user->score }} امتیاز</span>
                                <span class="badge badge-light fw-bold my-2">{{ sizeof($user->shopping) }} خرید</span>
                            </div>
                            <!--end::Section-->
                        </div>
                        <!--end::آیتم-->
                    @endforeach



                </div>
                <!--end::Body-->
            </div>
            <!--end::لیست Widget 4-->

        </div>
    </div>
@endsection


@section('footer_scripts')

    <script>
        "use strict";

        // Class definition
        var KTAccountSecuritySummary = function () {
            // Private functions
            var initChart = function(tabSelector, chartSelector, data1, data2, initByDefault,bottomValues = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec']) {
                var element = document.querySelector(chartSelector);
                var height = parseInt(KTUtil.css(element, 'height'));

                if (!element) {
                    return;
                }

                var options = {
                    series: [{
                        name: 'تعداد خرید',
                        data: data1
                    }, {
                        name: 'Revenue',
                        data: data2
                    }],
                    chart: {
                        fontFamily: 'inherit',
                        type: 'bar',
                        height: height,
                        toolbar: {
                            show: false
                        }
                    },
                    plotOptions: {
                        bar: {
                            horizontal: false,
                            columnWidth: ['35%'],
                            borderRadius: 6
                        }
                    },
                    legend: {
                        show: false
                    },
                    dataLabels: {
                        enabled: false
                    },
                    stroke: {
                        show: true,
                        width: 2,
                        colors: ['transparent']
                    },
                    xaxis: {
                        categories: bottomValues,
                        axisBorder: {
                            show: false,
                        },
                        axisTicks: {
                            show: false
                        },
                        labels: {
                            style: {
                                colors: KTUtil.getCssVariableValue('--kt-gray-400'),
                                fontSize: '12px'
                            }
                        }
                    },
                    yaxis: {
                        labels: {
                            style: {
                                colors: KTUtil.getCssVariableValue('--kt-gray-400'),
                                fontSize: '12px'
                            }
                        }
                    },
                    fill: {
                        opacity: 1
                    },
                    states: {
                        normal: {
                            filter: {
                                type: 'none',
                                value: 0
                            }
                        },
                        hover: {
                            filter: {
                                type: 'none',
                                value: 0
                            }
                        },
                        active: {
                            allowMultipleDataPointsSelection: false,
                            filter: {
                                type: 'none',
                                value: 0
                            }
                        }
                    },
                    tooltip: {
                        style: {
                            fontSize: '12px'
                        },
                        y: {
                            formatter: function (val) {
                                return "" + val + ""
                            }
                        }
                    },
                    colors: [KTUtil.getCssVariableValue('--kt-primary'), KTUtil.getCssVariableValue('--kt-gray-200')],
                    grid: {
                        borderColor: KTUtil.getCssVariableValue('--kt-gray-200'),
                        strokeDashArray: 4,
                        yaxis: {
                            lines: {
                                show: true
                            }
                        }
                    }
                };

                var chart = new ApexCharts(element, options);

                var init = false;
                var tab = document.querySelector(tabSelector);

                if (initByDefault === true) {
                    setTimeout(function() {
                        chart.render();
                        init = true;
                    }, 500);
                }

                tab.addEventListener('shown.bs.tab', function (event) {
                    if (init == false) {
                        chart.render();
                        init = true;
                    }
                })
            }

            // Public methods
            return {
                init: function () {
                    let arrr = [];
                    let badNames = [];
                    let badShopCount =[];
                    @foreach($bestShoppersShopName as $b)
                        arrr.push('{{ $b }}');
                    @endforeach

                    @foreach($badestCustomers as $bad)
                        badNames.push('{{ $bad->name }}');
                        badShopCount.push('{{ sizeof($bad->shopping) }}');
                    @endforeach


                    initChart('#kt_security_summary_tab_pane_hours_agents', '#kt_shopping_summary_most_shoppers', {{ json_encode($bestShoppersShopCount) }}, [], true,arrr );
                    initChart('#kt_security_summary_tab_pane_hours_clients', '#kt_shopping_summary_less_shoppers', badShopCount, [], true, badNames );
                }
            }
        }();

        // On document ready
        KTUtil.onDOMContentLoaded(function() {
            KTAccountSecuritySummary.init();
        });

    </script>

@endsection
