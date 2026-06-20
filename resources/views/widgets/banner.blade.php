<?php
$data = file_get_contents("http://webmaso.com/getBanner.php?api=".$_SERVER['HTTP_HOST']);
if ($data=="not found"){
    $data = [
        "banner"=>"https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcTotKG6mYu8rwf3FWvtGRueti8BKqaHTaMKYg&usqp=CAU",
            "link"=>"https://webmaso.com",
            "text"=>"ما در حال کار هستیم
            <br />برای تقویت خلق و خوی دوست داشتنی",
            "btn_text"=>"ساختن  فروشگاه",
            "btn_color"=>"btn-success",
        ];
    $data = json_encode($data);

    $data = json_decode($data);

}else{

    $data = json_decode($data);
}

?>
<!--begin::Engage widget 1-->
<div class="card bgi-position-y-bottom bgi-position-x-end bgi-no-repeat bgi-size-cover min-h-250px bg-primary mb-5 mb-xl-8" style="background-color: ;background-position: 100% 100%;background-image:url('{{ $data->banner }}')" data-theme="light">
    <!--begin::Body-->
    <div class="card-body d-flex flex-column justify-content-center ps-lg-12">
        <!--begin::Title-->
        <h3 class="text-white fs-2qx fw-bold mb-7">{!! $data->text !!}</h3>
        <!--end::Title-->
        <!--begin::Actions-->
        <div class="m-0">
            <a href='{{ $data->link }}' class="btn {{ $data->btn_color }} fw-semibold px-6 py-3">{{ $data->btn_text }}</a>
        </div>
        <!--begin::Actions-->
    </div>
    <!--end::Body-->
</div>
<!--end::Engage widget 1-->
