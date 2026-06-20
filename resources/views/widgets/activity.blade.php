<?php
$Customers = \App\Models\Customers::where("user_id",Auth::user()->id)->orderBy('created_at', 'DESC')->get();
$shoping_history = \App\Models\shoping_history::where("user_id",Auth::user()->id)->orderBy('created_at', 'DESC')->get();

$merged = $shoping_history->merge($Customers);
$sorted = $merged->sortByDesc('created_at');
$results = $sorted->take(10);
?>
<!--begin::لیست Widget 5-->
<div class="card mb-5 mb-xl-8">
    <!--begin::Header-->
    <div class="card-header align-items-center border-0 mt-4">
        <h3 class="card-title align-items-start flex-column">
            <span class="fw-bold mb-2 text-dark">فعالیت ها</span>
            <span class="text-muted fw-semibold fs-7">890,344 فروش امروز</span>
        </h3>


    </div>
    <!--end::Header-->
    <!--begin::Body-->
    <div class="card-body pt-5">
        <!--begin::timeline-->
        <div class="timeline-label">
            @foreach($results as $res)
            <!--begin::آیتم-->
            <div class="timeline-item">
                <!--begin::Tags-->
                <div class="timeline-label fw-bold text-gray-800 fs-6">{{ explode(":",explode(" ",$res->created_at)[1])[0] }}:{{ explode(":",explode(" ",$res->created_at)[1])[1] }}</div>
                <!--end::Tags-->
                <!--begin::Badge-->
                <div class="timeline-badge">
                    <i class="fa fa-genderless @if(isset($res->sms)) text-success @else text-warning @endif fs-1"></i>
                </div>
                <!--end::Badge-->
                <!--begin::Text-->
                <div class="fw-mormal timeline-content text-gray-800 ps-3">
                    @if(isset($res->sms))
                        @if(isset($res->user))
                        خرید جدید برای <a href="{{ route('shopHistoryDetails',$res->id) }}">{{ $res->user->name }}</a> ثبت شد
                        @else
                            خرید جدید برای <a href="">کاربر حذف شده</a> ثبت شد
                        @endif
                    @else
                        کاربر جدید <a href="{{ route('customerDetails',$res->id) }}">{{ $res->phone }}</a> ثبت شد
                    @endif
                </div>
                <!--end::Text-->
            </div>
            <!--end::آیتم-->
            @endforeach

        </div>
        <!--end::timeline-->
    </div>
    <!--end: کارت Body-->
</div>
<!--end: لیست Widget 5-->
