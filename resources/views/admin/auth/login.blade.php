<!DOCTYPE html>
<html direction="rtl" dir="rtl" style="direction: rtl" lang="{{app()->getLocale()}}">
<!--begin::Head-->
<head><base href="../../../">
    <meta charset="utf-8" />
    <title> Enaba | {{__('Login')}} </title>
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

    <link rel="shortcut icon" href="/admin_main/media/images/login-logo.png" />
</head>
<!--end::Head-->
<!--begin::Body-->
<body id="kt_body" class="page-loading-enabled page-loading header-fixed header-mobile-fixed subheader-enabled subheader-fixed aside-enabled aside-fixed aside-minimize-hoverable page-loading">
<!--begin::Main-->
<div class="d-flex flex-column flex-root">
    <!--begin::Login-->
    <div class="login login-1 login-signin-on d-flex flex-column flex-lg-row flex-column-fluid bg-black-img" id="kt_login">
        <!--begin::Aside-->
        <div class="login-aside d-flex flex-column flex-row-auto" style="background-color: #CEA04C;">
            <!--begin::Aside Top-->
            <div class="d-flex flex-column-auto flex-column pt-lg-10 pt-15">
                <!--begin::Aside header-->
                <!--end::Aside header-->
                <!--begin::Aside title-->
                <h3 class="font-weight-bolder text-center font-size-h4 font-size-h1-lg">
                   <img src="/admin_main/media/images/umrah.png" style="width: 500px; height:500px; margin-top: 70px;">
                </h3>
                <!--end::Aside title-->
            </div>
            <!--end::Aside Top-->
            <!--begin::Aside Bottom-->
{{--            <div class="aside-img d-flex flex-row-fluid bgi-no-repeat bgi-position-y-bottom bgi-position-x-center" style="background-image: url(/admin_main/media/images/login-icon.png)"></div>--}}
            <!--end::Aside Bottom-->
        </div>
        <!--begin::Aside-->
        <!--begin::Content-->
        <div class="login-content flex-row-fluid d-flex flex-column justify-content-center position-relative overflow-hidden p-7 mx-auto">
            <!--begin::Content body-->
            <div class="d-flex flex-column-fluid flex-center">
                <!--begin::Signin-->
                <div class="login-form login-signin">

                    @if(Session::has('error'))
                            <div class="alert alert-danger" role="alert">
                                {{ Session::get('error') }}
                            </div>
                    @endif
                        <a href="javascript:;" class="text-center" style="
    /* HEIGHT: 100px; */
">
                            <img src="/admin_main/media/images/login-logo.png" alt="" style="
                            padding-right: 50px;
{{--    /* height: 81%; */--}}
{{--    /* height: 122px; */--}}
{{--    width: 100%;--}}
">
                        </a>
                    <!--begin::Form-->
                    <form class="form" id="kt_login_signin_form" action="{{route('admin.login')}}" method="post">
                       @csrf
                        <!--begin::Title-->
                        <!--begin::Title-->
                        <!--begin::Form group-->
                        <div class="form-group">
                            <label class="font-size-h6 font-weight-bolder text-black" style="color: black">{{__('Email')}}</label>
                            <input class="form-control form-control-solid h-auto py-7 px-6 rounded-lg" type="email" name="email" value="{{old('email')}}" required/>
                            @error('email')
                            <div class="fv-plugins-message-container text-danger">{{ $message }}</div>
                            @enderror
                        </div>
                        <!--end::Form group-->
                        <!--begin::Form group-->
                        <div class="form-group">
                            <div class="d-flex justify-content-between mt-n5">
                                <label class="font-size-h6 font-weight-bolder text-black pt-5">{{__('Password')}}</label>
                            </div>
                            <input class="form-control form-control-solid h-auto py-7 px-6 rounded-lg" type="password" name="password" required/>
                            @error('password')
                            <div class="fv-plugins-message-container text-danger">{{ $message }}</div>
                            @enderror
                        </div>
                        <!--end::Form group-->
                        <div class="form-group d-flex flex-wrap justify-content-between align-items-center">
                            <div class="checkbox-inline">
                                <label class="checkbox m-0 text-muted">
                                    <input type="checkbox" name="remember">
                                    <span></span>{{__('Remember me')}}</label>
                            </div>
                        </div>
                        <!--begin::Action-->
                        <div class="pb-lg-0 pb-5">
                            <button type="submit" class="btn btn-block btn-primary font-weight-bolder font-size-h6 px-8 py-4 my-3 mr-3" style="background-color: #000000; border-color: #000000">
                                {{__('Sign In')}}
                            </button>
                        </div>
                        <!--end::Action-->
                       <center class="pt-2">
                           <a href="https://2grand.net/">
                            <img src="admin_main/media/logos/logoGrand.png" width="100">
                           </a>
                       </center>
                    </form>
                    <!--end::Form-->
                </div>
                <!--end::Signin-->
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
