@extends('master')
@section('pageTitle')
    مدیریت قالب های پیامک
@endsection
@section('content')

    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <!--begin::کارت header-->
                <div class="card-header border-0 pt-6">
                    <!--begin::کارت title-->
                    <div class="card-title">
                        <h3>ایجاد قالب پیامک</h3>
                    </div>
                </div>

                <div class="card-body py-4">
                <form method="post" action="{{ route('addTemplate') }}">
                    {{ csrf_field() }}
                    <!--begin::Input group-->
                    <div class="row mb-6">
                        <!--begin::Tags-->
                        <label class="col-lg-12 col-form-label required fw-semibold fs-6">عنوان قالب پیامک</label>
                        <!--end::Tags-->
                        <!--begin::Col-->
                        <div class="col-lg-12 fv-row">
                            <input type="text" name="pattern_title" class="form-control form-control-lg form-control-solid"/>
                        </div>
                        <!--end::Col-->
                    </div>
                    <!--end::Input group-->


                    <!--begin::Input group-->
                    <div class="row mb-6">
                        <!--begin::Tags-->
                        <label class="col-lg-12 col-form-label required fw-semibold fs-6">متن پیامک</label>
                        <!--end::Tags-->
                        <!--begin::Col-->
                        <div class="col-lg-12 fv-row">
                            <textarea type="text" name="pattern_text" class="form-control form-control-lg form-control-solid"></textarea>
                        </div>
                        <!--end::Col-->
                    </div>
                    <!--end::Input group-->


                    <!--begin::عملیات buttons-->
                    <div class="row py-5">
                        <div class="col-md-9">
                            <!--begin::Button-->
                            <button type="submit" data-kt-ecommerce-settings-type="submit" class="btn btn-primary" >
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
    <br>

    <div class="row">
        <style>
            .invalid-pattern{
                border: 1px red solid;
            }
            .valid-pattern{
                border: 1px green solid;
            }
        </style>
        @foreach($templates as $t)
            @if($t->status !== 1)
                @continue
            @endif
        <div class="col-md-4">
            <div class="card">
                <!--begin::کارت header-->
                <div class="card-header border-0 pt-6">
                    <!--begin::کارت title-->
                    <div class="card-title">
                        <h3>{{ $t->title }}</h3>

                    </div>
                    <form method="post" action="{{ route('sendSmsTemplates') }}">
                        {{ csrf_field() }}
                    <!--begin::Input group-->
                    <div class="row mb-6">
                        <!--begin::Tags-->
                        <label class="col-lg-12 col-form-label required fw-semibold fs-6">شماره ای که قصد دارید به آن پیامک ارسال کنید</label>
                        <!--end::Tags-->
                        <!--begin::Col-->
                        <div class="col-lg-12 fv-row">
                            <input type="text" name="rec" class="form-control form-control-lg form-control-solid"/>
                        </div>
                        <!--end::Col-->
                    </div>
                    <!--end::Input group-->
                    {{ $t->text }}
                </div>
                <input type="hidden" name="tid" value="{{ $t->id }}"/>

                <div class="card-body py-4 ">

                        <?php
                        $pattern = '/{[A-Za-z0-9]+}/i';
                        preg_match_all($pattern, $t->text,$finds);
                        ?>


                    @foreach($finds[0] as $f)
                            <!--begin::Input group-->
                            <div class="row mb-6">
                                <!--begin::Tags-->
                                <label class="col-lg-12 col-form-label required fw-semibold fs-6">{{ $f }}</label>
                                <!--end::Tags-->
                                <!--begin::Col-->
                                <div class="col-lg-12 fv-row">
                                    <!--<input type="text" name="{{ str_replace("%","",$f) }}" class="form-control form-control-lg form-control-solid"/>-->
                                    <input type="text" name="fields[{{ str_replace("%","",$f) }}]" class="form-control form-control-lg form-control-solid"/>
                                </div>
                                <!--end::Col-->
                            </div>
                            <!--end::Input group-->
                    @endforeach


                    <!--begin::عملیات buttons-->
                        <div class="row py-5">
                            <div class="col-md-9">
                                <!--begin::Button-->
                                <button type="submit" data-kt-ecommerce-settings-type="submit" class="btn btn-primary" >
                                    <span class="indicator-label">ارسال پیامک</span>
                                </button>

                            </div>
                        </div>
                        <!--end::عملیات buttons-->
                </div>
                </form>

        </div>
        </div>
        @endforeach

        </div>



    <br>



    <br>
    <div class="row">
        <div class="col-md-12">

            <!--begin::کارت-->
            <div class="card">
                <!--begin::کارت header-->
                <div class="card-header border-0 pt-6">
                    <!--begin::کارت title-->
                    <div class="card-title">
                        <h3>لیست پترن ها</h3>
                    </div>
                    <!--begin::کارت title-->
                </div>
                <!--begin::کارت body-->
                <div class="card-body py-4">
                    <!--begin::Table-->
                    <table class="table align-middle table-row-dashed fs-6 gy-5" id="kt_table_کاربران">
                        <!--begin::Table head-->
                        <thead>
                        <!--begin::Table row-->
                        <tr class="text-start text-muted fw-bold fs-7 text-uppercase gs-0">

                            <th class="min-w-125px">عنوان/متن</th>

                            <th class="min-w-125px">تاریخ ثبت</th>
                            <th class="min-w-125px">وضعیت</th>
                            <th class="min-w-125px"> کنترل</th>
                        </tr>
                        <!--end::Table row-->
                        </thead>
                        <!--end::Table head-->
                        <!--begin::Table body-->
                        <tbody class="text-gray-600 fw-semibold">
                        <!--begin::Table row-->
                        @foreach($templates as $t)
                            <!--begin::Table row-->
                            <tr>

                                <!--begin::کاربر=-->
                                <td class="d-flex align-items-center">

                                    <!--begin::کاربر details-->
                                    <div class="d-flex flex-column">
                                        <a href="#" class="text-gray-800 text-hover-primary mb-1">{{ $t->title }}</a>
                                        <span>{{ $t->text }}</span>
                                    </div>
                                    <!--begin::کاربر details-->
                                </td>
                                <!--end::کاربر=-->

                                <!--begin::پیوستنed-->
                                <td>{{ Helper::toJalaliCustom(explode(" ",$t->created_at)[0])." ".explode(" ",$t->created_at)[1] }}</td>
                                <!--begin::پیوستنed-->
                                <td>
                                    @if($t->status == 0)
                                    <span class="badge badge-info">در انتظار تایید</span>
                                    @elseif($t->status == 1)
                                        <span class="badge badge-success">تایید شده</span>
                                    @else
                                        <span class="badge badge-danger">رد شده</span>
                                    @endif
                                </td>
                                <!--begin::عملیات=-->
                                <td>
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
                                            <a href="#" class="menu-link px-3" onclick="getSmsTemplateData('{{ $t->id }}','{{ $t->title }}',`{{ $t->text }}`)" data-bs-toggle="modal" data-bs-target="#kt_modal_editSmsTemplate">ویرایش</a>
                                        </div>
                                        <!--end::Menu item-->
                                        <!--begin::Menu item-->
                                        <div class="menu-item px-3">
                                            <a href="#" class="menu-link px-3" onclick="openConfrimDial('{{ $t->id }}')" data-kt-users-table-filter="delete_row">حذف</a>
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
        </div>
    </div>


    <div class="modal fade" id="kt_modal_editSmsTemplate" tabindex="-1" aria-hidden="true">
        <!--begin::Modal dialog-->
        <div class="modal-dialog modal-dialog-centered mw-900px">
            <!--begin::Modal content-->
            <div class="modal-content">
                <!--begin::Modal header-->
                <div class="modal-header">
                    <h2>ویرایش کاربر</h2>
                </div>

                <div class="modal-body py-lg-10 px-lg-10">
                    <form method="post" action="{{ route('editSmsTemplate') }}">
                        {{ csrf_field() }}

                        <input type="hidden" name="tid" id="tid"/>

                        <div class="fv-row mb-10">
                            <!--begin::Tags-->
                            <label class="required fs-5 fw-semibold mb-2">عنوان</label>
                            <!--end::Tags-->
                            <!--begin::Input-->
                            <input type="text" class="form-control form-control-lg form-control-solid" name="title" id="title" placeholder=""/>
                            <!--end::Input-->
                        </div>
                        <!--end::Input group-->
                        <!--begin::Input group-->
                        <div class="fv-row mb-10">
                            <!--begin::Tags-->
                            <label class="required fs-5 fw-semibold mb-2">متن پیامک</label>
                            <!--end::Tags-->
                            <!--begin::Input-->
                            <textarea type="text" class="form-control form-control-lg form-control-solid" name="sms_text" id="sms_text" placeholder=""></textarea>
                            <!--end::Input-->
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
                        <script>
                            function getSmsTemplateData(id,title,text){
                                document.getElementById('tid').value = id;
                                document.getElementById('sms_text').innerHTML = text;
                                document.getElementById('title').value = title;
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
                text: "آیا از حذف این قالب پیامک مطمئنید؟",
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
                $.post('{{ route('deleteSmsTemplates') }}',{ '_token': '{{ csrf_token() }}' ,'tid':id },function (data,e) {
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

                    toastr.info('قالب مورد نظر حذف شد');
                    setTimeout(() => {
                        document.location.reload();
                    }, 1500);
                });

            });
        }
    </script>
@endsection
