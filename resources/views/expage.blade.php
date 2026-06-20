<!DOCTYPE html>
<html direction="rtl" dir="rtl" style="direction: rtl" >
<!--begin::Head-->
<head><base href="../../../"/>
    <title>پنل مدیریت باشگاه مشتریان</title>
    <meta charset="utf-8" />
    <meta name="description" content="پلتفرم باشگاه مشتریان ماسو٬ برند {{ Auth::user() !== null ? Auth::user()->shop_name : "" }}" />
    <meta name="keywords" content="{{ Auth::user() !== null ? Auth::user()->shop_name : "" }}" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <meta property="og:locale" content="en_US" />
    <meta property="og:type" content="article" />
    <link rel="shortcut icon" href="{{ asset("media/logos/favicon.svg") }}" />
    <!--begin::Fonts(mوatory for all pages)-->
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Inter:300,400,500,600,700" />
    <!--end::Fonts-->
    <!--begin::Global Stylesheets Bundle(mوatory for all pages)-->
    <link href="{{ asset("plugins/global/plugins.bundle.rtl.css") }}" rel="stylesheet" type="text/css" />
    <link href="{{ asset("css/style.bundle.rtl.css") }}" rel="stylesheet" type="text/css" />
    <!--end::Global Stylesheets Bundle-->
</head>
<!--end::Head-->
<!--begin::Body-->
<body id="kt_body" class="app-blank bgi-size-cover bgi-position-center bgi-no-repeat">
<!--begin::Theme mode setup on page load-->
<script>var defaultThemeMode = "light"; var themeMode; if ( document.documentElement ) { if ( document.documentElement.hasAttribute("data-theme-mode")) { themeMode = document.documentElement.getAttribute("data-theme-mode"); } else { if ( localStorage.getآیتم("data-theme") !== null ) { themeMode = localStorage.getآیتم("data-theme"); } else { themeMode = defaultThemeMode; } } if (themeMode === "system") { themeMode = window.matchMedia("(prefers-color-scheme: dark)").matches ? "dark" : "light"; } document.documentElement.setAttribute("data-theme", themeMode); }</script>
<!--end::Theme mode setup on page load-->
<!--begin::Main-->
<!--begin::Root-->
<div class="d-flex flex-column flex-root">
    <!--begin::Page bg image-->
    <style>body { background-image: url('{{ asset("media/auth/bg4.jpg") }}'); } [data-theme="dark"] body { background-image: url('assets/media/auth/bg4-dark.jpg'); }</style>
    <!--end::Page bg image-->
    <!--begin::احراز هویت - ورود -->
    <div class="d-flex flex-column flex-column-fluid flex-lg-row">
        <!--begin::کناری-->
        <div class="d-flex flex-center w-lg-50 pt-15 pt-lg-0 px-10">
            <!--begin::کناری-->
            <div class="d-flex flex-center flex-lg-start flex-column">
                <!--begin::Logo-->
                <a href="https://webmaso.com" class="mb-7" style="width: 100%">
                    <img alt="Logo" src="{{ asset("media/logos/mainlogo2.svg") }}" />
                </a>
                <!--end::Logo-->
                <!--begin::Title-->
                <h2 class="text-white fw-normal m-0">ابزارهایی را که برای کسب و کار شما طراحی شده اند به ارمغان بیاورید</h2>
                <!--end::Title-->
            </div>
            <!--begin::کناری-->
        </div>
        <!--begin::کناری-->
        <!--begin::Body-->
        <div class="d-flex flex-center w-lg-50 p-10">
            <!--begin::کارت-->
            <div class="card rounded-3 w-md-550px">
                <!--begin::کارت body-->
                <div class="card-body p-10 p-lg-20">
                    <!--begin::Form-->
                        <!--begin::Heading-->

                        <div class="text-center mb-11">
                            <!--begin::Title-->
                            <h1 class="text-dark fw-bolder mb-3">خطایی رخ داده است</h1>
                            <!--end::Title-->

                        </div>
                        <!--begin::Heading-->
                        <!--begin::Separator-->
                        <div class="separator separator-content my-14">
                            <!--<span class="w-125px text-gray-500 fw-semibold fs-7">با رمز ثابت</span>-->
                        </div>
                        <!--end::Separator-->
                        <!--begin::Input group=-->
                        <div class="fv-row mb-8">
                            <p>در هنگام ورود خطایی رخ داده است که ممکن است به یکی از دلایل زیر باشد:</p>
                            <p>۱-اعتبار پنل شما به پایان رسیده است</p>
                            <p>۲-پنل شما غیر فعال شده است</p>
                            <p><b>جهت رفع مشکل میتوانید با پشتیبانی وب ماسو از طریق پنل وب ماسو من در ارتباط باشید و یا با شماره <a href="tel:02191099320">021-91099320</a> تماس بگیرید.</b></p>
                        </div>
                        <!--end::Input group=-->
                        <!--begin::Wrapper-->
                        <div class="d-flex flex-stack flex-wrap gap-3 fs-base fw-semibold mb-8">
                            <div></div>
                            <!--begin::Link-->
                            <a href="https://my.webmaso.com" class="btn btn-primary link-primary">پنل وب ماسو من</a>
                            <!--end::Link-->
                        </div>
                        <!--end::Wrapper-->


                    <!--end::Form-->
                </div>
                <!--end::کارت body-->
            </div>
            <!--end::کارت-->
        </div>
        <!--end::Body-->
    </div>
    <!--end::احراز هویت - ورود-->
</div>
<!--end::Root-->
<!--end::Main-->
<!--begin::Javascript-->
<script>var hostUrl = "assets/";</script>
<!--begin::Global Javascript Bundle(mوatory for all pages)-->
<script src="{{ asset("plugins/global/plugins.bundle.js") }}"></script>
<script src="{{ asset("js/scripts.bundle.js") }}"></script>
<!--end::Global Javascript Bundle-->
<!--begin::سفارشی Javascript(used for this page only)-->
<script src="{{ asset("js/custom/authentication/sign-in/general.js") }}"></script>
<!--end::سفارشی Javascript-->
<!--end::Javascript-->
</body>
<!--end::Body-->
</html>
