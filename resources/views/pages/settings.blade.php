@extends('master')
@section('pageTitle')
    تنظیمات
@endsection
@section('content')
    <!--begin::کارت-->
    <div class="card card-flush">
        <!--begin::کارت body-->
        <div class="card-body">
            <!--begin:::Tabs-->
            <ul class="nav nav-tabs nav-line-tabs nav-line-tabs-2x border-transparent fs-4 fw-semibold mb-15">

                <!--begin:::Tab item-->
                <li class="nav-item">
                    <a class="nav-link text-active-primary pb-5 active" data-bs-toggle="tab" href="#kt_ecommerce_settings_store">
                        <!--begin::Svg Icon | path: icons/duotune/ecommerce/ecm004.svg-->
                        <span class="svg-icon svg-icon-2 me-2">
												<svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
													<path opacity="0.3" d="M18 10V20C18 20.6 18.4 21 19 21C19.6 21 20 20.6 20 20V10H18Z" fill="currentColor" />
													<path opacity="0.3" d="M11 10V17H6V10H4V20C4 20.6 4.4 21 5 21H12C12.6 21 13 20.6 13 20V10H11Z" fill="currentColor" />
													<path opacity="0.3" d="M10 10C10 11.1 9.1 12 8 12C6.9 12 6 11.1 6 10H10Z" fill="currentColor" />
													<path opacity="0.3" d="M18 10C18 11.1 17.1 12 16 12C14.9 12 14 11.1 14 10H18Z" fill="currentColor" />
													<path opacity="0.3" d="M14 4H10V10H14V4Z" fill="currentColor" />
													<path opacity="0.3" d="M17 4H20L22 10H18L17 4Z" fill="currentColor" />
													<path opacity="0.3" d="M7 4H4L2 10H6L7 4Z" fill="currentColor" />
													<path d="M6 10C6 11.1 5.1 12 4 12C2.9 12 2 11.1 2 10H6ZM10 10C10 11.1 10.9 12 12 12C13.1 12 14 11.1 14 10H10ZM18 10C18 11.1 18.9 12 20 12C21.1 12 22 11.1 22 10H18ZM19 2H5C4.4 2 4 2.4 4 3V4H20V3C20 2.4 19.6 2 19 2ZM12 17C12 16.4 11.6 16 11 16H6C5.4 16 5 16.4 5 17C5 17.6 5.4 18 6 18H11C11.6 18 12 17.6 12 17Z" fill="currentColor" />
												</svg>
											</span>
                        <!--end::Svg Icon-->فروشگاه</a>
                </li>
                <!--end:::Tab item-->
                <li class="nav-item">
                    <a class="nav-link text-active-primary pb-5" data-bs-toggle="tab" href="#kt_ecommerce_settings_devices">
                        <!--begin::Svg Icon | path: icons/duotune/maps/map004.svg-->
                        <span class="svg-icon svg-icon-2 me-2">
												<svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
													<path opacity="0.3" d="M18.4 5.59998C21.9 9.09998 21.9 14.8 18.4 18.3C14.9 21.8 9.2 21.8 5.7 18.3L18.4 5.59998Z" fill="currentColor" />
													<path d="M12 2C6.5 2 2 6.5 2 12C2 17.5 6.5 22 12 22C17.5 22 22 17.5 22 12C22 6.5 17.5 2 12 2ZM19.9 11H13V8.8999C14.9 8.6999 16.7 8.00005 18.1 6.80005C19.1 8.00005 19.7 9.4 19.9 11ZM11 19.8999C9.7 19.6999 8.39999 19.2 7.39999 18.5C8.49999 17.7 9.7 17.2001 11 17.1001V19.8999ZM5.89999 6.90002C7.39999 8.10002 9.2 8.8 11 9V11.1001H4.10001C4.30001 9.4001 4.89999 8.00002 5.89999 6.90002ZM7.39999 5.5C8.49999 4.7 9.7 4.19998 11 4.09998V7C9.7 6.8 8.39999 6.3 7.39999 5.5ZM13 17.1001C14.3 17.3001 15.6 17.8 16.6 18.5C15.5 19.3 14.3 19.7999 13 19.8999V17.1001ZM13 4.09998C14.3 4.29998 15.6 4.8 16.6 5.5C15.5 6.3 14.3 6.80002 13 6.90002V4.09998ZM4.10001 13H11V15.1001C9.1 15.3001 7.29999 16 5.89999 17.2C4.89999 16 4.30001 14.6 4.10001 13ZM18.1 17.1001C16.6 15.9001 14.8 15.2 13 15V12.8999H19.9C19.7 14.5999 19.1 16.0001 18.1 17.1001Z" fill="currentColor" />
												</svg>
											</span>
                        <!--end::Svg Icon-->مدیریت دستگاه ها</a>
                </li>
                <!--begin:::Tab item-->
                <li class="nav-item">
                    <a class="nav-link text-active-primary pb-5" data-bs-toggle="tab" href="#kt_ecommerce_settings_localization">
                        <!--begin::Svg Icon | path: icons/duotune/maps/map004.svg-->
                        <span class="svg-icon svg-icon-2 me-2">
												<svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
													<path opacity="0.3" d="M18.4 5.59998C21.9 9.09998 21.9 14.8 18.4 18.3C14.9 21.8 9.2 21.8 5.7 18.3L18.4 5.59998Z" fill="currentColor" />
													<path d="M12 2C6.5 2 2 6.5 2 12C2 17.5 6.5 22 12 22C17.5 22 22 17.5 22 12C22 6.5 17.5 2 12 2ZM19.9 11H13V8.8999C14.9 8.6999 16.7 8.00005 18.1 6.80005C19.1 8.00005 19.7 9.4 19.9 11ZM11 19.8999C9.7 19.6999 8.39999 19.2 7.39999 18.5C8.49999 17.7 9.7 17.2001 11 17.1001V19.8999ZM5.89999 6.90002C7.39999 8.10002 9.2 8.8 11 9V11.1001H4.10001C4.30001 9.4001 4.89999 8.00002 5.89999 6.90002ZM7.39999 5.5C8.49999 4.7 9.7 4.19998 11 4.09998V7C9.7 6.8 8.39999 6.3 7.39999 5.5ZM13 17.1001C14.3 17.3001 15.6 17.8 16.6 18.5C15.5 19.3 14.3 19.7999 13 19.8999V17.1001ZM13 4.09998C14.3 4.29998 15.6 4.8 16.6 5.5C15.5 6.3 14.3 6.80002 13 6.90002V4.09998ZM4.10001 13H11V15.1001C9.1 15.3001 7.29999 16 5.89999 17.2C4.89999 16 4.30001 14.6 4.10001 13ZM18.1 17.1001C16.6 15.9001 14.8 15.2 13 15V12.8999H19.9C19.7 14.5999 19.1 16.0001 18.1 17.1001Z" fill="currentColor" />
												</svg>
											</span>
                        <!--end::Svg Icon-->پنل پیامک</a>
                </li>
                <!--end:::Tab item-->

            </ul>
            <!--end:::Tabs-->
            <!--begin:::Tab content-->
            <div class="tab-content" id="myTabContent">
                <!--begin:::Tab pane-->
                <div class="tab-pane active" id="kt_ecommerce_settings_store" role="tabpanel">
                    <!--begin::Form-->
                    <form id="kt_ecommerce_settings_general_store" method="post" action="{{ route('saveStoreSettings') }}" class="form">
                        {{ csrf_field() }}
                        <!--begin::Input group-->
                        <div class="row mb-6">
                            <!--begin::Tags-->
                            <label class="col-lg-4 col-form-label required fw-semibold fs-6">نام برند شما</label>
                            <!--end::Tags-->
                            <!--begin::Col-->
                            <div class="col-lg-8">
                                <!--begin::Row-->
                                <div class="row">
                                    <!--begin::Col-->
                                    <div class="col-lg-12 fv-row">
                                        <input type="text" name="brand" class="form-control form-control-lg form-control-solid mb-3 mb-lg-0" placeholder="برند شما" value="{{ Helper::get_option(Auth::user(),'brand') }}" />
                                    </div>
                                    <!--end::Col-->

                                </div>
                                <!--end::Row-->
                            </div>
                            <!--end::Col-->
                        </div>
                        <!--end::Input group-->
                        <!--begin::Input group-->
                        <div class="row mb-6">
                            <!--begin::Tags-->
                            <label class="col-lg-4 col-form-label required fw-semibold fs-6">متن پیامک خوش آمدید
                                <i class="fas fa-exclamation-circle ms-1 fs-7" data-bs-toggle="tooltip" title="متن پیامکی که هنگام وارد کردن شماره ارسال میشود"></i>
                            </label>
                            <!--end::Tags-->
                            <!--begin::Col-->
                            <div class="col-lg-8 fv-row">
                                <textarea type="text" name="welcome_sms" rows="6" class="form-control form-control-lg form-control-solid">{{ Helper::get_option(Auth::user(),'welcome_sms') }}</textarea>
                                <p>وضعیت تایید متن پیامک:{{ auth()->user()->is_welcome_verified ? "تایید شده" : "در انتظار تایید" }}</p>
                            </div>
                            <!--end::Col-->
                        </div>
                        <!--end::Input group-->
                        <!--begin::Input group-->

                        <div class="row mb-6">

                            <!--begin::Tags-->
                            <label class="col-lg-4 col-form-label fw-semibold fs-6">
                                <span class="required">متن پیامک تشکر از خرید</span>
                                <i class="fas fa-exclamation-circle ms-1 fs-7" data-bs-toggle="tooltip" title="این پیامک در هنگام ثبت خرید ارسال میشود"></i>
                            </label>
                            <!--end::Tags-->
                            <!--begin::Col-->
                            <div class="col-lg-8 fv-row">
                                <div class="notice d-flex bg-light-primary rounded border-primary border border-dashed p-6">
                                    <div class="d-flex flex-stack flex-grow-1">
                                        <div class="fw-semibold">
                                            <div class="fs-6 text-gray-700">
                                                برای پیامک ثبت خرید متغییر هایی به صورت رزرو وجود دارد که به شرح مقابل است {0} برای نام مشتری٬ {1} برای مبلغ خرید و {2} برای شماره تلفن مشتری</div>
                                        </div>
                                    </div>
                                </div>
                                <textarea type="text" name="shopping_text" rows="6" class="form-control form-control-lg form-control-solid">{{ Helper::get_option(Auth::user(),'shopping_text') }}</textarea>
                                <p>وضعیت تایید متن پیامک:{{ auth()->user()->is_shopping_verified ? "تایید شده" : "در انتظار تایید" }}</p>
                            </div>
                            <!--end::Col-->
                        </div>
                        <!--end::Input group-->

                        <!--begin::Input group-->
                        <div class="row mb-0">
                            <!--begin::Tags-->
                            <label class="col-lg-4 col-form-label fw-semibold fs-6">سیستم امتیاز خرید</label>
                            <!--begin::Tags-->
                            <!--begin::Tags-->
                            <div class="col-lg-8 d-flex align-items-center">
                                <div class="form-check form-check-solid form-switch form-check-custom fv-row">
                                    <input class="form-check-input w-45px h-30px" type="checkbox" name="score_state" id="allowmarketing" @if(Helper::get_option(Auth::user(),'score_state')) checked="checked" @endif />
                                    <label class="form-check-label" for="allowmarketing"></label>
                                </div>
                            </div>
                            <!--begin::Tags-->
                        </div>
                        <!--end::Input group-->

                        <!--begin::Input group-->
                        <div class="row mb-6">
                            <!--begin::Tags-->
                            <label class="col-lg-4 col-form-label fw-semibold fs-6">نوع و مقدار محاسبه امتیاز</label>
                            <!--end::Tags-->
                            <!--begin::Col-->
                            <div class="col-lg-8 fv-row">
                                <select type="text" name="score_type" class="form-control form-control-lg form-control-solid">
                                    <option value="">برای انتخاب کنید</option>
                                    <option value="d10" @if(Helper::get_option(Auth::user(),'score_type')=="d10") selected @endif>مبلغ خرید تقسیم بر ۱۰</option>
                                    <option value="d100" @if(Helper::get_option(Auth::user(),'score_type')=="d100") selected @endif>مبلغ خرید تقسیم بر ۱۰۰</option>
                                    <option value="d1000" @if(Helper::get_option(Auth::user(),'score_type')=="d1000") selected @endif>مبلغ خرید تقسیم بر ۱۰۰۰</option>
                                    <option value="s5" @if(Helper::get_option(Auth::user(),'score_type')=="s5") selected @endif>عدد ثابت ۵</option>
                                    <option value="s10" @if(Helper::get_option(Auth::user(),'score_type')=="s10") selected @endif>عدد ثابت ۱۰</option>
                                    <option value="s15" @if(Helper::get_option(Auth::user(),'score_type')=="s15") selected @endif>عدد ثابت ۱۵</option>
                                    <option value="s20" @if(Helper::get_option(Auth::user(),'score_type')=="s20") selected @endif>عدد ثابت ۲۰</option>
                                </select>
                            </div>
                            <!--end::Col-->
                        </div>
                        <!--end::Input group-->
                        <!--begin::عملیات buttons-->
                        <div class="row py-5">
                            <div class="col-md-9 offset-md-3">
                                <div class="d-flex">

                                    <!--begin::Button-->
                                    <button type="submit" data-kt-ecommerce-settings-type="submit" class="btn btn-primary">
                                        <span class="indicator-label">ذخیره</span>
                                        <span class="indicator-progress">لطفا صبر کنید...
																<span class="spinner-border spinner-border-sm align-middle ms-2"></span></span>
                                    </button>
                                    <!--end::Button-->
                                </div>
                            </div>
                        </div>
                        <!--end::عملیات buttons-->
                    </form>
                    <!--end::Form-->
                </div>
                <!--end:::Tab pane-->
                <!--begin:::Tab pane-->
                <div class="tab-pane fade" id="kt_ecommerce_settings_devices" role="tabpanel">


                    <div class="d-flex mb-2">
                        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#kt_modal_add_device">افزودن دستگاه</button>
                    </div>

                    <div class="row">
                        <div class="col-12">
                            <div class="container">
                            <table class="table align-middle table-row-dashed fs-6 gy-5">
                                <thead>
                                <th>#</th>
                                <th>مک آدرس</th>
                                <th>کنترل ها</th>
                                </thead>
                                <tbody>
                                @foreach($devices as $device)
                                    <tr>
                                        <td>{{ $device->id }}</td>
                                        <td>{{ $device->mac }}</td>
                                        <td>
                                            <form method="POST" action="{{ route('deleteDevice') }}">
                                                {{ csrf_field() }}
                                                <input type="hidden" name="did" value="{{ $device->id }}"/>
                                            <button type="submit" class="btn btn-danger">حذف</button>
                                            </form>
                                            </td>
                                    </tr>
                                @endforeach
                                </tbody>
                            </table>
                            </div>
                        </div>
                    </div>


                </div>
                <div class="tab-pane fade" id="kt_ecommerce_settings_localization" role="tabpanel">

                    موجودی پنل شما :{{ Auth::user()->balance }} پیامک
                    <br/>
                    تاریخ انقضا پنل شما: {{ Carbon\Carbon::now()->diffInDays(Carbon\Carbon::createFromFormat("Y-m-d",Auth::user()->ex_date)) }} روز

                    <div class="d-flex">
                        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#kt_modal_add_balance">شارژ پنل</button>
                        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#kt_modal_renew">تمدید پنل</button>
                    </div>


                </div>

                <!--end:::Tab pane-->

            </div>
            <!--end:::Tab content-->
        </div>
        <!--end::کارت body-->
        <div class="modal fade" id="kt_modal_add_device" tabindex="-1" aria-hidden="true">
            <!--begin::Modal dialog-->
            <div class="modal-dialog modal-dialog-centered mw-900px">
                <!--begin::Modal content-->
                <div class="modal-content">
                    <!--begin::Modal header-->
                    <div class="modal-header">
                        <!--begin::Modal title-->
                        <h2>افزودن دستگاه</h2>
                        <!--end::Modal title-->
                        <!--begin::Close-->
                        <div class="btn btn-sm btn-icon btn-active-color-primary" data-bs-dismiss="modal">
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
                    <div class="modal-body py-lg-10 px-lg-10">
                        <div class="flex-row-fluid py-lg-5 px-lg-15">
                            <!--begin::Form-->
                            <form class="form" method="post" action="{{ route('addDevice') }}" novalidate="novalidate" id="kt_modal_add_balance_form">
                            {{ csrf_field() }}
                            <!--begin::Step 1-->
                                <div class="current" data-kt-stepper-element="content">
                                    <div class="w-100">
                                        <!--begin::Input group-->
                                        <div class="fv-row mb-10">
                                            <!--begin::Tags-->
                                            <label class="d-flex align-items-center fs-5 fw-semibold mb-2">
                                                <span class="required">مک آدرس دستگاه</span>
                                                <i class="fas fa-exclamation-circle ms-2 fs-7" data-bs-toggle="tooltip" title="11:22:33:44:55:66"></i>
                                            </label>
                                            <!--end::Tags-->
                                            <!--begin::Input-->
                                            <input type="text" class="form-control form-control-lg form-control-solid" id="amount" name="mac" placeholder="" value="" />
                                            <!--end::Input-->
                                        </div>
                                        <div class="fv-row mb-10">
                                            <button type="submit" class="btn btn-primary" id="submitbtn">ثبت</button>
                                        </div>
                                        <!--end::Input group-->

                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
@endsection
