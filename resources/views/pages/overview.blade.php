@extends('master')
@section('pageTitle')
دید کلی
@endsection
@section('head_scripts')


@endsection

@section('content')
    <!--begin::Navbar-->
    <div class="card mb-6 mb-xl-9">
        <div class="card-body pt-9 pb-0">
            <!--begin::Details-->
            <div class="d-flex flex-wrap flex-sm-nowrap mb-6">
                <!--begin::Image-->
                <!--<div class="d-flex flex-center flex-shrink-0 bg-light rounded w-100px h-100px w-lg-150px h-lg-150px me-7 mb-4">
                    <img class="mw-50px mw-lg-75px" src="assets/media/svg/brand-logos/volicity-9.svg" alt="image" />
                </div>-->
                <!--end::Image-->
                <!--begin::Wrapper-->
                <div class="flex-grow-1">
                    <!--begin::Head-->
                    <div class="d-flex justify-content-between align-items-start flex-wrap mb-2">
                        <!--begin::Details-->
                        <div class="d-flex flex-column">
                            <!--begin::وضعیت-->
                            <div class="d-flex align-items-center mb-1">
                                <a href="#" class="text-gray-800 text-hover-primary fs-2 fw-bold me-3">{{ Helper::get_option(Auth::user(),'brand') }}</a>
                                <span class="badge badge-light-success me-auto">درحال پردازش</span>
                            </div>
                            <!--end::وضعیت-->
                            <!--begin::توضیحات-->
                            <div class="d-flex flex-wrap fw-semibold mb-4 fs-5 text-gray-400">نمای کلی وضعیت مجموعه شما</div>
                            <!--end::توضیحات-->
                        </div>
                        <!--end::Details-->
                        <!--begin::Actions-->
                        <div class="d-flex mb-4">


                        </div>
                        <!--end::Actions-->
                    </div>
                    <!--end::Head-->
                    <!--begin::Info-->
                    <div class="d-flex flex-wrap justify-content-start">
                        <!--begin::Stats-->
                        <div class="d-flex flex-wrap">
                            <!--begin::Stat-->
                            <div class="border border-gray-300 border-dashed rounded min-w-125px py-3 px-4 me-6 mb-3">
                                <!--begin::شماره کارت-->
                                <div class="d-flex align-items-center">
                                    <div class="fs-4 fw-bold">{{ $customers }}</div>
                                </div>
                                <!--end::شماره کارت-->
                                <!--begin::Tags-->
                                <div class="fw-semibold fs-6 text-gray-400">تعداد کاربران</div>
                                <!--end::Tags-->
                            </div>
                            <!--end::Stat-->
                            <!--begin::Stat-->
                            <div class="border border-gray-300 border-dashed rounded min-w-125px py-3 px-4 me-6 mb-3">
                                <!--begin::شماره کارت-->
                                <div class="d-flex align-items-center">
                                    <div class="fs-4 fw-bold">{{ $shops }}</div>
                                </div>
                                <!--end::شماره کارت-->
                                <!--begin::Tags-->
                                <div class="fw-semibold fs-6 text-gray-400">تعداد سفارشات</div>
                                <!--end::Tags-->
                            </div>
                            <!--end::Stat-->
                            <!--begin::Stat-->
                            <div class="border border-gray-300 border-dashed rounded min-w-125px py-3 px-4 me-6 mb-3">
                                <!--begin::شماره کارت-->
                                <div class="d-flex align-items-center">
                                    <div class="fs-4 fw-bold">{{ $groups }}</div>
                                </div>
                                <!--end::شماره کارت-->
                                <!--begin::Tags-->
                                <div class="fw-semibold fs-6 text-gray-400">تعداد گروه ها</div>
                                <!--end::Tags-->
                            </div>
                            <!--end::Stat-->
                            <!--begin::Stat-->
                            <div class="border border-gray-300 border-dashed rounded min-w-125px py-3 px-4 me-6 mb-3">
                                <!--begin::شماره کارت-->
                                <div class="d-flex align-items-center">
                                    <div class="fs-4 fw-bold">{{ $services }}</div>
                                </div>
                                <!--end::شماره کارت-->
                                <!--begin::Tags-->
                                <div class="fw-semibold fs-6 text-gray-400">تعداد خدمات</div>
                                <!--end::Tags-->
                            </div>
                            <!--end::Stat-->
                            <!--begin::Stat-->
                            <div class="border border-gray-300 border-dashed rounded min-w-125px py-3 px-4 me-6 mb-3">
                                <!--begin::شماره کارت-->
                                <div class="d-flex align-items-center">
                                    <!--begin::Svg Icon | path: icons/duotune/arrows/arr065.svg-->
                                    <span class="svg-icon svg-icon-3 svg-icon-success me-2">
																<svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
																	<rect opacity="0.5" x="13" y="6" width="13" height="2" rx="1" transform="rotate(90 13 6)" fill="currentColor" />
																	<path d="M12.5657 8.56569L16.75 12.75C17.1642 13.1642 17.8358 13.1642 18.25 12.75C18.6642 12.3358 18.6642 11.6642 18.25 11.25L12.7071 5.70711C12.3166 5.31658 11.6834 5.31658 11.2929 5.70711L5.75 11.25C5.33579 11.6642 5.33579 12.3358 5.75 12.75C6.16421 13.1642 6.83579 13.1642 7.25 12.75L11.4343 8.56569C11.7467 8.25327 12.2533 8.25327 12.5657 8.56569Z" fill="currentColor" />
																</svg>
															</span>
                                    <!--end::Svg Icon-->
                                    <div class="fs-4 fw-bold" data-kt-countup="true" data-kt-countup-value="{{ $totalSum }}" >0</div>
                                </div>
                                <!--end::شماره کارت-->
                                <!--begin::Tags-->
                                <div class="fw-semibold fs-6 text-gray-400">جمع فروش کل</div>
                                <!--end::Tags-->
                            </div>
                            <!--end::Stat-->
                            <!--begin::Stat-->
                            <div class="border border-gray-300 border-dashed rounded min-w-125px py-3 px-4 me-6 mb-3">
                                <!--begin::شماره کارت-->
                                <div class="d-flex align-items-center">
                                    <!--begin::Svg Icon | path: icons/duotune/arrows/arr066.svg-->
                                    <span class="svg-icon svg-icon-3 svg-icon-success me-2">
																<svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
																	<rect opacity="0.5" x="13" y="6" width="13" height="2" rx="1" transform="rotate(90 13 6)" fill="currentColor" />
																	<path d="M12.5657 8.56569L16.75 12.75C17.1642 13.1642 17.8358 13.1642 18.25 12.75C18.6642 12.3358 18.6642 11.6642 18.25 11.25L12.7071 5.70711C12.3166 5.31658 11.6834 5.31658 11.2929 5.70711L5.75 11.25C5.33579 11.6642 5.33579 12.3358 5.75 12.75C6.16421 13.1642 6.83579 13.1642 7.25 12.75L11.4343 8.56569C11.7467 8.25327 12.2533 8.25327 12.5657 8.56569Z" fill="currentColor" />
																</svg>
															</span>
                                    <!--end::Svg Icon-->
                                    <div class="fs-4 fw-bold" data-kt-countup="true" data-kt-countup-value="{{ $monthSum }}" >
                                        0</div>
                                </div>
                                <!--end::شماره کارت-->
                                <!--begin::Tags-->
                                <div class="fw-semibold fs-6 text-gray-400">جمع فروش ماه جاری</div>
                                <!--end::Tags-->
                            </div>
                            <!--end::Stat-->
                        </div>
                        <!--end::Stats-->


                    </div>
                    <!--end::Info-->
                </div>
                <!--end::Wrapper-->
            </div>
            <!--end::Details-->
            <div class="separator"></div>
        </div>
    </div>

    <!--begin::Row-->
    <div class="row g-6 g-xl-9">
        <!--begin::Col-->
        <div class="col-lg-6">
            <!--begin::خلاصه-->
            <div class="card card-flush h-lg-100">
                <!--begin::کارت header-->
                <div class="card-header mt-6">
                    <!--begin::کارت title-->
                    <div class="card-title flex-column">
                        <h3 class="fw-bold mb-1">آنالیز کاربران بر اساس جنسیت</h3>
                        <div class="fs-6 fw-semibold text-gray-400">نسبت کل کاربران به جنسیت</div>
                    </div>
                    <!--end::کارت title-->

                </div>
                <!--end::کارت header-->
                <!--begin::کارت body-->
                <div class="card-body p-9 pt-5">
                    <!--begin::Wrapper-->
                    <div class="d-flex flex-wrap">
                        <!--begin::Chart-->
                        <div class="position-relative d-flex flex-center h-175px w-175px me-15 mb-7">
                            <div class="position-absolute translate-middle start-50 top-50 d-flex flex-column flex-center">
                                <span class="fs-2qx fw-bold">{{ $customers }}</span>
                                <span class="fs-6 fw-semibold text-gray-400">کل مشتریان</span>
                            </div>
                            <canvas id="project_overview_chart"></canvas>
                        </div>
                        <!--end::Chart-->
                        <!--begin::برچسبs-->
                        <div class="d-flex flex-column justify-content-center flex-row-fluid pe-11 mb-5" id="table-customers-by-gender">

                            <div class="d-flex fs-6 fw-semibold align-items-center mb-3">
                                <div class="bullet bg-primary me-3"></div>
                                <div class="text-gray-400">فعال</div>
                                <div class="ms-auto fw-bold text-gray-700">30</div>
                            </div>
                            <div class="d-flex fs-6 fw-semibold align-items-center mb-3">
                                <div class="bullet bg-success me-3"></div>
                                <div class="text-gray-400">کامل شد</div>
                                <div class="ms-auto fw-bold text-gray-700">45</div>
                            </div>
                            <div class="d-flex fs-6 fw-semibold align-items-center">
                                <div class="bullet bg-gray-300 me-3"></div>
                                <div class="text-gray-400">انجام شده</div>
                                <div class="ms-auto fw-bold text-gray-700">25</div>
                            </div>

                        </div>
                        <!--end::برچسبs-->
                    </div>
                    <!--end::Wrapper-->
                    <!--begin::Notice
                    <div class="notice d-flex bg-light-primary rounded border-primary border border-dashed p-6">
                        <div class="d-flex flex-stack flex-grow-1">
                            <div class="fw-semibold">
                                <div class="fs-6 text-gray-700">
                                    <a href="#" class="fw-bold me-1">دعوت .NET Collaborators</a>برای ایجاد اسکریپت های کلاس عالی .jsp برای تجارت و تجارت عالی</div>
                            </div>
                        </div>
                    </div>-->
                    <!--end::Notice-->
                </div>
                <!--end::کارت body-->
            </div>
            <!--end::خلاصه-->
        </div>
        <!--end::Col-->
        <!--begin::Col-->
        <div class="col-lg-6">
            <!--begin::خلاصه-->
            <div class="card card-flush h-lg-100">
                <!--begin::کارت header-->
                <div class="card-header mt-6">
                    <!--begin::کارت title-->
                    <div class="card-title flex-column">
                        <h3 class="fw-bold mb-1">آنالیز کاربران بر اساس سن</h3>
                        <div class="fs-6 fw-semibold text-gray-400">نسبت کل کاربران به بازه سنی</div>
                    </div>
                    <!--end::کارت title-->

                </div>
                <!--end::کارت header-->
                <!--begin::کارت body-->
                <div class="card-body p-9 pt-5">
                    <!--begin::Wrapper-->
                    <div class="d-flex flex-wrap">
                        <!--begin::Chart-->
                        <div class="position-relative d-flex flex-center h-175px w-175px me-15 mb-7">
                            <div class="position-absolute translate-middle start-50 top-50 d-flex flex-column flex-center">
                                <span class="fs-2qx fw-bold">{{ $customers }}</span>
                                <span class="fs-6 fw-semibold text-gray-400">کل مشتریان</span>
                            </div>
                            <canvas id="project_overview_chart_age"></canvas>
                        </div>
                        <!--end::Chart-->
                        <!--begin::برچسبs-->
                        <div class="d-flex flex-column justify-content-center flex-row-fluid pe-11 mb-5" id="table-customers-by-age">


                        </div>
                        <!--end::برچسبs-->
                    </div>
                    <!--end::Wrapper-->
                    <!--begin::Notice
                    <div class="notice d-flex bg-light-primary rounded border-primary border border-dashed p-6">
                        <div class="d-flex flex-stack flex-grow-1">
                            <div class="fw-semibold">
                                <div class="fs-6 text-gray-700">
                                    <a href="#" class="fw-bold me-1">دعوت .NET Collaborators</a>برای ایجاد اسکریپت های کلاس عالی .jsp برای تجارت و تجارت عالی</div>
                            </div>
                        </div>
                    </div>-->
                    <!--end::Notice-->
                </div>
                <!--end::کارت body-->
            </div>
            <!--end::خلاصه-->
        </div>
        <!--end::Col-->
    </div>
@endsection


@section('footer_scripts')
    <script src="{{ asset('js/custom/apps/projects/project/project.js') }}"></script>
@endsection
