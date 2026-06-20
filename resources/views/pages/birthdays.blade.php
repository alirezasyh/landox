@extends('master')
@section('pageTitle')
    متولدین امروز
@endsection
@section('content')
    <!--begin::Tab Content-->
    <div class="tab-content">
        <!--begin::Tab pane-->
        <div id="kt_project_users_card_pane" class="tab-pane fade show active">
            <!--begin::Row-->
            <div class="row g-6 g-xl-9">



                @foreach($customers as $customer)
                <!--begin::Col-->
                <div class="col-md-3 col-xxl-4">
                    <!--begin::کارت-->
                    <div class="card">
                        <!--begin::کارت body-->
                        <div class="card-body d-flex flex-center flex-column pt-12 p-9">
                            <!--begin::Avatar-->
                            <div class="symbol symbol-65px symbol-circle mb-5">
                                @if($customer->gender == 1)
                                    <img src="{{ asset('media/svg/avatars/001-boy.svg') }}" alt="image" />
                                @elseif($customer->gender == 2)
                                    <img src="{{ asset('media/svg/avatars/002-girl.svg') }}" alt="image" />
                                @else
                                    <img src="{{ asset('media/svg/avatars/blank.svg') }}" alt="image" />
                                @endif

                                <div class="bg-success position-absolute border border-4 border-body h-15px w-15px rounded-circle translate-middle start-100 top-100 ms-n3 mt-n3"></div>
                            </div>
                            <!--end::Avatar-->
                            <!--begin::نام-->
                            <a href="#" class="fs-4 text-gray-800 text-hover-primary fw-bold mb-0">{{ $customer->name }}</a>
                            <!--end::نام-->
                            <!--begin::جایگاه-->
                            <div class="fw-semibold text-gray-400 mb-6">{{ $customer->phone }}</div>
                            <!--end::جایگاه-->
                            <!--begin::Info-->
                            <div class="d-flex flex-center flex-wrap">

                                <!--begin::Stats-->
                                <div class="border border-gray-300 border-dashed rounded min-w-80px py-3 px-4 mx-2 mb-3">
                                    <div class="fs-6 fw-bold text-gray-700">{{ $customer->totalShopping }}</div>
                                    <div class="fw-semibold text-gray-400">تعداد خرید</div>
                                </div>
                                <!--end::Stats-->
                                <!--begin::Stats-->
                                <div class="border border-gray-300 border-dashed rounded min-w-80px py-3 px-4 mx-2 mb-3">
                                    <div class="fs-6 fw-bold text-gray-700">{{ $customer->sumShopping }}</div>
                                    <div class="fw-semibold text-gray-400">فروش</div>
                                </div>
                                <!--end::Stats-->
                            </div>
                            <!--end::Info-->
                        </div>
                        <!--end::کارت body-->
                    </div>
                    <!--end::کارت-->
                </div>
                <!--end::Col-->
                    @endforeach



            </div>
            <!--end::Row-->

        </div>
        <!--end::Tab pane-->
@endsection
