<!DOCTYPE html>
<html direction="rtl" dir="rtl" style="direction: rtl" lang="{{app()->getLocale()}}">
<!--begin::Head-->
<head><base href="../../../">
    <meta charset="utf-8" />
    <title>{{config('app.name')}} | {{__('Login')}} </title>
    <meta name="description" content="Login page example" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <!--begin::Fonts-->
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Poppins:300,400,500,600,700" />
    <!--end::Fonts-->
    <!--begin::Page Custom Styles(used by this page)-->
    <link href="/admin_main/css/pages/login/login-1.css?v=7.0.5" rel="stylesheet" type="text/css" />
    <!--end::Page Custom Styles-->
    <!--begin::Global Theme Styles(used by all pages)-->
    <link href="/admin_main/plugins/global/plugins.bundle.rtl.css?v=7.0.5" rel="stylesheet" type="text/css" />
    <link href="/admin_main/plugins/custom/prismjs/prismjs.bundle.rtl.css?v=7.0.5" rel="stylesheet" type="text/css" />
    <link href="/admin_main/css/style.bundle.rtl.css?v=7.0.5" rel="stylesheet" type="text/css" />
    <!--end::Global Theme Styles-->
    <!--begin::Layout Themes(used by all pages)-->
    <link href="/admin_main/css/themes/layout/header/base/light.rtl.css?v=7.0.5" rel="stylesheet" type="text/css" />
    <link href="/admin_main/css/themes/layout/header/menu/light.rtl.css?v=7.0.5" rel="stylesheet" type="text/css" />
    <link href="/admin_main/css/themes/layout/brand/dark.rtl.css?v=7.0.5" rel="stylesheet" type="text/css" />
    <link href="/admin_main/css/themes/layout/aside/dark.rtl.css?v=7.0.5" rel="stylesheet" type="text/css" />
    <!--end::Layout Themes-->
    <!--end::Layout Themes-->

    <link rel="shortcut icon" href="logo.png" />
</head>
<!--end::Head-->
<!--begin::Body-->
<body id="kt_body" class="page-loading-enabled page-loading header-fixed header-mobile-fixed subheader-enabled subheader-fixed aside-enabled aside-fixed aside-minimize-hoverable page-loading">
<!--begin::Main-->
<div class="d-flex flex-column flex-root">
    <!--begin::Login-->
    <div class="login login-1 login-signin-on d-flex flex-column flex-lg-row flex-column-fluid bg-black-img" id="kt_login">
        <!--begin::Aside-->
        <div class="login-aside d-flex flex-column flex-row-auto" style="background-color: #CEA04C;" >
            <!--begin::Aside Top-->
            <div class="d-flex flex-column-auto flex-column pt-lg-40 pt-15">
                <!--begin::Aside header-->
                <a href="javascript:;" class="text-center mb-10">
                    <img src="logo.png" alt="">
                </a>
                <!--end::Aside header-->
                <!--begin::Aside title-->
                <h3 class="font-weight-bolder text-center font-size-h4 font-size-h1-lg" style="color: #ffffff;">Samee
                    <br>
                    {{__('admin.welcome-login-text')}}
                </h3>
                <!--end::Aside title-->
            </div>
            <!--end::Aside Top-->
            <!--begin::Aside Bottom-->
            <div class="aside-img d-flex flex-row-fluid bgi-no-repeat bgi-position-y-bottom bgi-position-x-center" style="background-image: url(/admin_main/media/svg/illustrations/shopping.svg)"></div>
            <!--end::Aside Bottom-->
        </div>
        <!--begin::Aside-->
        <!--begin::Content-->
        <div class="login-content flex-row-fluid d-flex flex-column justify-content-center position-relative overflow-hidden p-7 mx-auto">
            <!--begin::Content body-->
            <div class="d-flex flex-column-fluid flex-center">
                <!--begin::Signin-->
                <div class="login-form ">
                    <!--begin::Form-->
                    @if(Session::has('error'))
                        <div class="alert alert-danger" role="alert">
                            {{ Session::get('error') }}
                        </div>
                    @endif
                    @if(Session::has('success'))
                        <div class="alert alert-success" role="alert">
                            {{ Session::get('success') }}
                        </div>
                    @endif

                    <form class="form fv-plugins-bootstrap fv-plugins-framework" novalidate="novalidate" action="{{route('admin.submit.forget-password')}}" method="post" id="kt_login_forgot_form">
                      @csrf
                        <!--begin::Title-->
                        <div class="pb-13 pt-lg-0 pt-5">
                            <h3 class="font-weight-bolder text-dark font-size-h4 font-size-h1-lg">{{__('admin.forget-password')}}</h3>
                            <p class="text-muted font-weight-bold font-size-h4">{{__('admin.enter-email-and-password')}}</p>
                        </div>
                        <!--end::Title-->
                        <!--begin::Form group-->
                        <div class="form-group fv-plugins-icon-container">
                            <input class="form-control form-control-solid h-auto py-7 px-6 rounded-lg font-size-h6" type="email" placeholder="{{__('admin.email')}}" name="email" autocomplete="off" value="{{old('email')}}">
                            <div class="fv-plugins-message-container"></div></div>
                        <!--end::Form group-->
                        <!--begin::Form group-->
                        <div class="form-group d-flex flex-wrap pb-lg-0">
                            <button type="submit" id="kt_login_forgot_submit" class="btn btn-primary font-weight-bolder font-size-h6 px-8 py-4 my-3 mr-4">{{__('admin.send')}}</button>
                        </div>
                        <!--end::Form group-->
                        <div></div></form>
                    <!--end::Form-->
                </div>                <!--end::Signin-->
            </div>
            <!--end::Content body-->
        </div>
        <!--end::Content-->
    </div>
    <!--end::Login-->
</div>

</body>
<!--end::Body-->
</html>
