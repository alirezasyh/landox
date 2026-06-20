<?php
$users=\App\Models\Customers::where("user_id",Auth::user()->id)->orderby('created_at','desc')->get()->take(7);
?>

<!--begin::لیست Widget 4-->
<div class="card mb-5 mb-xl-8">
    <!--begin::Header-->
    <div class="card-header border-0 pt-5">
        <h3 class="card-title align-items-start flex-column">
            <span class="card-label fw-bold text-dark">آخرین مشتریان</span>
            <span class="text-muted mt-1 fw-semibold fs-7">آخرین مشتریان ثبت شده</span>
        </h3>

    </div>
    <!--end::Header-->
    <!--begin::Body-->
    <div class="card-body pt-5">
        <!--begin::آیتم-->
        @foreach($users as $user)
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
                    <a href="{{ route('customerDetails',$user->id) }}" class="text-gray-800 text-hover-primary fs-6 fw-bold">{{ $user->name }}</a>
                    <span class="text-muted fw-semibold d-block fs-7"><a href="{{ route('customerDetails',$user->id) }}">{{ $user->phone }}</a></span>
                </div>
                <span class="badge badge-light fw-bold my-2">{{ $user->score }}</span>
            </div>
            <!--end::Section-->
        </div>
        <!--end::آیتم-->
        @endforeach



    </div>
    <!--end::Body-->
</div>
<!--end::لیست Widget 4-->

