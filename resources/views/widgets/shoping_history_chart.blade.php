<?php
$shops=\App\Models\shoping_history::where("user_id",Auth::user()->id)->orderby('created_at','desc')->get()->take(7);
?>
<!--begin::مخلوط Widget 5-->
<div class="card card-xl-stretch mb-xl-8">
    <!--begin::Beader-->
    <div class="card-header border-0 py-5">
        <h3 class="card-title align-items-start flex-column">
            <span class="card-label fw-bold fs-3 mb-1">فروش ها</span>
            <span class="text-muted fw-semibold fs-7">اخرین فروش های مجموعه شما</span>
        </h3>

    </div>
    <!--end::Header-->
    <!--begin::Body-->
    <div class="card-body d-flex flex-column">
        <!--begin::Chart-->
        <div class="mixed-widget-5-chart card-rounded-top" data-kt-chart-color="primary" style="height: 150px"></div>
        <!--end::Chart-->
        <!--begin::آیتمs-->
        <div class="mt-5">
            @foreach($shops as $shop)
                <!--begin::آیتم-->
                <div class="d-flex flex-stack mb-5">
                    <!--begin::Section-->
                    <div class="d-flex align-items-center me-2">
                        <!--begin::Symbol-->
                        <div class="symbol symbol-50px me-3">
                            <div class="symbol-label bg-light">
                                @if($shop->user)
                                    @if($shop->user->gender==1)
                                        <img src="{{ asset("media/svg/avatars/001-boy.svg") }}" class="h-50 align-self-center" alt="" />
                                    @endif
    
                                    @if($shop->user->gender==2)
                                        <img src="{{ asset("media/svg/avatars/002-girl.svg") }}" class="h-50 align-self-center" alt="" />
                                    @endif
    
                                    @if($shop->user->gender==3)
                                        <img src="{{ asset("media/svg/avatars/blank.svg") }}" class="h-50 align-self-center" alt="" />
                                    @endif
                                @else
                                    <img src="{{ asset("media/svg/avatars/blank.svg") }}" class="h-50 align-self-center" alt="" />
                                @endif
                            </div>
                        </div>
                        <!--end::Symbol-->
                        <!--begin::Title-->
                        <div>
                            @if(isset($shop->user))
                            <a href="{{ route('shopHistoryDetails',$shop->id) }}" class="fs-6 text-gray-800 text-hover-primary fw-bold">{{ $shop->user->name }}</a>
                            <div class="fs-7 text-muted fw-semibold mt-1">{{ $shop->user->phone }}</div>
                            @else
                                <a href="#" class="fs-6 text-gray-800 text-hover-primary fw-bold">نام پیدا نشد</a>
                                <div class="fs-7 text-muted fw-semibold mt-1">کاربر حذف شده</div>
                            @endif
                        </div>
                        <!--end::Title-->
                    </div>
                    <!--end::Section-->
                    <!--begin::Tags-->
                    <div class="badge badge-light fw-semibold py-4 px-3">{{ $shop->price }}</div>
                    <!--end::Tags-->
                </div>
                <!--end::آیتم-->
            @endforeach

        </div>
        <!--end::آیتمs-->
    </div>
    <!--end::Body-->
</div>
<!--end::مخلوط Widget 5-->
