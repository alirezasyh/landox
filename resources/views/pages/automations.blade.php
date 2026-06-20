@extends('master')
@section('pageTitle')
    مدیریت خدمات
@endsection
<?php
$m=[];
foreach ($templates as $t){
    $m[$t->id]=explode("-",$t->text)[0];
}
?>
@section('head_scripts')
    <link rel="stylesheet" href="//cdnjs.cloudflare.com/ajax/libs/timepicker/1.3.5/jquery.timepicker.min.css">
    <link rel="stylesheet" href="https://unpkg.com/persian-datepicker@1.2.0/dist/css/persian-datepicker.min.css">
@endsection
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
                           ارسال زماندار
                        </div>
                        <!--end::جستجو-->
                    </div>
                </div>
                <!--begin::کارت body-->
                <div class="card-body py-4">
                    <form method="post" action="{{ route('submitAutomation') }}">
                        {{ csrf_field() }}

                    <!--begin::Input group-->
                    <div class="row mb-6">
                        <!--begin::Tags-->
                        <label class="col-lg-12 col-form-label required fw-semibold fs-6">کاربر مورد نظر</label>
                        <!--end::Tags-->
                        <!--begin::Col-->
                        <div class="col-lg-12">
                            <!--begin::Row-->

                            <div class="col-lg-12">
                                <select name="cid" class="form-select form-select-lg form-select-solid mb-3 mb-lg-0" placeholder="عنوان خدمت">
                                    @foreach($customers as $customer)
                                        <option value="{{ $customer->id }}">{{ $customer->phone }} | {{ $customer->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <!--end::Col-->

                        </div>
                        <!--end::Col-->
                    </div>
                    <!--end::Input group-->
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
                        <!--begin::Input group-->
                        <div class="fv-row mb-10" id="divsmstext1">
                            <!--begin::Tags-->
                            <label class="required fs-5 fw-semibold mb-2">پیشنمایش متن پیامک ارسالی</label>
                            <!--end::Tags-->
                            <!--begin::Input-->
                            <textarea type="text" class="form-control form-control-lg form-control-solid" onchange="regeneratePattern()" name="send_text" id="smstext" placeholder="" disabled></textarea>
                            <!--end::Input-->
                        </div>
                        <!--end::Input group-->
                    </div>

                    <!--begin::Input group-->
                    <div class="row mb-6">
                        <!--begin::Tags-->
                        <label class="col-lg-12 col-form-label required fw-semibold fs-6">تاریخ</label>
                        <!--end::Tags-->
                        <!--begin::Col-->
                        <div class="col-lg-12">
                            <!--begin::Row-->

                            <div class="col-lg-12">
                                <input type="text" name="mydate" class=" pdatepicker form-control form-control-lg form-control-solid mb-3 mb-lg-0" placeholder="عنوان خدمت" />
                            </div>
                            <!--end::Col-->

                        </div>
                        <!--end::Col-->
                    </div>
                    <!--begin::Input group-->
                    <div class="row mb-6">
                        <!--begin::Tags-->
                        <label class="col-lg-12 col-form-label required fw-semibold fs-6">ساعت</label>
                        <!--end::Tags-->
                        <!--begin::Col-->
                        <div class="col-lg-12">
                            <!--begin::Row-->

                            <div class="col-lg-12">
                                <input type="text" name="mytime" class="timepicker form-control form-control-lg form-control-solid mb-3 mb-lg-0" placeholder="عنوان خدمت" />
                            </div>
                            <!--end::Col-->

                        </div>
                        <!--end::Col-->
                    </div>

                    <div class="row mb-6">
                        <!--begin::Tags-->
                        <label class="col-lg-12 col-form-label required fw-semibold fs-6">محدوده زمان</label>
                        <!--end::Tags-->
                        <!--begin::Col-->
                        <div class="col-lg-12">
                            <!--begin::Row-->

                            <div class="col-lg-12">
                                <select  name="period" class="form-select form-select-lg form-select-solid mb-3 mb-lg-0" placeholder="عنوان خدمت">
                                    <option value="Once">یکبار</option>
                                    <option value="Daily">روزانه</option>
                                    <option value="Weekly">هفتگی</option>
                                    <option value="Monthly">ماهانه</option>
                                    <option value="Yearly">سالانه</option>
                                </select>
                            </div>
                            <!--end::Col-->

                        </div>
                        <!--end::Col-->
                    </div>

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
                        <!--begin::گروه actions-->
                        <div class="d-flex justify-content-end align-items-center d-none" data-kt-user-table-toolbar="selected">
                            <div class="fw-bold me-5">
                                <span class="me-2" data-kt-user-table-select="selected_count"></span>انتخاب شده</div>
                            <button type="button" class="btn btn-danger" data-kt-user-table-select="delete_selected">حذف انتخاب شده</button>
                        </div>
                        <!--end::گروه actions-->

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

                            <th class="min-w-125px">شماره موبایل/کاربر</th>
                            <th class="min-w-125px">متن</th>
                            <th class="min-w-125px">دوره</th>
                            <th class="min-w-125px">زمان ارسال</th>
                            <th class="text-end min-w-100px">عملیات</th>

                        </tr>
                        <!--end::Table row-->
                        </thead>
                        <!--end::Table head-->
                        <!--begin::Table body-->
                        <tbody class="text-gray-600 fw-semibold">
                        <!--begin::Table row-->
                        @foreach($automations as $s)
                            <!--begin::Table row-->
                            <tr>
                                <!--begin::کاربر=-->
                                <td class="d-flex align-items-center">
                                    <!--begin:: آواتار -->
                                    <div class="symbol symbol-circle symbol-50px overflow-hidden me-3">
                                        <img class="rounded-circle w-25px me-2" src="{{ asset('media/svg/misc/infography.svg') }}">
                                    </div>
                                    <!--end::Avatar-->
                                    <!--begin::کاربر details-->
                                    <div class="d-flex flex-column">
                                        <a href="{{ route('customerDetails',$s->customer_id) }}" class="text-gray-800 text-hover-primary mb-1">{{ $s->getCustomer->phone }}/{{ $s->getCustomer->name }}</a>
                                        <span></span>
                                    </div>
                                    <!--begin::کاربر details-->
                                </td>
                                <!--end::کاربر=-->
                                <!--begin::سطح دسترسی=-->
                                <td>
                                    {{ $s->text }}
                                </td>
                                <!--end::سطح دسترسی=-->
                                <!--begin::اخرین ورود=-->
                                <td>
                                        <div class="badge badge-light-success fw-bold">
                                            @if($s->period == "Once")
                                                یکبار
                                            @elseif($s->period == "Daily")
                                                روزانه
                                            @elseif($s->period == "Weekly")
                                                هفتگی
                                            @elseif($s->period == "Monthly")
                                                ماهانه
                                            @elseif($s->period == "Yearly")
                                                سالانه
                                            @endif

                                        </div>

                                </td>
                                <!--end::اخرین ورود=-->

                                <!--begin::پیوستنed-->
                                <td>{{ $s->date." ".$s->time }}</td>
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
                                            <a href="{{ route('deleteAutomation',$s->id) }}" class="menu-link px-3" data-kt-users-table-filter="delete_row">حذف</a>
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
        </div>
    </div>


@endsection

@section('footer_scripts')
    <script src="https://unpkg.com/persian-date@1.1.0/dist/persian-date.min.js"></script>
    <script src="https://unpkg.com/persian-datepicker@1.2.0/dist/js/persian-datepicker.min.js"></script>
    <script src="//cdnjs.cloudflare.com/ajax/libs/timepicker/1.3.5/jquery.timepicker.min.js"></script>
    <script>
        $('.timepicker').timepicker({
            timeFormat: 'H:mm',
            interval: 30,
            minTime: '8:00',
            maxTime: '21:00',
            defaultTime: '11',
            startTime: '8:00',
            dynamic: false,
            dropdown: true,
            scrollbar: true
        });
        $('.pdatepicker').persianDatepicker({
            observer: true,
            format: 'YYYY/MM/DD',
            altField: '.observer-example-alt'
        });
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

            document.getElementById("smstext").innerHTML = data[e.value];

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
                document.getElementById("divsmstext"+a).outerHTML+= '<div class="row mb-6" id="divsmstext'+b+'">\n' +
                    '                        <label class="col-lg-12 col-form-label required fw-semibold fs-6">'+value[0]+'\n' +
                    '                        </label>\n' +
                    '                        <div class="col-lg-12 fv-row">\n' +
                    '                            <select id="myselect-'+b+'" onchange="checkCustom(this,'+b+',Event)" name="fields[]" class="form-control form-control-lg form-control-solid">\n' +
                    '                                <option value="name">نام</option>\n' +
                    '                                <option value="phone">تلفن</option>\n' +
                    '                                <option value="gender">جنسیت</option>\n' +
                    '                                <option value="custom">دلخواه</option>\n' +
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

    <script>
        function checkCustom(el,bnum,event) {
            //console.log(el.value);
            event.preventDefault;
            const direction = el.value;
            //el.preventDefault();
            if(direction === "custom"){
                document.getElementById("divsmstext"+bnum).outerHTML+='<div class="col-lg-12 fv-row mt-2" id="myinnput-'+bnum+'"><input type="text" class="form-control form-control-lg form-control-solid" name="customs[]" placeholder="مقدار دلخواه"/></div>';
                document.getElementById("myselect-"+bnum).value="custom";
            }else{
                var elem = document.getElementById("myinnput-"+bnum);
                if(elem) {
                    elem.remove();
                }
            }
        }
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

