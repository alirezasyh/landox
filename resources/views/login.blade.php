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
                    <form class="form w-100" novalidate="novalidate" method="post" data-kt-redirect-url="#" action="{{ route('loginPost') }}">
                        <!--begin::Heading-->
                        {{ csrf_field() }}
                        <div class="text-center mb-11">
                            <!--begin::Title-->
                            <h1 class="text-dark fw-bolder mb-3">ورود</h1>
                            <!--end::Title-->
                            <p><a href="{{ route('loginOtp1') }}">ورود با رمز یکبار مصرف</a> </p>
                        </div>
                        <!--begin::Heading-->
                        <!--begin::Separator-->
                        <div class="separator separator-content my-14">
                            <!--<span class="w-125px text-gray-500 fw-semibold fs-7">با رمز ثابت</span>-->
                        </div>
                        <!--end::Separator-->
                        <!--begin::Input group=-->
                        <div class="fv-row mb-8">
                            <!--begin::ایمیل-->
                            <input type="text" placeholder="شماره موبایل" name="phone" autocomplete="off" class="form-control bg-transparent" />
                            <!--end::ایمیل-->
                        </div>
                        <!--end::Input group=-->
                        <div class="fv-row mb-3">
                            <!--begin::password-->
                            <input type="password" placeholder="کلمه عبور" name="password" autocomplete="off" class="form-control bg-transparent" />
                            <!--end::password-->
                        </div>
                        <!--end::Input group=-->
                        <!--begin::Wrapper-->
                        <div class="d-flex flex-stack flex-wrap gap-3 fs-base fw-semibold mb-8">
                            <div></div>
                            <!--begin::Link
                            <a href="#" class="link-primary">رمز عبور یکبار مصرف</a>-->
                            <!--end::Link-->
                        </div>
                        <!--end::Wrapper-->
                        <!--begin::ثبت button-->
                        <div class="d-grid mb-10">
                            <button type="submit" id="kt_sign_in_submit" class="btn btn-primary">
                                <!--begin::Indicator label-->
                                <span class="indicator-label">ورود</span>
                                <!--end::Indicator label-->
                                <!--begin::Indicator progress-->
                                <span class="indicator-progress">لطفا صبر کنید...
										<span class="spinner-border spinner-border-sm align-middle ms-2"></span></span>
                                <!--end::Indicator progress-->
                            </button>
                        </div>
                        <!--end::ثبت button-->

                    </form>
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
