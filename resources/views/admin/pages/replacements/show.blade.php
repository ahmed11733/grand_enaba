@extends('layouts.admin.app')

@section('title', __('Replacements'))

@section('breadcrumb')
    <li class="breadcrumb-item text-muted">
        <a href="javascript:" class="text-muted text-hover-primary">{{ __('Home') }}</a>
    </li>
@endsection

@section('content')

    <div class="d-flex flex-column-fluid">
        <!--begin::Container-->
        <div class="container-fluid">
            <!--begin::Card-->
            <div class="card card-custom gutter-b">
                <div class="card-body">
                    <div class="d-flex">
                        <!--begin: Info-->
                        <div class="flex-grow-1">
                            <!--begin: Title-->
                            <div class="d-flex align-items-center justify-content-between flex-wrap">
                                <div class="mr-3">
                                    <!--begin::Name-->
                                    <a href="#"
                                        class="d-flex align-items-center text-dark text-hover-primary font-size-h5 font-weight-bold mr-3">
                                        {{ $replacement->name }}
                                        <i class="flaticon2-correct text-success icon-md ml-2"></i></a>
                                    <!--end::Name-->
                                    <!--begin::Contacts-->
                                    <div class="d-flex flex-wrap my-2">
                                        <a href="#"
                                            class="text-muted text-hover-primary font-weight-bold mr-lg-8 mr-5 mb-lg-0 mb-2">
                                            <span class="svg-icon svg-icon-md svg-icon-gray-500 mr-1">
                                                <!--begin::Svg Icon | path:assets/media/svg/icons/Communication/Mail-notification.svg-->
                                                <svg xmlns="http://www.w3.org/2000/svg"
                                                    xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px"
                                                    viewBox="0 0 24 24" version="1.1">
                                                    <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                                        <rect x="0" y="0" width="24" height="24" />
                                                        <path
                                                            d="M21,12.0829584 C20.6747915,12.0283988 20.3407122,12 20,12 C16.6862915,12 14,14.6862915 14,18 C14,18.3407122 14.0283988,18.6747915 14.0829584,19 L5,19 C3.8954305,19 3,18.1045695 3,17 L3,8 C3,6.8954305 3.8954305,6 5,6 L19,6 C20.1045695,6 21,6.8954305 21,8 L21,12.0829584 Z M18.1444251,7.83964668 L12,11.1481833 L5.85557487,7.83964668 C5.4908718,7.6432681 5.03602525,7.77972206 4.83964668,8.14442513 C4.6432681,8.5091282 4.77972206,8.96397475 5.14442513,9.16035332 L11.6444251,12.6603533 C11.8664074,12.7798822 12.1335926,12.7798822 12.3555749,12.6603533 L18.8555749,9.16035332 C19.2202779,8.96397475 19.3567319,8.5091282 19.1603533,8.14442513 C18.9639747,7.77972206 18.5091282,7.6432681 18.1444251,7.83964668 Z"
                                                            fill="#000000" />
                                                        <circle fill="#000000" opacity="0.3" cx="19.5" cy="17.5"
                                                            r="2.5" />
                                                    </g>
                                                </svg>
                                                <!--end::Svg Icon-->
                                            </span>{{ __('User') .' : '. $replacement->user->name }}</a>
                                        <a href="#"
                                            class="text-muted text-hover-primary font-weight-bold mr-lg-8 mr-5 mb-lg-0 mb-2">
                                            <span class="svg-icon svg-icon-md svg-icon-gray-500 mr-1">
                                                <!--begin::Svg Icon | path:assets/media/svg/icons/General/Lock.svg-->
                                                <svg xmlns="http://www.w3.org/2000/svg"
                                                    xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px"
                                                    viewBox="0 0 24 24" version="1.1">
                                                    <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                                        <mask fill="white">
                                                            <use xlink:href="#path-1" />
                                                        </mask>
                                                        <g />
                                                        <path
                                                            d="M7,10 L7,8 C7,5.23857625 9.23857625,3 12,3 C14.7614237,3 17,5.23857625 17,8 L17,10 L18,10 C19.1045695,10 20,10.8954305 20,12 L20,18 C20,19.1045695 19.1045695,20 18,20 L6,20 C4.8954305,20 4,19.1045695 4,18 L4,12 C4,10.8954305 4.8954305,10 6,10 L7,10 Z M12,5 C10.3431458,5 9,6.34314575 9,8 L9,10 L15,10 L15,8 C15,6.34314575 13.6568542,5 12,5 Z"
                                                            fill="#000000" />
                                                    </g>
                                                </svg>
                                                <!--end::Svg Icon-->
                                            </span> {{__('Agent') .' : '. $replacement->agent->name }}</a>
                                        <a href="#" class="text-muted text-hover-primary font-weight-bold">
                                            <span class="svg-icon svg-icon-md svg-icon-gray-500 mr-1">
                                                <!--begin::Svg Icon | path:assets/media/svg/icons/Map/Marker2.svg-->
                                                <!--end::Svg Icon-->
{{--                                            </span>{{ $order->user->phone }}</a>--}}
                                    </div>
                                    <!--end::Contacts-->
                                </div>

                            </div>
                            <!--end: Title-->
                            <!--begin: Content-->
{{--                            <div class="d-flex align-items-center flex-wrap justify-content-between">--}}
{{--                                <div class="flex-grow-1 font-weight-bold text-dark-50 py-5 py-lg-2 mr-5">--}}
{{--                                    <div class=" row">--}}
{{--                                        <label--}}
{{--                                            class="col-form-label text-left col-lg-3 col-sm-3">{{ __('Replacement status') }}</label>--}}
{{--                                        <div class="col-lg-6 col-md-6 col-sm-6">--}}
{{--                                            <select class="form-control select2" id="kt_select2_3" name="status"--}}
{{--                                                onchange="this.options[this.selectedIndex].value && (window.location = '{{ route('admin.replacements.changeStatus', $replacement->id) }}'+'?status='+this.options[this.selectedIndex].value);">--}}
{{--                                                <option value="{{\App\Helpers\Constant::REPLACEMENT_STATUS['Pending']}}" @if ($replacement->status()->status == \App\Helpers\Constant::REPLACEMENT_STATUS['Pending']) selected @endif>--}}
{{--                                                    {{ __('Pending') }}</option>--}}
{{--                                                <option value="{{\App\Helpers\Constant::REPLACEMENT_STATUS['Finished']}}" @if ($replacement->status()->status == \App\Helpers\Constant::REPLACEMENT_STATUS['Finished']) selected @endif>--}}
{{--                                                    {{ __('Finished') }}</option>--}}
{{--                                                <option value="{{\App\Helpers\Constant::REPLACEMENT_STATUS['Coming']}}" @if ($replacement->status()->status == \App\Helpers\Constant::REPLACEMENT_STATUS['Coming']) selected @endif>--}}
{{--                                                    {{ __('Coming') }}</option>--}}


{{--                                            </select>--}}
{{--                                        </div>--}}
{{--                                    </div>--}}

{{--                                </div>--}}
{{--                                <div class="d-flex flex-wrap align-items-center py-2">--}}
{{--                                    <div class="d-flex align-items-center mr-10">--}}
{{--                                        <div class="mr-6">--}}
{{--                                            <div class="font-weight-bold mb-2">--}}
{{--                                        <span class="svg-icon svg-icon-md svg-icon-gray-500 mr-1">--}}
{{--                                            <!--begin::Svg Icon | path:C:\wamp64\www\keenthemes\themes\metronic\theme\html\demo1\dist/../src/media/svg/icons\Tools\Hummer.svg--><svg--}}
{{--                                                xmlns="http://www.w3.org/2000/svg"--}}
{{--                                                xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px"--}}
{{--                                                viewBox="0 0 24 24" version="1.1">--}}
{{--    <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">--}}
{{--        <rect x="0" y="0" width="24" height="24"/>--}}
{{--        <path--}}
{{--            d="M18.4246212,12.6464466 L21.2530483,9.81801948 C21.4483105,9.62275734 21.764893,9.62275734 21.9601551,9.81801948 L22.6672619,10.5251263 C22.862524,10.7203884 22.862524,11.0369709 22.6672619,11.232233 L19.8388348,14.0606602 C19.6435726,14.2559223 19.3269901,14.2559223 19.131728,14.0606602 L18.4246212,13.3535534 C18.2293591,13.1582912 18.2293591,12.8417088 18.4246212,12.6464466 Z M3.22182541,17.9497475 L13.1213203,8.05025253 C13.5118446,7.65972824 14.1450096,7.65972824 14.5355339,8.05025253 L15.9497475,9.46446609 C16.3402718,9.85499039 16.3402718,10.4881554 15.9497475,10.8786797 L6.05025253,20.7781746 C5.65972824,21.1686989 5.02656326,21.1686989 4.63603897,20.7781746 L3.22182541,19.363961 C2.83130112,18.9734367 2.83130112,18.3402718 3.22182541,17.9497475 Z"--}}
{{--            fill="#000000" opacity="0.3"/>--}}
{{--        <path--}}
{{--            d="M12.3890873,1.28248558 L12.3890873,1.28248558 C15.150511,1.28248558 17.3890873,3.52106183 17.3890873,6.28248558 L17.3890873,10.7824856 C17.3890873,11.058628 17.1652297,11.2824856 16.8890873,11.2824856 L12.8890873,11.2824856 C12.6129449,11.2824856 12.3890873,11.058628 12.3890873,10.7824856 L12.3890873,1.28248558 Z"--}}
{{--            fill="#000000"--}}
{{--            transform="translate(14.889087, 6.282486) rotate(-45.000000) translate(-14.889087, -6.282486) "/>--}}
{{--    </g>--}}
{{--</svg><!--end::Svg Icon-->--}}
{{--                                        </span>--}}

{{--                                                {{__('Created at')}} :--}}
{{--                                            </div>--}}
{{--                                            <span--}}
{{--                                                class="btn btn-sm btn-text btn-light-primary text-uppercase font-weight-bold">{{\Carbon\Carbon::parse($replacement->created_at)->locale('ar')->translatedFormat('l dS F G:i - Y') }}</span>--}}
{{--                                        </div>--}}
{{--                                        --}}{{--                                    <div class="">--}}
{{--                                        --}}{{--                                        <div class="font-weight-bold mb-2">{{__('admin.time')}}</div>--}}
{{--                                        --}}{{--                                        <span class="btn btn-sm btn-text btn-light-danger text-uppercase font-weight-bold">{{$order->time}}</span>--}}
{{--                                        --}}{{--                                    </div>--}}
{{--                                    </div>--}}
{{--                                    <div class="d-flex align-items-center mr-10">--}}
{{--                                        <div class="mr-6">--}}
{{--                                            <div class="font-weight-bold mb-2">--}}
{{--                                            </div>--}}
{{--                                             </div>--}}
{{--                                        --}}{{--                                    <div class="">--}}
{{--                                        --}}{{--                                        <div class="font-weight-bold mb-2">{{__('admin.time')}}</div>--}}
{{--                                        --}}{{--                                        <span class="btn btn-sm btn-text btn-light-danger text-uppercase font-weight-bold">{{$order->time}}</span>--}}
{{--                                        --}}{{--                                    </div>--}}
{{--                                    </div>--}}
{{--                                </div>--}}
{{--                            </div>--}}
                            <!--end: Content-->
                        </div>
                        <!--end: Info-->
                    </div>
                    <div class="separator separator-solid my-7"></div>
                    <!--begin: Items-->
                    <div class="d-flex align-items-center flex-wrap">
                        <!--begin: Item-->
                        <div class="d-flex align-items-center flex-lg-fill mr-5 my-1">
                            <span class="mr-4">
                                <i class="flaticon-suitcase icon-2x text-muted font-weight-bold"></i>
                            </span>
                            <div class="d-flex flex-column text-dark-75">
                                <span class="font-weight-bolder font-size-sm">{{ __('Price') }}</span>
                                <span class="font-weight-bolder font-size-h5">
                                 {{$replacement->price}}    <span
                                        class="text-dark-50 font-weight-bold">{{ __('Riyal') }}</span></span>
                            </div>
                        </div>
                        <!--end: Item-->
                    </div>
                    <!--begin: Items-->
                </div>
            </div>
            <!--end::Card-->
            <!--begin::Row-->
            <div class="card card-custom gutter-b">
                <div class="card-body">
                    <div class="card card-custom card-stretch gutter-b">

                        <div class="card-header border-0 py-5">
                            <h3 class="card-title align-items-start flex-column">
                                <span
                                    class="card-label font-weight-bolder text-dark">{{ __('User rate') }}</span>
                                <span class="text-muted mt-3 font-weight-bold font-size-sm"></span>
                            </h3>
                        </div>
                    </div>

                    <!--begin::Item-->
                    <!--begin::Body-->
                    @if($rate)

                    <div class="form-group row my-2">
                        <label class="col-4 col-form-label">{{ __('User rate') }}:</label>
                        <div class="col-8">
                            <span class="form-control-plaintext font-weight-bolder">
                                    <span class="fa fa-star checked"></span>
                                @if ($rate->rate < 5)
                                    @for ($i = 0; $i < 5 - $rate->rate; $i++)
                                        <span class="fa fa-star"></span>
                                    @endfor
                                @endif


                            </span>
                        </div>
                    </div>
                @endif



                {{--                    <div class="form-group row my-2">--}}
{{--                        <label class="col-4 col-form-label">{{ __('admin.provider_rate') }}:</label>--}}
{{--                        <div class="col-8">--}}
{{--                            <span class="form-control-plaintext font-weight-bolder">--}}
{{--                                @for ($i = 0; $i < $order->provider->average_rate; $i++)--}}
{{--                                    <span class="fa fa-star checked"></span>--}}
{{--                                @endfor--}}
{{--                                @if ($order->user->average_rate < 5)--}}
{{--                                    @for ($i = 0; $i < 5 - $order->provider->average_rate; $i++)--}}
{{--                                        <span class="fa fa-star"></span>--}}
{{--                                    @endfor--}}
{{--                                @endif--}}
{{--                            </span>--}}
{{--                        </div>--}}
{{--                    </div>--}}
                    <!--end::Body-->
                </div>
            </div>
        </div>
    </div>
@endsection
@section('third_party_scripts')
    <script>
        $('#kt_select2_3').select2({
            placeholder: "{{ __('Status') }}",
        });
    </script>

@endsection
