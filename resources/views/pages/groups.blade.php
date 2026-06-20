@extends('master')
@section('pageTitle')
    مدیریت و گروهبندی مشتریان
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
                            ایجاد گروه کاربران
                        </div>
                        <!--end::جستجو-->
                    </div>
                </div>
                <!--begin::کارت body-->
                <div class="card-body py-4">
                    <form method="post" action="{{ route('addGroup') }}">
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
                                    <input type="text" name="title" class="form-control form-control-lg form-control-solid mb-3 mb-lg-0" placeholder="عنوان گروه" />
                                </div>
                                <!--end::Col-->

                            </div>
                            <!--end::Col-->
                        </div>
                        <!--end::Input group-->


                        <!--begin::Input group-->
                        <div class="row mb-6">
                            <!--begin::Tags-->
                            <label class="col-lg-12 col-form-label required fw-semibold fs-6">توضیحات (اختیاری)
                            </label>
                            <!--end::Tags-->
                            <!--begin::Col-->
                            <div class="col-lg-12 fv-row">
                                <textarea type="text" name="describe" id="describe" class="form-control form-control-lg form-control-solid"></textarea>
                            </div>
                            <!--end::Col-->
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

                            <th class="min-w-125px">عنوان</th>
                            <th class="min-w-125px">توضیحات</th>
                            <th class="min-w-125px">تعداد کاربران این گروه</th>
                            <th class="min-w-125px">تاریخ ثبت</th>
                            <th class="text-end min-w-100px">عملیات</th>
                        </tr>
                        <!--end::Table row-->
                        </thead>
                        <!--end::Table head-->
                        <!--begin::Table body-->
                        <tbody class="text-gray-600 fw-semibold">
                        <!--begin::Table row-->
                        @foreach($groups as $g)
                            <!--begin::Table row-->
                            <tr>
                                <!--begin::کاربر=-->
                                <td class="d-flex align-items-center">

                                    <!--begin::کاربر details-->
                                    <div class="d-flex flex-column">
                                        <a href="#" onclick="getUsersGroup('{{ $g->id }}','{{ $g->title }}')" data-bs-toggle="modal" data-bs-target="#kt_modal_showUser" class="text-gray-800 text-hover-primary mb-1">{{ $g->title }}</a>
                                        <span></span>
                                    </div>
                                    <!--begin::کاربر details-->
                                </td>
                                <!--end::کاربر=-->
                                <!--begin::سطح دسترسی=-->
                                <td>
                                    {{ $g->describe }}
                                </td>
                                <!--end::سطح دسترسی=-->
                                <!--begin::اخرین ورود=-->
                                <td>
                                    <div class="badge badge-light-success fw-bold">
                                        {{ sizeof($g->users) }}
                                    </div>

                                </td>
                                <!--end::اخرین ورود=-->

                                <!--begin::پیوستنed-->
                                <td>{{ Helper::toJalaliCustom(explode(" ",$g->created_at)[0])." ".explode(" ",$g->created_at)[1] }}</td>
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
                                            <a href="#" class="menu-link px-3" onclick="setGroupForSms('{{ $g->id }}','{{ $g->title }}')" data-bs-toggle="modal" data-bs-target="#kt_modal_sendSms">ارسال پیامک</a>
                                        </div>
                                        <!--end::Menu item-->
                                        <!--begin::Menu item-->
                                        <div class="menu-item px-3">
                                            <a href="#" class="menu-link px-3" onclick="setGroup('{{ $g->id }}','{{ $g->title }}')" data-bs-toggle="modal" data-bs-target="#kt_modal_addUser">افزودن کاربر</a>
                                        </div>
                                        <!--end::Menu item-->
                                        <!--begin::Menu item-->
                                        <div class="menu-item px-3">
                                            <a href="#" class="menu-link px-3" onclick="openConfrimDial('{{ $g->id }}')" data-kt-users-table-filter="delete_row">حذف</a>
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


    <div class="modal fade" id="kt_modal_addUser" tabindex="-1" aria-hidden="true">
        <!--begin::Modal dialog-->
        <div class="modal-dialog modal-dialog-centered mw-900px">
            <!--begin::Modal content-->
            <div class="modal-content">
                <!--begin::Modal header-->
                <div class="modal-header">
                    <h2 id="title-modal">اضافه کردن اعضا به گروه:</h2>
                </div>

                <div class="modal-body py-lg-10 px-lg-10">
                    <form method="post" action="{{ route('addUserToGroup') }}">
                        {{ csrf_field() }}

                        <input type="hidden" name="gid" id="gid"/>

                        <!--begin::Input group-->
                        <div class="fv-row mb-10">
                            <!--begin::Tags-->
                            <label class="required fs-5 fw-semibold mb-2">لیست اعضا</label>
                            <!--end::Tags-->
                            <!--begin::Input-->
                            <input class="form-control d-flex align-items-center" value="" id="kt_tagify_users" name="users"/>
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
                    <h2 id="title-modal-sms">ارسال پیامک به گروه:</h2>
                </div>

                <div class="modal-body py-lg-10 px-lg-10">
                    <form method="post" action="{{ route('sendSmsToGroup') }}">
                        {{ csrf_field() }}

                        <input type="hidden" name="gid_sms" id="gid_sms"/>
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
                        <div class="fv-row mb-10" id="divsmstext1">
                            <!--begin::Tags-->
                            <label class="required fs-5 fw-semibold mb-2">پیشنمایش متن پیامک ارسالی</label>
                            <!--end::Tags-->
                            <!--begin::Input-->
                            <textarea type="text" class="form-control form-control-lg form-control-solid" onchange="regeneratePattern()" name="send_text" id="smstext" placeholder="" disabled></textarea>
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

    <div class="modal fade" id="kt_modal_showUser" tabindex="-1" aria-hidden="true">
        <!--begin::Modal dialog-->
        <div class="modal-dialog modal-dialog-centered mw-900px">
            <!--begin::Modal content-->
            <div class="modal-content">
                <!--begin::Modal header-->
                <div class="modal-header">
                    <h2 id="title-modal-userGroup">لیست اعضا گروه:</h2>
                </div>


                <div class="modal-body py-lg-10 px-lg-10">
                    <form method="post" action="{{ route('deleteFromGroup') }}">
                        {{ csrf_field() }}
                        <input type="hidden" name="gid" id="gid_delete"/>

                            <!--begin::Input group-->
                            <div class="fv-row mb-10">
                                <!--begin::Tags-->
                                <label class="required fs-5 fw-semibold mb-2">لیست اعضایی که میخواهید آن ها را حذف کنید</label>
                                <!--end::Tags-->
                                <!--begin::Input-->
                                <input class="form-control d-flex align-items-center" value="" id="kt_tagify_GroupUsers" name="deletingUsers"/>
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
                </form>
                    <!--begin::Table-->
                    <table class="table align-middle table-row-dashed fs-6 gy-5" id="kt_datatable_groupUsers">
                        <!--begin::Table head-->
                        <thead>
                        <!--begin::Table row-->
                        <tr class="text-start text-muted fw-bold fs-7 text-uppercase gs-0">

                            <th class="min-w-125px">کد</th>
                            <th class="min-w-125px">نام</th>
                            <th class="min-w-125px">شماره تلفن</th>
                            <th class="text-end min-w-100px">عملیات</th>
                        </tr>
                        <!--end::Table row-->
                        </thead>
                        <!--end::Table head-->
                        <!--begin::Table body-->
                        <tbody class="text-gray-600 fw-semibold" id="tbody-modal-group">
                        <!--begin::Table row-->

                        </tbody>
                        <!--end::Table body-->
                    </table>
                    <!--end::Table-->
                </div>
            </div>
        </div>
    </div>


@endsection

@section('footer_scripts')
    <script>
        let usersGroup=[];
        function getUsersGroup(id,name){
            var table = document.getElementById('tbody-modal-group');
            document.getElementById('title-modal-userGroup').innerHTML = "لیست اعضا گروه:"+name;
            document.getElementById('gid_delete').value = id;
            $.get('api/getGroupUsers/'+id,function (data){
                //data = JSON.stringify(data);
                table.innerHTML="";
                usersGroup = data;
                var inputElm = document.querySelector('#kt_tagify_GroupUsers');

                const usersList2 = usersGroup;

                function tagTemplate(tagData) {
                    return `
        <tag title="${(tagData.name)}"
                contenteditable='false'
                spellcheck='false'
                tabIndex="-1"
                class="${this.settings.classNames.tag} ${tagData.class ? tagData.class : ""}"
                ${this.getAttributes(tagData)}>
            <x title='' class='tagify__tag__removeBtn' role='button' aria-label='remove tag'></x>
            <div class="d-flex align-items-center">
                <div class='tagify__tag__avatar-wrap ps-0'>
                    <img onerror="this.style.visibility='hidden'" class="rounded-circle w-25px me-2" src="media/${tagData.avatar}">
                </div>
                <span class='tagify__tag-text'>${tagData.name} | ${tagData.phone}</span>
            </div>
        </tag>
    `;
                }

                function suggestionItemTemplate(tagData) {
                    return `
        <div ${this.getAttributes(tagData)}
            class='tagify__dropdown__item d-flex align-items-center ${tagData.class ? tagData.class : ""}'
            tabindex="0"
            role="option">

            ${tagData.avatar ? `
                    <div class='tagify__dropdown__item__avatar-wrap me-2'>
                        <img onerror="this.style.visibility='hidden'"  class="rounded-circle w-50px me-2" src="media/${tagData.avatar}">
                    </div>` : ''
                    }

            <div class="d-flex flex-column">
                <strong>${tagData.name}</strong>
                <span>${tagData.phone}</span>
            </div>
        </div>
    `;
                }

                // initialize Tagify on the above input node reference
                var tagify = new Tagify(inputElm, {
                    tagTextProp: 'name', // very important since a custom template is used with this property as text. allows typing a "value" or a "name" to match input with whitelist
                    enforceWhitelist: true,
                    skipInvalid: true, // do not remporarily add invalid tags
                    dropdown: {
                        closeOnSelect: false,
                        enabled: 0,
                        classname: 'users-list',
                        searchKeys: ['name', 'phone']  // very important to set by which keys to search for suggesttions when typing
                    },
                    templates: {
                        tag: tagTemplate,
                        dropdownItem: suggestionItemTemplate
                    },
                    whitelist: usersList2
                })

                tagify.on('dropdown:show dropdown:updated', onDropdownShow)
                tagify.on('dropdown:select', onSelectSuggestion)

                var addAllSuggestionsElm;

                function onDropdownShow(e) {
                    var dropdownContentElm = e.detail.tagify.DOM.dropdown.content;

                    if (tagify.suggestedListItems.length > 1) {
                        addAllSuggestionsElm = getAddAllSuggestionsElm();

                        // insert "addAllSuggestionsElm" as the first element in the suggestions list
                        dropdownContentElm.insertBefore(addAllSuggestionsElm, dropdownContentElm.firstChild)
                    }
                }

                function onSelectSuggestion(e) {
                    if (e.detail.elm == addAllSuggestionsElm)
                        tagify.dropdown.selectAll.call(tagify);
                }

                // create a "add all" custom suggestion element every time the dropdown changes
                function getAddAllSuggestionsElm() {
                    // suggestions items should be based on "dropdownItem" template
                    return tagify.parseTemplate('dropdownItem', [{
                            class: "addAll",
                            name: "افزودن همه",
                            phone: tagify.settings.whitelist.reduce(function (remainingSuggestions, item) {
                                return tagify.isTagDuplicate(item.value) ? remainingSuggestions : remainingSuggestions + 1
                            }, 0) + " عضو"
                        }]
                    )
                }
               data.forEach(function (value){
                   table.innerHTML+='<tr>'+
                       '<td class="d-flex align-items-center"> <div class="symbol symbol-50px me-5">'+
                       '<span class="symbol-label">'+
                       '<img src="media/'+value.avatar+'" class="h-50 align-self-center" alt="" /></span></div>'+
                       '<div class="d-flex flex-column">'+
                       '<a href="#"  class="text-gray-800 text-hover-primary mb-1">'+value.id+'</a>'+
                       '<span></span>'+
                       '</div>'+
                       '</td>'+
                       '<td>'+
                       value.name+
                       '</td>'+
                       '<td>'+
                       '<div class="badge badge-light-success fw-bold">'+
                       value.phone+
                       '</div>'+
                       '</td>'+
                       '<td class="text-end"><form method="post" action="/deleteFromGroupSinge/'+id+'/'+value.id+'">'+
                       '{{ csrf_field() }}'+
                       '<button type="submit" class="btn btn-light btn-active-light-primary btn-sm" >حذف از گروه</button></form>'+
                       '</td>'+
                       '</tr>';
               });
            });
        }
        function setGroup(id,title){
            document.getElementById('gid').value = id;
            document.getElementById('title-modal').innerText = "اضافه کردن اعضا به گروه:" + title;
        }
        function setGroupForSms(id,title){
            document.getElementById('gid_sms').value = id;
            document.getElementById('title-modal-sms').innerText = "ارسال پیامک به گروه:" + title;
        }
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
    <script>
        var inputElm = document.querySelector('#kt_tagify_users');

        const usersList = {!! $users !!};

        function tagTemplate(tagData) {
            return `
        <tag title="${(tagData.name)}"
                contenteditable='false'
                spellcheck='false'
                tabIndex="-1"
                class="${this.settings.classNames.tag} ${tagData.class ? tagData.class : ""}"
                ${this.getAttributes(tagData)}>
            <x title='' class='tagify__tag__removeBtn' role='button' aria-label='remove tag'></x>
            <div class="d-flex align-items-center">
                <div class='tagify__tag__avatar-wrap ps-0'>
                    <img onerror="this.style.visibility='hidden'" class="rounded-circle w-25px me-2" src="media/${tagData.avatar}">
                </div>
                <span class='tagify__tag-text'>${tagData.name} | ${tagData.phone}</span>
            </div>
        </tag>
    `;
        }

        function suggestionItemTemplate(tagData) {
            return `
        <div ${this.getAttributes(tagData)}
            class='tagify__dropdown__item d-flex align-items-center ${tagData.class ? tagData.class : ""}'
            tabindex="0"
            role="option">

            ${tagData.avatar ? `
                    <div class='tagify__dropdown__item__avatar-wrap me-2'>
                        <img onerror="this.style.visibility='hidden'"  class="rounded-circle w-50px me-2" src="media/${tagData.avatar}">
                    </div>` : ''
            }

            <div class="d-flex flex-column">
                <strong>${tagData.name}</strong>
                <span>${tagData.phone}</span>
            </div>
        </div>
    `;
        }

        // initialize Tagify on the above input node reference
        var tagify = new Tagify(inputElm, {
            tagTextProp: 'name', // very important since a custom template is used with this property as text. allows typing a "value" or a "name" to match input with whitelist
            enforceWhitelist: true,
            skipInvalid: true, // do not remporarily add invalid tags
            dropdown: {
                closeOnSelect: false,
                enabled: 0,
                classname: 'users-list',
                searchKeys: ['name', 'phone']  // very important to set by which keys to search for suggesttions when typing
            },
            templates: {
                tag: tagTemplate,
                dropdownItem: suggestionItemTemplate
            },
            whitelist: usersList
        })

        tagify.on('dropdown:show dropdown:updated', onDropdownShow)
        tagify.on('dropdown:select', onSelectSuggestion)

        var addAllSuggestionsElm;

        function onDropdownShow(e) {
            var dropdownContentElm = e.detail.tagify.DOM.dropdown.content;

            if (tagify.suggestedListItems.length > 1) {
                addAllSuggestionsElm = getAddAllSuggestionsElm();

                // insert "addAllSuggestionsElm" as the first element in the suggestions list
                dropdownContentElm.insertBefore(addAllSuggestionsElm, dropdownContentElm.firstChild)
            }
        }

        function onSelectSuggestion(e) {
            if (e.detail.elm == addAllSuggestionsElm)
                tagify.dropdown.selectAll.call(tagify);
        }

        // create a "add all" custom suggestion element every time the dropdown changes
        function getAddAllSuggestionsElm() {
            // suggestions items should be based on "dropdownItem" template
            return tagify.parseTemplate('dropdownItem', [{
                    class: "addAll",
                    name: "افزودن همه",
                    phone: tagify.settings.whitelist.reduce(function (remainingSuggestions, item) {
                        return tagify.isTagDuplicate(item.value) ? remainingSuggestions : remainingSuggestions + 1
                    }, 0) + " عضو"
                }]
            )
        }
        function openConfrimDial(id) {
            sweetAlert.fire()
            Swal.fire({
                html: 'آیا از حذف این گروه مطمئنید؟',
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

                $.post('{{ route('deleteGroup') }}',{ '_token': '{{ csrf_token() }}' ,'gid':id },function (data,e) {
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

                    toastr.info('گروه مورد نظر به همراه تمامی سوابق خرید حذف شد');

                    setTimeout(() => {
                        document.location.reload();
                    }, 1500);
                });

            });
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

