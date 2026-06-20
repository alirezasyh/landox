@extends('master')
@section('pageTitle')
    پروفایل مشتری
@endsection
<?php
$m=[];
foreach ($templates as $t){
    $m[$t->id]=explode("-",$t->text)[0];
}
?>
@section('content')
    <!--begin::Navbar-->
    <div class="card mb-5 mb-xl-10">
        <div class="card-body pt-9 pb-0">
            <!--begin::Details-->
            <div class="d-flex flex-wrap flex-sm-nowrap mb-3">
                <!--begin: Pic-->
                <div class="me-7 mb-4">
                    <div class="symbol symbol-100px symbol-lg-160px symbol-fixed position-relative">
                        @if($customer->gender == 1)
                        <img src="{{ asset('media/svg/avatars/001-boy.svg') }}" alt="image" />
                        @elseif($customer->gender == 2)
                            <img src="{{ asset('media/svg/avatars/002-girl.svg') }}" alt="image" />
                        @else
                            <img src="{{ asset('media/svg/avatars/blank.svg') }}" alt="image" />
                        @endif

                        <div class="position-absolute translate-middle bottom-0 start-100 mb-6 bg-success rounded-circle border border-4 border-body h-20px w-20px"></div>
                    </div>
                </div>
                <!--end::Pic-->
                <!--begin::Info-->
                <div class="flex-grow-1">
                    <!--begin::Title-->
                    <div class="d-flex justify-content-between align-items-start flex-wrap mb-2">
                        <!--begin::user-->
                        <div class="d-flex flex-column">
                            <!--begin::نام-->
                            <div class="d-flex align-items-center mb-2">
                                <a href="#" class="text-gray-900 text-hover-primary fs-2 fw-bold me-1">{{ $customer->name }}</a>
                                <a href="#">
                                    <!--begin::Svg Icon | path: icons/duotune/general/gen026.svg-->
                                    <span class="svg-icon svg-icon-1 svg-icon-primary">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="24px" height="24px" viewBox="0 0 24 24">
                                            <path d="M10.0813 3.7242C10.8849 2.16438 13.1151 2.16438 13.9187 3.7242V3.7242C14.4016 4.66147 15.4909 5.1127 16.4951 4.79139V4.79139C18.1663 4.25668 19.7433 5.83365 19.2086 7.50485V7.50485C18.8873 8.50905 19.3385 9.59842 20.2758 10.0813V10.0813C21.8356 10.8849 21.8356 13.1151 20.2758 13.9187V13.9187C19.3385 14.4016 18.8873 15.491 19.2086 16.4951V16.4951C19.7433 18.1663 18.1663 19.7433 16.4951 19.2086V19.2086C15.491 18.8873 14.4016 19.3385 13.9187 20.2758V20.2758C13.1151 21.8356 10.8849 21.8356 10.0813 20.2758V20.2758C9.59842 19.3385 8.50905 18.8873 7.50485 19.2086V19.2086C5.83365 19.7433 4.25668 18.1663 4.79139 16.4951V16.4951C5.1127 15.491 4.66147 14.4016 3.7242 13.9187V13.9187C2.16438 13.1151 2.16438 10.8849 3.7242 10.0813V10.0813C4.66147 9.59842 5.1127 8.50905 4.79139 7.50485V7.50485C4.25668 5.83365 5.83365 4.25668 7.50485 4.79139V4.79139C8.50905 5.1127 9.59842 4.66147 10.0813 3.7242V3.7242Z" fill="currentColor" />
                                            <path d="M14.8563 9.1903C15.0606 8.94984 15.3771 8.9385 15.6175 9.14289C15.858 9.34728 15.8229 9.66433 15.6185 9.9048L11.863 14.6558C11.6554 14.9001 11.2876 14.9258 11.048 14.7128L8.47656 12.4271C8.24068 12.2174 8.21944 11.8563 8.42911 11.6204C8.63877 11.3845 8.99996 11.3633 9.23583 11.5729L11.3706 13.4705L14.8563 9.1903Z" fill="white" />
                                        </svg>
                                    </span>
                                    <!--end::Svg Icon-->
                                </a>
                                @if($customer->gender == 1)
                                <a href="#" class="btn btn-sm btn-light-primary fw-bold ms-2 fs-8 py-1 px-3" data-bs-toggle="modal" data-bs-target="#kt_modal_upgrade_plan">آقا</a>
                                @elseif($customer->gender == 2)
                                    <a href="#" class="btn btn-sm btn-light-success fw-bold ms-2 fs-8 py-1 px-3" data-bs-toggle="modal" data-bs-target="#kt_modal_upgrade_plan">خانم</a>
                                @else
                                    <a href="#" class="btn btn-sm btn-light-warning fw-bold ms-2 fs-8 py-1 px-3" data-bs-toggle="modal" data-bs-target="#kt_modal_upgrade_plan">نامشخص</a>

                                @endif
                            </div>
                            <!--end::نام-->
                            <!--begin::Info-->
                            <div class="d-flex flex-wrap fw-semibold fs-6 mb-4 pe-2">
                                <a href="#" class="d-flex align-items-center text-gray-400 text-hover-primary me-5 mb-2">
                                    <!--begin::Svg Icon | path: icons/duotune/communication/com006.svg-->
                                    <span class="svg-icon svg-icon-4 me-1">
															<svg width="18" height="18" viewBox="0 0 18 18" fill="none" xmlns="http://www.w3.org/2000/svg">
																<path opacity="0.3" d="M16.5 9C16.5 13.125 13.125 16.5 9 16.5C4.875 16.5 1.5 13.125 1.5 9C1.5 4.875 4.875 1.5 9 1.5C13.125 1.5 16.5 4.875 16.5 9Z" fill="currentColor" />
																<path d="M9 16.5C10.95 16.5 12.75 15.75 14.025 14.55C13.425 12.675 11.4 11.25 9 11.25C6.6 11.25 4.57499 12.675 3.97499 14.55C5.24999 15.75 7.05 16.5 9 16.5Z" fill="currentColor" />
																<rect x="7" y="6" width="4" height="4" rx="2" fill="currentColor" />
															</svg>
														</span>
                                    <!--end::Svg Icon-->تولد:{{ $customer->birthday ? Helper::toJalaliCustom($customer->birthday) : '' }}</a>

                                    <a href="#" class="d-flex align-items-center text-gray-400 text-hover-primary me-5 mb-2">
                                        <!--begin::Svg Icon | path: icons/duotune/communication/com006.svg-->
                                        <span class="svg-icon svg-icon-4 me-1">
															<svg width="18" height="18" viewBox="0 0 18 18" fill="none" xmlns="http://www.w3.org/2000/svg">
																<path opacity="0.3" d="M16.5 9C16.5 13.125 13.125 16.5 9 16.5C4.875 16.5 1.5 13.125 1.5 9C1.5 4.875 4.875 1.5 9 1.5C13.125 1.5 16.5 4.875 16.5 9Z" fill="currentColor" />
																<path d="M9 16.5C10.95 16.5 12.75 15.75 14.025 14.55C13.425 12.675 11.4 11.25 9 11.25C6.6 11.25 4.57499 12.675 3.97499 14.55C5.24999 15.75 7.05 16.5 9 16.5Z" fill="currentColor" />
																<rect x="7" y="6" width="4" height="4" rx="2" fill="currentColor" />
															</svg>
														</span>
                                        <!--end::Svg Icon-->کد کاربر:{{ $customer->id }}</a>

                                <a href="#" class="d-flex align-items-center text-gray-400 text-hover-primary mb-2">
                                    <!--begin::Svg Icon | path: icons/duotune/communication/com011.svg-->
                                    <span class="svg-icon svg-icon-4 me-1">
															<svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
																<path opacity="0.3" d="M21 19H3C2.4 19 2 18.6 2 18V6C2 5.4 2.4 5 3 5H21C21.6 5 22 5.4 22 6V18C22 18.6 21.6 19 21 19Z" fill="currentColor" />
																<path d="M21 5H2.99999C2.69999 5 2.49999 5.10005 2.29999 5.30005L11.2 13.3C11.7 13.7 12.4 13.7 12.8 13.3L21.7 5.30005C21.5 5.10005 21.3 5 21 5Z" fill="currentColor" />
															</svg>
														</span>
                                    <!--end::Svg Icon-->{{ $customer->phone }}</a>
                            </div>
                            <!--end::Info-->
                        </div>
                        <!--end::user-->
                        <!--begin::Actions-->
                        <div class="d-flex my-4">

                            <a href="#" class="btn btn-sm btn-primary me-2" onclick="sendNum('{{ $customer->phone }}','{{ $customer->name }}')" data-bs-toggle="modal" data-bs-target="#kt_modal_sendSms">ارسال پیامک</a>
                            <!--begin::Menu-->
                            <div class="me-0">
                                <button class="btn btn-sm btn-icon btn-bg-light btn-active-color-primary" data-kt-menu-trigger="click" data-kt-menu-placement="bottom-end">
                                    <i class="bi bi-three-dots fs-3"></i>
                                </button>
                                <!--begin::Menu 3-->
                                <div class="menu menu-sub menu-sub-dropdown menu-column menu-rounded menu-gray-800 menu-state-bg-light-primary fw-semibold w-200px py-3" data-kt-menu="true">
                                    <!--begin::Heading-->
                                    <div class="menu-item px-3">
                                        <div class="menu-content text-muted pb-2 px-3 fs-7 text-uppercase">کنترل ها</div>
                                    </div>
                                    <!--end::Heading-->
                                    <!--begin::Menu item-->
                                    <div class="menu-item px-3">
                                        <a href="#" class="menu-link px-3" onclick="fixTitle('{{ $customer->id }}','{{ $customer->phone }}','{{ $customer->name }}')" data-bs-toggle="modal" data-bs-target="#kt_modal_addShopping">ثبت خرید</a>
                                    </div>
                                    <!--end::Menu item-->
                                    <!--begin::Menu item-->
                                    <div class="menu-item px-3">
                                        <a href="#" class="menu-link flex-stack px-3" onclick="getUserData('{{ $customer->id }}','{{ $customer->name }}','{{ $customer->gender }}','{{ $customer->birthday }}')" data-bs-toggle="modal" data-bs-target="#kt_modal_edituser">ویرایش
                                            </a>
                                    </div>
                                    <!--end::Menu item-->
                                    <!--begin::Menu item-->
                                    <div class="menu-item px-3">
                                        <a href="#" class="menu-link px-3"  onclick="openConfrimDialUser('{{ $customer->id }}')">حذف</a>
                                    </div>
                                    <!--end::Menu item-->
                                </div>
                                <!--end::Menu 3-->
                            </div>
                            <!--end::Menu-->
                        </div>
                        <!--end::Actions-->
                    </div>
                    <!--end::Title-->
                    <!--begin::Stats-->
                    <div class="d-flex flex-wrap flex-stack">
                        <!--begin::Wrapper-->
                        <div class="d-flex flex-column flex-grow-1 pe-8">
                            <!--begin::Stats-->
                            <div class="d-flex flex-wrap">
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
                                        <div class="fs-2 fw-bold" data-kt-countup="true" data-kt-countup-value="{{ $sum }}" >0</div>
                                    </div>
                                    <!--end::شماره کارت-->
                                    <!--begin::Tags-->
                                    <div class="fw-semibold fs-6 text-gray-400">درآمد</div>
                                    <!--end::Tags-->
                                </div>
                                <!--end::Stat-->
                                <!--begin::Stat-->
                                <div class="border border-gray-300 border-dashed rounded min-w-125px py-3 px-4 me-6 mb-3">
                                    <!--begin::شماره کارت-->
                                    <div class="d-flex align-items-center">
                                        <!--begin::Svg Icon | path: icons/duotune/arrows/arr065.svg-->
                                        <span class="svg-icon svg-icon-3 svg-icon-danger me-2">
																	<svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
																		<rect opacity="0.5" x="11" y="18" width="13" height="2" rx="1" transform="rotate(-90 11 18)" fill="currentColor" />
																		<path d="M11.4343 15.4343L7.25 11.25C6.83579 10.8358 6.16421 10.8358 5.75 11.25C5.33579 11.6642 5.33579 12.3358 5.75 12.75L11.2929 18.2929C11.6834 18.6834 12.3166 18.6834 12.7071 18.2929L18.25 12.75C18.6642 12.3358 18.6642 11.6642 18.25 11.25C17.8358 10.8358 17.1642 10.8358 16.75 11.25L12.5657 15.4343C12.2533 15.7467 11.7467 15.7467 11.4343 15.4343Z" fill="currentColor" />
																	</svg>
																</span>
                                        <!--end::Svg Icon-->
                                        <div class="fs-2 fw-bold" data-kt-countup="true" data-kt-countup-value="{{ $count }}">0</div>
                                    </div>
                                    <!--end::شماره کارت-->
                                    <!--begin::Tags-->
                                    <div class="fw-semibold fs-6 text-gray-400">خرید ها</div>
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
                                        <div class="fs-2 fw-bold">{{ $last_order }}</div>
                                    </div>
                                    <!--end::شماره کارت-->
                                    <!--begin::Tags-->
                                    <div class="fw-semibold fs-6 text-gray-400">تاریخ آخرین سفارش</div>
                                    <!--end::Tags-->
                                </div>
                                <!--end::Stat-->
                            </div>
                            <!--end::Stats-->
                        </div>
                        <!--end::Wrapper-->
                        <!--begin::پردازش-->
                        <div class="d-flex align-items-center w-200px w-sm-300px flex-column mt-3">
                            <div class="d-flex justify-content-between w-100 mt-auto mb-2">
                                <span class="fw-semibold fs-6 text-gray-400">تکمیل پروفایل</span>
                                <span class="fw-bold fs-6">{{ $profilePercent }}%</span>
                            </div>
                            <div class="h-5px mx-3 w-100 bg-light mb-3">
                                <div class="bg-success rounded h-5px" role="progressbar" style="width: {{ $profilePercent }}%;" aria-valuenow="{{ $profilePercent }}" aria-valuemin="0" aria-valuemax="100"></div>
                            </div>
                        </div>
                        <!--end::پردازش-->
                    </div>
                    <!--end::Stats-->
                </div>
                <!--end::Info-->
            </div>
            <!--end::Details-->
        </div>
    </div>

    <!--begin::کارت-->
    <div class="card">
        <!--begin::کارت header-->
        <div class="card-header border-0 pt-6">
            <!--begin::کارت title-->
            <div class="card-title">
                <!--begin::جستجو-->
                <div class="d-flex align-items-center position-relative my-1">
                    <!--begin::Svg Icon | path: icons/duotune/general/gen021.svg-->
                    <span class="svg-icon svg-icon-1 position-absolute ms-6">
												<svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
													<rect opacity="0.5" x="17.0365" y="15.1223" width="8.15546" height="2" rx="1" transform="rotate(45 17.0365 15.1223)" fill="currentColor" />
													<path d="M11 19C6.55556 19 3 15.4444 3 11C3 6.55556 6.55556 3 11 3C15.4444 3 19 6.55556 19 11C19 15.4444 15.4444 19 11 19ZM11 5C7.53333 5 5 7.53333 5 11C5 14.4667 7.53333 17 11 17C14.4667 17 17 14.4667 17 11C17 7.53333 14.4667 5 11 5Z" fill="currentColor" />
												</svg>
											</span>
                    <!--end::Svg Icon-->
                    <input type="text" data-kt-user-table-filter="search" name="search" data-kt-filter="search" class="form-control form-control-solid w-250px ps-14" placeholder="جستجو" />
                </div>
                <!--end::جستجو-->
            </div>
            <!--begin::کارت title-->
            <!--begin::کارت toolbar-->
            <div class="card-toolbar">
                <!--begin::Toolbar-->
                <div class="d-flex justify-content-end" data-kt-user-table-toolbar="base">
                    <!--begin::فیلتر-->
                    <button type="button" class="btn btn-light-primary me-3" data-kt-menu-trigger="click" data-kt-menu-placement="bottom-end">
                        <!--begin::Svg Icon | path: icons/duotune/general/gen031.svg-->
                        <span class="svg-icon svg-icon-2">
												<svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
													<path d="M19.0759 3H4.72777C3.95892 3 3.47768 3.83148 3.86067 4.49814L8.56967 12.6949C9.17923 13.7559 9.5 14.9582 9.5 16.1819V19.5072C9.5 20.2189 10.2223 20.7028 10.8805 20.432L13.8805 19.1977C14.2553 19.0435 14.5 18.6783 14.5 18.273V13.8372C14.5 12.8089 14.8171 11.8056 15.408 10.964L19.8943 4.57465C20.3596 3.912 19.8856 3 19.0759 3Z" fill="currentColor" />
												</svg>
											</span>
                        <!--end::Svg Icon-->فیلتر</button>
                    <!--begin::Menu 1-->
                    <div class="menu menu-sub menu-sub-dropdown w-300px w-md-325px" data-kt-menu="true">
                        <!--begin::Header-->
                        <div class="px-7 py-5">
                            <div class="fs-5 text-dark fw-bold">فیلتر تاریخچه خرید</div>
                        </div>
                        <!--end::Header-->
                        <!--begin::Separator-->
                        <div class="separator border-gray-200"></div>
                        <!--end::Separator-->
                        <!--begin::Content-->
                        <div class="px-7 py-5" data-kt-user-table-filter="form">
                            <form method="get">
                                <!--begin::Input group-->
                                <div class="mb-10">
                                    <label class="form-label fs-6 fw-semibold">وضعیت ارسال:</label>
                                    <select class="form-select form-select-solid fw-bold" name="sort_by_sms" data-kt-select2="true" data-placeholder="انتخاب گزینه" data-allow-clear="true" data-kt-user-table-filter="role" data-hide-search="true">
                                        <option></option>
                                        <option value="2">همه</option>
                                        <option value="1">ارسال شده</option>
                                        <option value="0">ارسال نشده</option>
                                    </select>
                                </div>
                                <!--end::Input group-->
                                <!--begin::Input group-->
                                <div class="mb-10">
                                    <label class="form-label fs-6 fw-semibold">مبلغ کمتر از:</label>
                                    <input type="number" class="form-control" name="sort_by_startPriceLower"/>
                                </div>
                                <!--end::Input group-->
                                <!--begin::Input group-->
                                <div class="mb-10">
                                    <label class="form-label fs-6 fw-semibold">مبلغ بیشتر از:</label>
                                    <input type="number" class="form-control" name="sort_by_startPriceHigher"/>
                                </div>
                                <!--end::Input group-->

                                <!--begin::Actions-->
                                <div class="d-flex justify-content-end">
                                    <button type="reset" class="btn btn-light btn-active-light-primary fw-semibold me-2 px-6" data-kt-menu-dismiss="true" data-kt-user-table-filter="reset">ریست</button>
                                    <button type="submit" class="btn btn-primary fw-semibold px-6" data-kt-menu-dismiss="true" data-kt-user-table-filter="filter">تایید</button>
                                </div>
                                <!--end::Actions-->
                            </form>
                        </div>
                        <!--end::Content-->
                    </div>
                    <!--end::Menu 1-->
                    <!--end::فیلتر-->
                    <!--begin::خروجی-->
                    <button type="button" class="btn btn-light-primary me-3" data-bs-toggle="modal" data-bs-target="#kt_modal_export_کاربران">
                        <!--begin::Svg Icon | path: icons/duotune/arrows/arr078.svg-->
                        <span class="svg-icon svg-icon-2">
												<svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
													<rect opacity="0.3" x="12.75" y="4.25" width="12" height="2" rx="1" transform="rotate(90 12.75 4.25)" fill="currentColor" />
													<path d="M12.0573 6.11875L13.5203 7.87435C13.9121 8.34457 14.6232 8.37683 15.056 7.94401C15.4457 7.5543 15.4641 6.92836 15.0979 6.51643L12.4974 3.59084C12.0996 3.14332 11.4004 3.14332 11.0026 3.59084L8.40206 6.51643C8.0359 6.92836 8.0543 7.5543 8.44401 7.94401C8.87683 8.37683 9.58785 8.34458 9.9797 7.87435L11.4427 6.11875C11.6026 5.92684 11.8974 5.92684 12.0573 6.11875Z" fill="currentColor" />
													<path opacity="0.3" d="M18.75 8.25H17.75C17.1977 8.25 16.75 8.69772 16.75 9.25C16.75 9.80228 17.1977 10.25 17.75 10.25C18.3023 10.25 18.75 10.6977 18.75 11.25V18.25C18.75 18.8023 18.3023 19.25 17.75 19.25H5.75C5.19772 19.25 4.75 18.8023 4.75 18.25V11.25C4.75 10.6977 5.19771 10.25 5.75 10.25C6.30229 10.25 6.75 9.80228 6.75 9.25C6.75 8.69772 6.30229 8.25 5.75 8.25H4.75C3.64543 8.25 2.75 9.14543 2.75 10.25V19.25C2.75 20.3546 3.64543 21.25 4.75 21.25H18.75C19.8546 21.25 20.75 20.3546 20.75 19.25V10.25C20.75 9.14543 19.8546 8.25 18.75 8.25Z" fill="currentColor" />
												</svg>
											</span>
                        <!--end::Svg Icon-->خروجی</button>
                    <!--end::خروجی-->

                </div>
                <!--end::Toolbar-->
                <!--begin::گروه actions-->
                <div class="d-flex justify-content-end align-items-center d-none" data-kt-user-table-toolbar="selected">
                    <div class="fw-bold me-5">
                        <span class="me-2" data-kt-user-table-select="selected_count"></span>انتخاب شده</div>
                    <button type="button" class="btn btn-danger" data-kt-user-table-select="delete_selected">حذف انتخاب شده</button>
                </div>
                <!--end::گروه actions-->
                <!--begin::Modal - Adjust تعادل-->
                <div class="modal fade" id="kt_modal_export_کاربران" tabindex="-1" aria-hidden="true">
                    <!--begin::Modal dialog-->
                    <div class="modal-dialog modal-dialog-centered mw-650px">
                        <!--begin::Modal content-->
                        <div class="modal-content">
                            <!--begin::Modal header-->
                            <div class="modal-header">
                                <!--begin::Modal title-->
                                <h2 class="fw-bold">خروجی کاربران</h2>
                                <!--end::Modal title-->
                                <!--begin::Close-->
                                <div class="btn btn-icon btn-sm btn-active-icon-primary" data-kt-users-modal-action="close">
                                    <!--begin::Svg Icon | path: icons/duotune/arrows/arr061.svg-->
                                    <span class="svg-icon svg-icon-1">
                                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <rect opacity="0.5" x="6" y="17.3137" width="16" height="2" rx="1" transform="rotate(-45 6 17.3137)" fill="currentColor" />
                                            <rect x="7.41422" y="6" width="16" height="2" rx="1" transform="rotate(45 7.41422 6)" fill="currentColor" />
                                        </svg>
                                    </span>
                                    <!--end::Svg Icon-->
                                </div>
                                <!--end::Close-->
                            </div>
                            <!--end::Modal header-->
                            <!--begin::Modal body-->
                            <div class="modal-body scroll-y mx-5 mx-xl-15 my-7">

                                <!--begin::Input group-->
                                <div class="fv-row mb-10">
                                    <!--begin::Tags-->
                                    <label class="required fs-6 fw-semibold form-label mb-2">انتخاب فرمت خروجی:</label>

                                </div>
                                <div id="kt_datatable_shopping_export_menu" class="align-center menu-state-bg-light-primary fw-semibold fs-7 py-4">

                                    <button class="btn btn-primary" style="width:100%" data-kt-export="excel">
                                        خروجی اکسل
                                    </button>

                                    <button class="btn btn-primary mt-4" style="width:100%" data-kt-export="csv">
                                        خروجی csv
                                    </button>

                                    <button class="btn btn-primary mt-4" style="width:100%" data-kt-export="pdf">
                                        خروجی پی دی اف
                                    </button>

                                    <div id="kt_datatable_shopping_buttons" class="d-none"></div>
                                </div>

                            </div>
                            <!--end::Modal body-->
                        </div>
                        <!--end::Modal content-->
                    </div>
                    <!--end::Modal dialog-->
                </div>
                <!--end::Modal - کارت جدید-->

            </div>
            <!--end::کارت toolbar-->
        </div>
        <!--end::کارت header-->
        <!--begin::کارت body-->
        <div class="card-body py-4">
            <!--begin::Table-->
            <table class="table align-middle table-row-dashed fs-6 gy-5" id="kt_datatable_shopping">
                <!--begin::Table head-->
                <thead>
                <!--begin::Table row-->
                <tr class="text-start text-muted fw-bold fs-7 text-uppercase gs-0">
                    <th class="min-w-125px">نام کاربر</th>
                    <th class="min-w-125px">متن پیامک</th>
                    <th class="min-w-125px">وضعیت ارسال پیامک</th>
                    <th class="min-w-125px">مبلغ خرید </th>
                    <th class="min-w-125px">تاریخ ثبت</th>
                    <th class="text-end min-w-100px">عملیات</th>
                </tr>
                <!--end::Table row-->
                </thead>
                <!--end::Table head-->
                <!--begin::Table body-->
                <tbody class="text-gray-600 fw-semibold">
                <!--begin::Table row-->
                @foreach($customer->shopping as $c)
                    <!--begin::Table row-->
                    <tr>

                        <!--begin::کاربر=-->
                            <td class="d-flex align-items-center">
                                <!--begin:: آواتار -->
                                <div class="symbol symbol-circle symbol-50px overflow-hidden me-3">
                                    <a href="#">
                                        <div class="symbol-label fs-3 bg-light-danger text-danger">{{ substr($customer->name,0,2) }}</div>
                                    </a>
                                </div>
                                <!--end::Avatar-->
                                <!--begin::کاربر details-->
                                <div class="d-flex flex-column">
                                    <a href="#" class="text-gray-800 text-hover-primary mb-1">{{ $customer->name }}</a>
                                    <span>{{ $customer->phone }}</span>
                                </div>
                                <!--begin::کاربر details-->
                            </td>
                            <!--end::کاربر=-->

                    <!--begin::سطح دسترسی=-->
                        <td>
                            {{ $c->sms_text }}
                        </td>
                        <!--end::سطح دسترسی=-->
                        <!--begin::اخرین ورود=-->
                        <td>
                            @if(!$c->sms)
                                <div class="badge badge-light-danger fw-bold">
                                    ارسال نشده است
                                </div>
                            @else
                                <div class="badge badge-light-success fw-bold">
                                    ارسال شده است
                                </div>
                            @endif
                        </td>
                        <!--end::اخرین ورود=-->
                        <!--begin::Two step=-->
                        <td>
                            {{ $c->price }}
                        </td>
                        <!--end::Two step=-->
                        <!--begin::پیوستنed-->
                        <td>{{ Helper::toJalaliCustom(explode(" ",$c->created_at)[0])." ".explode(" ",$c->created_at)[1] }}</td>
                        <!--begin::پیوستنed-->
                        <!--begin::عملیات=-->
                        <td class="text-end">
                            <a href="#" class="btn btn-light btn-active-light-primary btn-sm" data-kt-menu-trigger="click" data-kt-menu-placement="bottom-end">عملیات
                                <!--begin::Svg Icon | path: icons/duotune/arrows/arr072.svg-->
                                <span class="svg-icon svg-icon-5 m-0">
														<svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
															<path d="M11.4343 12.7344L7.25 8.55005C6.83579 8.13583 6.16421 8.13584 5.75 8.55005C5.33579 8.96426 5.33579 9.63583 5.75 10.05L11.2929 15.5929C11.6834 15.9835 12.3166 15.9835 12.7071 15.5929L18.25 10.05C18.6642 9.63584 18.6642 8.96426 18.25 8.55005C17.8358 8.13584 17.1642 8.13584 16.75 8.55005L12.5657 12.7344C12.2533 13.0468 11.7467 13.0468 11.4343 12.7344Z" fill="currentColor" />
														</svg>
													</span>
                                <!--end::Svg Icon--></a>
                            <!--begin::Menu-->
                            <div class="menu menu-sub menu-sub-dropdown menu-column menu-rounded menu-gray-600 menu-state-bg-light-primary fw-semibold fs-7 w-125px py-4" data-kt-menu="true">
                                <!--begin::Menu item-->
                                <div class="menu-item px-3">
                                    <a href="#" class="menu-link px-3" onclick="getShopHistoryData('{{ $c->id }}',`{{ $c->sms_text }}`,'{{ $c->sms }}','{{ $c->price }}')" data-bs-toggle="modal" data-bs-target="#kt_modal_editShopHistory">ویرایش</a>
                                </div>
                                <!--end::Menu item-->
                                <!--begin::Menu item-->
                                <div class="menu-item px-3">
                                    <a href="#" class="menu-link px-3" onclick="openConfrimDial('{{ $c->id }}')" data-kt-users-table-filter="delete_row">حذف</a>
                                </div>
                                <!--end::Menu item-->
                            </div>
                            <!--end::Menu-->
                        </td>
                        <!--end::عملیات=-->
                    </tr>
                    <!--end::Table row-->
                @endforeach
                </tbody>
                <!--end::Table body-->
            </table>
            <!--end::Table-->
        </div>
        <!--end::کارت body-->
    </div>
    <!--end::کارت-->

    <div class="modal fade" id="kt_modal_editShopHistory" tabindex="-1" aria-hidden="true">
        <!--begin::Modal dialog-->
        <div class="modal-dialog modal-dialog-centered mw-900px">
            <!--begin::Modal content-->
            <div class="modal-content">
                <!--begin::Modal header-->
                <div class="modal-header">
                    <h2>ویرایش کاربر</h2>
                </div>

                <div class="modal-body py-lg-10 px-lg-10">
                    <form method="post" action="{{ route('editShoppingHistory') }}">
                        {{ csrf_field() }}

                        <input type="hidden" name="sid" id="sid"/>
                        <div class="notice d-flex bg-light-primary rounded border-primary border border-dashed p-6">
                            <div class="d-flex flex-stack flex-grow-1">
                                <div class="fw-semibold">
                                    <div class="fs-6 text-gray-700">
                                        برای پیامک ثبت خرید متغییر هایی به صورت رزرو وجود دارد که به شرح مقابل است {0} برای نام مشتری٬ {1} برای مبلغ خرید و {2} برای شماره تلفن مشتری</div>
                                </div>
                            </div>
                        </div>
                        <!--begin::Input group-->
                        <div class="fv-row mb-10">
                            <!--begin::Tags-->
                            <label class="required fs-5 fw-semibold mb-2">متن پیامک</label>
                            <!--end::Tags-->
                            <!--begin::Input-->
                            <textarea type="text" class="form-control form-control-lg form-control-solid" name="sms_text" id="sms_text" placeholder="" disabled></textarea>
                            <!--end::Input-->
                        </div>
                        <!--end::Input group-->
                        <div class="row mb-6">
                            <!--begin::Tags-->
                            <label class="col-lg-12 col-form-label required fw-semibold fs-6">وضعیت ارسال
                            </label>
                            <!--end::Tags-->
                            <!--begin::Col-->
                            <div class="col-lg-4 fv-row">
                                ارسال شده
                                <input type="radio"  onclick="fill_text_withOldOne()" name="sms_status" value="1" class="form-check-input" />
                            </div>
                            <!--end::Col-->
                            <div class="col-lg-4 fv-row">
                                ارسال نشده
                                <input type="radio" onclick="fill_text_withOldOne()" name="sms_status" value="0" class="form-check-input" />
                            </div>
                            <!--end::Col-->
                            <div class="col-lg-4 fv-row">
                                دوباره ارسال کن
                                <input type="radio" onclick="fill_text_withShopping()" name="sms_status" value="3" class="form-check-input" />
                            </div>
                            <!--end::Col-->
                        </div>
                        <!--begin::Input group-->
                        <div class="fv-row mb-10">
                            <!--begin::Tags-->
                            <label class="required fs-5 fw-semibold mb-2">قیمت</label>
                            <!--end::Tags-->
                            <!--begin::Input-->
                            <input type="number" class="form-control form-control-lg form-control-solid" name="price" id="price" placeholder=""/>
                            <!--end::Input-->
                        </div>
                        <!--end::Input group-->

                        <!--begin::عملیات buttons-->
                        <div class="row py-5">
                            <div class="col-md-12">
                                <!--begin::Button-->
                                <button type="submit" data-kt-ecommerce-settings-type="submit" class="btn btn-primary" style="width: 100%;">
                                    <span class="indicator-label">ثبت</span>
                                </button>

                            </div>
                        </div>
                        <!--end::عملیات buttons-->
                        <script>
                            var sms_text;
                            function getShopHistoryData(id,text,sms_status,price){
                                sms_text = text;
                                document.getElementById('sid').value = id;
                                document.getElementById('sms_text').innerHTML = text;
                                let statuses = document.getElementsByName('sms_status');
                                statuses.forEach(function (val){
                                    if(val.value==sms_status){
                                        val.checked=true;
                                    }
                                });
                                //document.getElementsByName('gender')[gender-1].checked = true;

                                document.getElementById('price').value = price;
                            }

                            function fill_text_withShopping() {
                                document.getElementById('sms_text').innerHTML = `{{ Helper::get_option(Auth::user(),'shopping_text') }}`;
                            }

                            function fill_text_withOldOne(text){
                                document.getElementById('sms_text').innerHTML = sms_text;
                            }
                        </script>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
        function openConfrimDial(id) {
            Swal.fire({
                text: "آیا از حذف این سابقه خرید مطمئنید؟",
                icon: "error",
                buttonsStyling: false,
                confirmButtonText: "بله٬ حذف کن",
                customClass: {
                    confirmButton: "btn btn-light"
                }
            }).then(function () {
                //KTUtil.scrollTop();
                $.post('{{ route('deleteShopingHistory') }}',{ '_token': '{{ csrf_token() }}' ,'sid':id },function (data,e) {
                    //window.location.reload();
                    toastr.options = {
                        "closeButton": false,
                        "debug": false,
                        "newestOnTop": false,
                        "progressBar": false,
                        "positionClass": "toastr-top-right",
                        "preventDuplicates": false,
                        "onclick": null,
                        "showDuration": "300",
                        "hideDuration": "1000",
                        "timeOut": "5000",
                        "extendedTimeOut": "1000",
                        "showEasing": "swing",
                        "hideEasing": "linear",
                        "showMethod": "fadeIn",
                        "hideMethod": "fadeOut"
                    };

                    toastr.info('رکورد مورد نظر حذف شد');
                    setTimeout(() => {
                        document.location.reload();
                    }, 1500);
                });

            });
        }
    </script>

    <div class="modal fade" id="kt_modal_edituser" tabindex="-1" aria-hidden="true">
        <!--begin::Modal dialog-->
        <div class="modal-dialog modal-dialog-centered mw-900px">
            <!--begin::Modal content-->
            <div class="modal-content">
                <!--begin::Modal header-->
                <div class="modal-header">
                    <h2>ویرایش کاربر</h2>
                </div>

                <div class="modal-body py-lg-10 px-lg-10">
                    <form method="post" action="{{ route('customersUpdate') }}">
                        {{ csrf_field() }}

                        <input type="hidden" name="cid" id="cid"/>

                        <!--begin::Input group-->
                        <div class="fv-row mb-10">
                            <!--begin::Tags-->
                            <label class="required fs-5 fw-semibold mb-2">نام و نام خانوادگی</label>
                            <!--end::Tags-->
                            <!--begin::Input-->
                            <input type="text" class="form-control form-control-lg form-control-solid" name="name" id="fullname" placeholder=""/>
                            <!--end::Input-->
                        </div>
                        <!--end::Input group-->
                        <div class="row mb-6">
                            <!--begin::Tags-->
                            <label class="col-lg-12 col-form-label required fw-semibold fs-6">جنسیت
                            </label>
                            <!--end::Tags-->
                            <!--begin::Col-->
                            <div class="col-lg-4 fv-row">
                                نامشخص
                                <input type="radio" name="gender" value="3" class="form-check-input" />
                            </div>
                            <!--end::Col-->
                            <div class="col-lg-4 fv-row">
                                آقا
                                <input type="radio" name="gender" value="1" class="form-check-input" />
                            </div>
                            <!--end::Col-->
                            <div class="col-lg-4 fv-row">
                                خانم
                                <input type="radio" name="gender" value="2" class="form-check-input" />
                            </div>
                            <!--end::Col-->
                        </div>
                        <!--begin::Input group-->
                        <div class="fv-row mb-10">
                            <!--begin::Tags-->
                            <label class="required fs-5 fw-semibold mb-2">تاریخ تولد</label>
                            <!--end::Tags-->
                            <!--begin::Input-->
                            <input type="text" class="form-control form-control-lg form-control-solid option_date" name="birthday" id="birthday" placeholder="" />
                            <!--end::Input-->
                        </div>
                        <!--end::Input group-->

                        <!--begin::عملیات buttons-->
                        <div class="row py-5">
                            <div class="col-md-12">
                                <!--begin::Button-->
                                <button type="submit" data-kt-ecommerce-settings-type="submit" class="btn btn-primary" style="width: 100%;">
                                    <span class="indicator-label">ثبت</span>
                                </button>

                            </div>
                        </div>
                        <!--end::عملیات buttons-->
                        <script>
                            function getUserData(id,name,gender,birthday){
                                document.getElementById('cid').value = id;
                                document.getElementById('fullname').value = name;
                                let genders = document.getElementsByName('gender');
                                genders.forEach(function (val){
                                    if(val.value==gender){
                                        val.checked=true;
                                    }
                                });
                                //document.getElementsByName('gender')[gender-1].checked = true;

                                document.getElementById('birthday').value = birthday;
                            }
                        </script>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="kt_modal_sendSms" tabindex="-1" aria-hidden="true">
        <!--begin::Modal dialog-->
        <div class="modal-dialog modal-dialog-centered mw-900px">
            <!--begin::Modal content-->
            <div class="modal-content">
                <!--begin::Modal header-->
                <div class="modal-header">
                    <h2 id="title-modal">ارسال پیامک به:</h2>
                </div>

                <div class="modal-body py-lg-10 px-lg-10">
                    <form method="post" action="{{ route('customersSendSms') }}">
                        {{ csrf_field() }}
                        <input type="hidden" id="user_phone" value="" name="user_phone"/>
                        <!--begin::Input group-->
                        <div class="row mb-6">
                            <!--begin::Tags-->
                            <label class="col-lg-12 col-form-label required fw-semibold fs-6">قالب پیامک
                            </label>
                            <!--end::Tags-->
                            <!--begin::Col-->
                            <div class="col-lg-12 fv-row">
                                <select type="text" name="sms_template" onchange="patternChanger(this)" class="form-control form-control-lg form-control-solid">
                                    <option value="0"></option>
                                    @foreach($templates as $tm)
                                        @if($tm->status)
                                            <option value="{{ $tm->id }}">{{ explode("-",$tm->title)[0] }}</option>
                                        @endif
                                    @endforeach
                                </select>
                            </div>
                            <!--end::Col-->
                        </div>
                        <!--end::Input group-->


                        <!--begin::Input group-->
                        <div class="fv-row mb-10">
                            <!--begin::Tags-->
                            <label class="required fs-5 fw-semibold mb-2">متن پیامک ارسالی</label>
                            <!--end::Tags-->
                            <!--begin::Input-->
                            <textarea type="text" class="form-control form-control-lg form-control-solid" name="send_text" id="send_text" placeholder="" disabled></textarea>
                            <!--end::Input-->
                        </div>
                        <!--end::Input group-->

                        <!--begin::عملیات buttons-->
                        <div class="row py-5">
                            <div class="col-md-12">
                                <!--begin::Button-->
                                <button type="submit" data-kt-ecommerce-settings-type="submit" class="btn btn-primary" style="width: 100%;">
                                    <span class="indicator-label">ثبت</span>
                                </button>

                            </div>
                        </div>
                        <!--end::عملیات buttons-->
                        <script>
                            function patternChanger(e) {
                                console.log(e.value);
                                let data = [];
                                @foreach($m as $key=>$value)
                                    @if(strpos($value,"\n"))
                                    data[{{ $key }}]=`{!! $value !!}`;
                                @else
                                    data[{{ $key }}]="{!! $value !!}";
                                @endif
                                @endforeach
                                document.getElementById("send_text").innerHTML+=data[e.value];

                            }

                            function sendNum(phone,name){
                                document.getElementById('user_phone').value = phone;
                                document.getElementById('title-modal').innerText = "ارسال پیامک به:" + phone + '\n\nنام:'+name;

                            }

                            function openConfrimDialUser(id) {
                                sweetAlert.fire()
                                Swal.fire({
                                    html: 'آیا از حذف این کاربر مطمئنید؟'+'<div class="mt-4"><label>حذف به همراه تمامی<p style="color:red;display:inline-block">سوابق خرید؟</p></label><input type="checkbox" class="form-check-input" id="is_all"/></div>',
                                    icon: "error",
                                    buttonsStyling: false,
                                    showCancelButton: true,
                                    confirmButtonText: "بله٬ حذف کن",
                                    cancelButtonText: 'انصراف',
                                    customClass: {
                                        confirmButton: "btn btn-light-danger",
                                        cancelButton: 'btn btn-light'
                                    }
                                }).then(function () {
                                    //KTUtil.scrollTop();
                                    let all;
                                    if(document.getElementById('is_all').checked){
                                        all=1;
                                    }else{
                                        all=0;
                                    }
                                    $.post('{{ route('deleteCustomer') }}',{ '_token': '{{ csrf_token() }}' ,'cid':id, 'all':all },function (data,e) {
                                        //window.location.reload();
                                        toastr.options = {
                                            "closeButton": false,
                                            "debug": false,
                                            "newestOnTop": false,
                                            "progressBar": false,
                                            "positionClass": "toastr-top-right",
                                            "preventDuplicates": false,
                                            "onclick": null,
                                            "showDuration": "300",
                                            "hideDuration": "1000",
                                            "timeOut": "5000",
                                            "extendedTimeOut": "1000",
                                            "showEasing": "swing",
                                            "hideEasing": "linear",
                                            "showMethod": "fadeIn",
                                            "hideMethod": "fadeOut"
                                        };
                                        if(!all){
                                            toastr.info('کاربر مورد نظر حذف شد');
                                        }else{
                                            toastr.info('کاربر مورد نظر به همراه تمامی سوابق خرید حذف شد');
                                        }
                                        setTimeout(() => {
                                            document.location.reload();
                                        }, 1500);
                                    });

                                });
                            }
                        </script>

                    </form>
                </div>
            </div>
        </div>
    </div>
    <div class="modal fade" id="kt_modal_addShopping" tabindex="-1" aria-hidden="true">
        <!--begin::Modal dialog-->
        <div class="modal-dialog modal-dialog-centered mw-900px">
            <!--begin::Modal content-->
            <div class="modal-content">
                <!--begin::Modal header-->
                <div class="modal-header">
                    <h2 id="title-modal-addShop">ثبت خرید برای:</h2>
                </div>

                <div class="modal-body py-lg-10 px-lg-10">
                    <form method="post" action="{{ route('customersAddShop') }}">
                        {{ csrf_field() }}
                        <input type="hidden" id="user_id_addShop" value="" name="cid"/>
                        <!--begin::Input group-->
                        <div class="row mb-6">
                            <!--begin::Tags-->
                            <label class="col-lg-12 col-form-label required fw-semibold fs-6">نوع ثبت
                            </label>
                            <!--end::Tags-->
                            <!--begin::Col-->
                            <div class="col-lg-12 fv-row">
                                <select type="text" name="addShopStatus"  class="form-select form-select-lg form-select-solid">
                                    <option value="1">ثبت خرید و ارسال پیامک</option>
                                    <option value="0">فقط ثبت خرید</option>

                                </select>
                            </div>
                            <!--end::Col-->
                        </div>
                        <!--end::Input group-->
                        <!--begin::Input group-->
                        <div class="fv-row mb-10">
                            <!--begin::Tags-->
                            <label class="required fs-5 fw-semibold mb-2">مبلغ</label>
                            <!--end::Tags-->
                            <!--begin::Input-->
                            <input type="number" class="form-control form-control-lg form-control-solid" name="price" id="price" placeholder="پیشفرض 0"/>
                            <!--end::Input-->
                        </div>
                        <!--end::Input group-->

                        <!--begin::Input group-->
                        <div class="fv-row mb-10">
                            <!--begin::Tags-->
                            <label class="required fs-5 fw-semibold mb-2">متن پیامک ارسالی</label>
                            <!--end::Tags-->
                            <!--begin::Input-->
                            <textarea type="text" class="form-control form-control-lg form-control-solid" name="shopping_text" id="shopping_text" placeholder="">{{ \App\Helpers\Helper::get_option(Auth::user(),'shopping_text') }}</textarea>
                            <!--end::Input-->
                        </div>
                        <!--end::Input group-->

                        <!--begin::عملیات buttons-->
                        <div class="row py-5">
                            <div class="col-md-12">
                                <!--begin::Button-->
                                <button type="submit" data-kt-ecommerce-settings-type="submit" class="btn btn-primary" style="width: 100%;">
                                    <span class="indicator-label">ثبت</span>
                                </button>

                            </div>
                        </div>
                        <!--end::عملیات buttons-->

                    </form>
                </div>
            </div>
        </div>
    </div>

@endsection

@section('footer_scripts')
    <script src="https://unpkg.com/persian-date@1.1.0/dist/persian-date.min.js"></script>
    <script src="https://unpkg.com/persian-datepicker@1.2.0/dist/js/persian-datepicker.min.js"></script>
    <link rel="stylesheet" href="https://unpkg.com/persian-datepicker@1.2.0/dist/css/persian-datepicker.min.css">
    <script type="text/javascript" defer>
        $(document).ready(function() {
            $(".option_date").persianDatepicker({
                format: 'YYYY-MM-DD',
                calendar:{
                    persian: {
                        locale: 'fa'
                    }
                }
            });

        });
    </script>
    <script>
        "use strict";

        // Class definition
        var KTDatatablesExample = function () {
            // Shared variables
            var table;
            var datatable;

            // Private functions
            var initDatatable = function () {
                // Set date data order
                const tableRows = table.querySelectorAll('tbody tr');

                tableRows.forEach(row => {
                    const dateRow = row.querySelectorAll('td');
                    const realDate = moment(dateRow[3].innerHTML, "DD MMM YYYY, LT").format(); // select date from 4th column in table
                    dateRow[3].setAttribute('data-order', realDate);
                });

                // Init datatable --- more info on datatables: https://datatables.net/manual/
                datatable = $(table).DataTable({
                    "info": false,
                    'order': [],
                    'pageLength': 10,
                });
            }

            // Hook export buttons
            var exportButtons = () => {
                const documentTitle = 'گزارش تاریخچه خرید کلی';
                var buttons = new $.fn.dataTable.Buttons(table, {
                    buttons: [
                        {
                            extend: 'excelHtml5',
                            title: documentTitle
                        },
                        {
                            extend: 'csvHtml5',
                            title: documentTitle
                        },
                        {
                            extend: 'pdfHtml5',
                            title: documentTitle
                        }
                    ]
                }).container().appendTo($('#kt_datatable_shopping_buttons'));

                // Hook dropdown menu click event to datatable export buttons
                const exportButtons = document.querySelectorAll('#kt_datatable_shopping_export_menu [data-kt-export]');
                exportButtons.forEach(exportButton => {
                    exportButton.addEventListener('click', e => {
                        e.preventDefault();

                        // Get clicked export value
                        const exportValue = e.target.getAttribute('data-kt-export');
                        const target = document.querySelector('.dt-buttons .buttons-' + exportValue);

                        // Trigger click event on hidden datatable export buttons
                        target.click();
                    });
                });
            }

            // Search Datatable --- official docs reference: https://datatables.net/reference/api/search()
            var handleSearchDatatable = () => {
                const filterSearch = document.querySelector('[data-kt-filter="search"]');
                filterSearch.addEventListener('keyup', function (e) {
                    datatable.search(e.target.value).draw();
                });
            }

            // Public methods
            return {
                init: function () {
                    table = document.querySelector('#kt_datatable_shopping');

                    if ( !table ) {
                        return;
                    }

                    initDatatable();
                    exportButtons();
                    handleSearchDatatable();
                }
            };
        }();

        // On document ready
        KTUtil.onDOMContentLoaded(function () {
            KTDatatablesExample.init();
        });
        function fixTitle(id,phone,name){
            document.getElementById('user_id_addShop').value = id;
            document.getElementById('title-modal-addShop').innerText = "ثبت خرید برای:" + phone + '\n\nنام:'+name;

        }
    </script>
@endsection
