@extends('master')
@section('pageTitle')
    بخش مارکتینگ مدیریت کمپین ها
@endsection
<?php
    $m=[];
foreach ($templates as $t){
    $m[$t->id]=explode("-",$t->text)[0];
}
?>
@section('content')
    <div class="row">
        <div class="col-md-3">
            <div class="card">
                <!--begin::کارت header-->
                <div class="card-header border-0 pt-6">
                    <!--begin::کارت title-->
                    <div class="card-title">
                        <!--begin::جستجو-->
                        <div class="d-flex align-items-center position-relative my-1">
                            <!--begin::Svg Icon | path: icons/duotune/general/gen021.svg-->
                            ایجاد کمپین (ارسال انبوه)
                        </div>
                        <!--end::جستجو-->
                    </div>
                </div>
                <!--begin::کارت body-->
                <div class="card-body py-4">
                    <form method="post" action="{{ route('sendMarketingSMS') }}">
                        {{ csrf_field() }}

                    <!--begin::Input group-->
                    <div class="row mb-6">
                        <!--begin::Tags-->
                        <label class="col-lg-12 col-form-label required fw-semibold fs-6">عنوان</label>
                        <!--end::Tags-->
                        <!--begin::Col-->
                        <div class="col-lg-12">
                            <!--begin::Row-->

                                <div class="col-lg-12">
                                    <input type="text" name="title" class="form-control form-control-lg form-control-solid mb-3 mb-lg-0" placeholder="عنوان کمپین" />
                                </div>
                                <!--end::Col-->

                        </div>
                        <!--end::Col-->
                    </div>
                    <!--end::Input group-->

                    <div class="row mb-6">
                        <!--begin::Tags-->
                        <label class="col-lg-12 col-form-label required fw-semibold fs-6">جنسیت
                        </label>
                        <!--end::Tags-->
                        <!--begin::Col-->
                        <div class="col-lg-4 fv-row">
                            همه
                            <input type="radio" name="gender" value="0" checked="checked" class="form-check-input" />
                        </div>
                        <!--end::Col-->
                        <div class="col-lg-4 fv-row">
                            آقایان
                            <input type="radio" name="gender" value="1" class="form-check-input" />
                        </div>
                        <!--end::Col-->
                        <div class="col-lg-4 fv-row">
                            بانوان
                            <input type="radio" name="gender" value="2" class="form-check-input" />
                        </div>
                        <!--end::Col-->
                    </div>

                    <div class="row mb-6">
                        <!--begin::Tags-->
                        <label class="col-lg-12 col-form-label required fw-semibold fs-6">تاریخ مهم
                        </label>
                        <!--end::Tags-->
                        <!--begin::Col-->
                        <div class="col-lg-6 fv-row">
                            همه
                            <input type="radio" name="date" value="0" checked="checked" class="form-check-input" />
                        </div>
                        <!--end::Col-->
                        <div class="col-lg-6 fv-row">
                            متولدین امروز
                            <input type="radio" name="date" value="1" class="form-check-input" />
                        </div>
                        <!--end::Col-->
                    </div>

                    <div class="row mb-6">
                        <!--begin::Tags-->
                        <label class="col-lg-12 col-form-label required fw-semibold fs-6">بر اساس سن
                        </label>
                        <!--end::Tags-->
                        <!--begin::Col-->
                        <div class="col-lg-6 fv-row">
                            همه
                            <input type="radio" name="age" value="0" checked="checked" class="form-check-input" />
                        </div>
                        <!--end::Col-->
                        <div class="col-lg-6 fv-row">
                            زیر ۲۰ سال
                            <input type="radio" name="age" value="1" class="form-check-input" />
                        </div>
                        <!--end::Col-->
                        <div class="col-lg-6 fv-row">
                            ۲۰-۳۰
                            <input type="radio" name="age" value="2" class="form-check-input" />
                        </div>
                        <!--end::Col-->
                        <div class="col-lg-6 fv-row">
                            ۳۰-۴۰
                            <input type="radio" name="age" value="3" class="form-check-input" />
                        </div>
                        <!--end::Col-->
                        <div class="col-lg-6 fv-row">
                            بالای ۴۰
                            <input type="radio" name="age" value="4" class="form-check-input" />
                        </div>
                        <!--end::Col-->
                    </div>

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
                    <div class="row mb-6" id="divsmstext1">
                        <!--begin::Tags-->
                        <label class="col-lg-12 col-form-label required fw-semibold fs-6">پیشنمایش متن پیامک
                            <i class="fas fa-exclamation-circle ms-1 fs-7" data-bs-toggle="tooltip" title="متن پیامکی میخواهید ارسال شود. میتوانید از متغییر های %name% , %gender% , %phone% , نیز در متن استفاده کنید"></i>
                        </label>
                        <!--end::Tags-->
                        <!--begin::Col-->
                        <div class="col-lg-12 fv-row">
                            <textarea type="text" name="sms_text" id="smstext" onchange="regeneratePattern()" class="form-control form-control-lg form-control-solid" disabled></textarea>
                        </div>
                        <!--end::Col-->
                    </div>
                    <!--end::Input group-->
                            <script>

                                let data = [];
                                @foreach($m as $key=>$value)
                                    @if(strpos($value,"\n"))
                                    data[{{ $key }}]=`{!! $value !!}`;
                                @else
                                    data[{{ $key }}]="{!! $value !!}";
                                @endif
                                @endforeach
                                let removeElements = [];


                                function patternChanger(e) {

                                    document.getElementById("smstext").innerHTML=data[e.value];
                                    const regexp = /{[A-Za-z0-9]+}/ig;
                                    const str = data[e.value];

                                    const array = [...str.matchAll(regexp)];

                                    removeElements.forEach(function (value){
                                        document.getElementById("divsmstext"+value).remove();
                                    });
                                    removeElements=[];


                                    let a = 1;
                                    let b = 2;
                                    array.forEach(function (value,index) {
                                        console.log(value[0]);
                                        document.getElementById("divsmstext"+a).outerHTML+= '<div class="row mb-6" id="divsmstext'+b+'">\n' +
                                            '                        <label class="col-lg-12 col-form-label required fw-semibold fs-6">'+value[0]+'\n' +
                                            '                        </label>\n' +
                                            '                        <div class="col-lg-12 fv-row">\n' +
                                            '                            <select type="text" name="fields[]" class="form-control form-control-lg form-control-solid">\n' +
                                            '                                <option value="name">نام</option>\n' +
                                            '                                <option value="phone">تلفن</option>\n' +
                                            '                                <option value="gender">جنسیت</option>\n' +
                                            '                            </select>\n' +
                                            '                        </div>\n' +
                                            '                    </div>\n';
                                        a++;
                                        removeElements.push(b);
                                        b++;
                                    });

                                }
                                function regeneratePattern(){
                                    removeElements.forEach(function (value){
                                        document.getElementById("divsmstext"+value).remove();
                                    });
                                    removeElements=[];
                                    const regexp = /{[A-Za-z0-9]+}/ig;
                                    const str = document.getElementById("smstext").value;

                                    const array = [...str.matchAll(regexp)];
                                    let a = 1;
                                    let b = 2;

                                    array.forEach(function (value,index) {
                                        document.getElementById("divsmstext"+a).outerHTML+= '<div class="row mb-6" id="divsmstext'+b+'">\n' +
                                            '                        <label class="col-lg-12 col-form-label required fw-semibold fs-6">'+value[0]+'\n' +
                                            '                        </label>\n' +
                                            '                        <div class="col-lg-12 fv-row">\n' +
                                            '                            <select type="text" name="fields[]" class="form-control form-control-lg form-control-solid">\n' +
                                            '                                <option value="name">نام</option>\n' +
                                            '                                <option value="phone">تلفن</option>\n' +
                                            '                                <option value="gender">جنسیت</option>\n' +
                                            '                            </select>\n' +
                                            '                        </div>\n' +
                                            '                    </div>\n';
                                        a++;
                                        removeElements.push(b);
                                        b++;
                                    });
                                    document.getElementById("smstext").value = str;
                                }
                            </script>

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
        <div class="col-md-9">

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
                                    <div class="fs-5 text-dark fw-bold">فیلتر تنظیمات</div>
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
                                        <div id="kt_datatable_marketing_export_menu" class="align-center menu-state-bg-light-primary fw-semibold fs-7 py-4">

                                            <button class="btn btn-primary" style="width:100%" data-kt-export="excel">
                                                خروجی اکسل
                                            </button>

                                            <button class="btn btn-primary mt-4" style="width:100%" data-kt-export="csv">
                                                خروجی csv
                                            </button>

                                            <button class="btn btn-primary mt-4" style="width:100%" data-kt-export="pdf">
                                                خروجی پی دی اف
                                            </button>

                                            <div id="kt_datatable_marketing_buttons" class="d-none"></div>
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
                    <table class="table align-middle table-row-dashed fs-6 gy-5" id="kt_datatable_marketing">
                        <!--begin::Table head-->
                        <thead>
                        <!--begin::Table row-->
                        <tr class="text-start text-muted fw-bold fs-7 text-uppercase gs-0">

                            <th class="min-w-125px">عنوان کمپین</th>
                            <th class="min-w-125px">متن پیامک</th>
                            <th class="min-w-125px">وضعیت ارسال پیامک</th>
                            <th class="min-w-125px">تاریخ ثبت</th>
                        </tr>
                        <!--end::Table row-->
                        </thead>
                        <!--end::Table head-->
                        <!--begin::Table body-->
                        <tbody class="text-gray-600 fw-semibold">
                        <!--begin::Table row-->
                        @foreach($marketingRecords as $c)
                            <!--begin::Table row-->
                            <tr>
                                <!--begin::کاربر=-->
                                <td class="d-flex align-items-center">
                                    <!--begin:: آواتار -->
                                    <div class="symbol symbol-circle symbol-50px overflow-hidden me-3">
                                        <a href="#">
                                            <div class="symbol-label fs-3 bg-light-danger text-danger">{{ substr($c->title,0,2) }}</div>
                                        </a>
                                    </div>
                                    <!--end::Avatar-->
                                    <!--begin::کاربر details-->
                                    <div class="d-flex flex-column">
                                        <a href="#" class="text-gray-800 text-hover-primary mb-1">{{ $c->title }}</a>
                                        <span>تعداد ارسال:{{ $c->count }}</span>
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

                                <!--begin::پیوستنed-->
                                <td>{{ Helper::toJalaliCustom(explode(" ",$c->created_at)[0])." ".explode(" ",$c->created_at)[1] }}</td>
                                <!--begin::پیوستنed-->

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
        </div>
    </div>




@endsection

@section('footer_scripts')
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
                const documentTitle = 'گزارش مارکتینگ کلی';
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
                }).container().appendTo($('#kt_datatable_marketing_buttons'));

                // Hook dropdown menu click event to datatable export buttons
                const exportButtons = document.querySelectorAll('#kt_datatable_marketing_export_menu [data-kt-export]');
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
                    table = document.querySelector('#kt_datatable_marketing');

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
    </script>
@endsection

