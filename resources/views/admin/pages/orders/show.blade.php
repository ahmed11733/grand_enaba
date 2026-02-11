@extends('layouts.admin.app')

@section('title', __('admin.home'))

@section('breadcrumb')
    <li class="breadcrumb-item text-muted">
        <a href="javascript:" class="text-muted text-hover-primary">{{__('admin.home')}}</a>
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
                        <!--begin: Pic-->
                        <div class="flex-shrink-0 mr-7 mt-lg-0 mt-3">
                            <div class="symbol symbol-50 symbol-lg-120">
                                <img alt="Pic" src="{{$order->user->image!=null?$order->user->image:'/logo.png'}}"/>
                            </div>
                            <div class="symbol symbol-50 symbol-lg-120 symbol-primary d-none">
                                <span class="font-size-h3 symbol-label font-weight-boldest">JM</span>
                            </div>
                        </div>
                        <!--end: Pic-->
                        <!--begin: Info-->
                        <div class="flex-grow-1">
                            <!--begin: Title-->
                            <div class="d-flex align-items-center justify-content-between flex-wrap">
                                <div class="mr-3">
                                    <!--begin::Name-->
                                    <a href="#"
                                       class="d-flex align-items-center text-dark text-hover-primary font-size-h5 font-weight-bold mr-3">
                                        {{$order->order_number}}
                                        <i class="flaticon2-correct text-success icon-md ml-2"></i></a>
                                    <!--end::Name-->
                                    <!--begin::Contacts-->
                                    <div class="d-flex flex-wrap my-2">
                                        <a href="#"
                                           class="text-muted text-hover-primary font-weight-bold mr-lg-8 mr-5 mb-lg-0 mb-2">
															<span class="svg-icon svg-icon-md svg-icon-gray-500 mr-1">
																<!--begin::Svg Icon | path:assets/media/svg/icons/Communication/Mail-notification.svg-->
																<svg xmlns="http://www.w3.org/2000/svg"
                                                                     xmlns:xlink="http://www.w3.org/1999/xlink"
                                                                     width="24px" height="24px" viewBox="0 0 24 24"
                                                                     version="1.1">
																	<g stroke="none" stroke-width="1" fill="none"
                                                                       fill-rule="evenodd">
																		<rect x="0" y="0" width="24" height="24"/>
																		<path
                                                                            d="M21,12.0829584 C20.6747915,12.0283988 20.3407122,12 20,12 C16.6862915,12 14,14.6862915 14,18 C14,18.3407122 14.0283988,18.6747915 14.0829584,19 L5,19 C3.8954305,19 3,18.1045695 3,17 L3,8 C3,6.8954305 3.8954305,6 5,6 L19,6 C20.1045695,6 21,6.8954305 21,8 L21,12.0829584 Z M18.1444251,7.83964668 L12,11.1481833 L5.85557487,7.83964668 C5.4908718,7.6432681 5.03602525,7.77972206 4.83964668,8.14442513 C4.6432681,8.5091282 4.77972206,8.96397475 5.14442513,9.16035332 L11.6444251,12.6603533 C11.8664074,12.7798822 12.1335926,12.7798822 12.3555749,12.6603533 L18.8555749,9.16035332 C19.2202779,8.96397475 19.3567319,8.5091282 19.1603533,8.14442513 C18.9639747,7.77972206 18.5091282,7.6432681 18.1444251,7.83964668 Z"
                                                                            fill="#000000"/>
																		<circle fill="#000000" opacity="0.3" cx="19.5"
                                                                                cy="17.5" r="2.5"/>
																	</g>
																</svg>
                                                                <!--end::Svg Icon-->
															</span>{{$order->user->name}}</a>
                                        <a href="#"
                                           class="text-muted text-hover-primary font-weight-bold mr-lg-8 mr-5 mb-lg-0 mb-2">
															<span class="svg-icon svg-icon-md svg-icon-gray-500 mr-1">
																<!--begin::Svg Icon | path:assets/media/svg/icons/General/Lock.svg-->
																<svg xmlns="http://www.w3.org/2000/svg"
                                                                     xmlns:xlink="http://www.w3.org/1999/xlink"
                                                                     width="24px" height="24px" viewBox="0 0 24 24"
                                                                     version="1.1">
																	<g stroke="none" stroke-width="1" fill="none"
                                                                       fill-rule="evenodd">
																		<mask fill="white">
																			<use xlink:href="#path-1"/>
																		</mask>
																		<g/>
																		<path
                                                                            d="M7,10 L7,8 C7,5.23857625 9.23857625,3 12,3 C14.7614237,3 17,5.23857625 17,8 L17,10 L18,10 C19.1045695,10 20,10.8954305 20,12 L20,18 C20,19.1045695 19.1045695,20 18,20 L6,20 C4.8954305,20 4,19.1045695 4,18 L4,12 C4,10.8954305 4.8954305,10 6,10 L7,10 Z M12,5 C10.3431458,5 9,6.34314575 9,8 L9,10 L15,10 L15,8 C15,6.34314575 13.6568542,5 12,5 Z"
                                                                            fill="#000000"/>
																	</g>
																</svg>
                                                                <!--end::Svg Icon-->
															</span>{{$order->user->email}}</a>
                                        <a href="#" class="text-muted text-hover-primary font-weight-bold">
															<span class="svg-icon svg-icon-md svg-icon-gray-500 mr-1">
																<!--begin::Svg Icon | path:assets/media/svg/icons/Map/Marker2.svg-->
																<svg xmlns="http://www.w3.org/2000/svg"
                                                                     xmlns:xlink="http://www.w3.org/1999/xlink"
                                                                     width="24px" height="24px" viewBox="0 0 24 24"
                                                                     version="1.1">
																	<g stroke="none" stroke-width="1" fill="none"
                                                                       fill-rule="evenodd">
																		<rect x="0" y="0" width="24" height="24"/>
																		<path
                                                                            d="M9.82829464,16.6565893 C7.02541569,15.7427556 5,13.1079084 5,10 C5,6.13400675 8.13400675,3 12,3 C15.8659932,3 19,6.13400675 19,10 C19,13.1079084 16.9745843,15.7427556 14.1717054,16.6565893 L12,21 L9.82829464,16.6565893 Z M12,12 C13.1045695,12 14,11.1045695 14,10 C14,8.8954305 13.1045695,8 12,8 C10.8954305,8 10,8.8954305 10,10 C10,11.1045695 10.8954305,12 12,12 Z"
                                                                            fill="#000000"/>
																	</g>
																</svg>
                                                                <!--end::Svg Icon-->
															</span>{{$order->user->phone}}</a>
                                    </div>
                                    <div class="d-flex flex-wrap my-2">
                                        <a href="#"
                                           class="text-muted text-hover-primary font-weight-bold mr-lg-8 mr-5 mb-lg-0 mb-2">
                                            <span class="svg-icon svg-icon-md svg-icon-gray-500 mr-1">
<!--begin::Svg Icon | path:C:\wamp64\www\keenthemes\themes\metronic\theme\html\demo1\dist/../src/media/svg/icons\Communication\Archive.svg--><svg
                                                    xmlns="http://www.w3.org/2000/svg"
                                                    xmlns:xlink="http://www.w3.org/1999/xlink" width="24px"
                                                    height="24px" viewBox="0 0 24 24" version="1.1">
    <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
        <rect x="0" y="0" width="24" height="24"/>
        <path
            d="M4.5,3 L19.5,3 C20.3284271,3 21,3.67157288 21,4.5 L21,19.5 C21,20.3284271 20.3284271,21 19.5,21 L4.5,21 C3.67157288,21 3,20.3284271 3,19.5 L3,4.5 C3,3.67157288 3.67157288,3 4.5,3 Z M8,5 C7.44771525,5 7,5.44771525 7,6 C7,6.55228475 7.44771525,7 8,7 L16,7 C16.5522847,7 17,6.55228475 17,6 C17,5.44771525 16.5522847,5 16,5 L8,5 Z"
            fill="#000000"/>
    </g>
</svg>															</span>
                                            <label>{{__('admin.description')}}:</label>
                                            {{$order->extra_notes}}</a>
                                    </div>
                                    <!--end::Contacts-->
                                </div>
                                <div class="my-lg-0 my-1">
                                    @if($order->order_type=='urgent')
                                        <a href="#"
                                           class="btn btn-sm btn-danger font-weight-bolder text-uppercase mr-3">{{__('admin.'.$order->order_type)}}</a>
                                    @else
                                        <a href="#"
                                           class="btn btn-sm btn-info font-weight-bolder text-uppercase">{{__('admin.'.$order->order_type)}}</a>
                                    @endif
                                        <a href="{{route('all-orders.invoice',$order->id)}}"
                                           class="btn btn-sm btn-bg-primary font-weight-bolder text-uppercase">{{__('admin.order-invoice')}}</a>

                                </div>
                            </div>
                            <!--end: Title-->
                            <!--begin: Content-->
                            <div class="d-flex align-items-center flex-wrap justify-content-between">
                                <div class="flex-grow-1 font-weight-bold text-dark-50 py-5 py-lg-2 mr-5">
                                    <div class=" row">
                                        <label class="col-form-label text-left col-lg-3 col-sm-3">{{__('admin.order_status')}}</label>
                                        <div class="col-lg-6 col-md-6 col-sm-6">
                                            <select class="form-control select2" id="kt_select2_3"
                                                    name="status"  onchange="this.options[this.selectedIndex].value && (window.location = '{{route('all-orders.change.status',$order->id)}}'+'?status='+this.options[this.selectedIndex].value);">
                                                    <option value="pending" @if($order->status->status=='pending') selected @endif>{{__('admin.pending')}}</option>
                                                    <option value="on-the-way" @if($order->status->status=='on-the-way') selected @endif>{{__('admin.on-the-way')}}</option>
                                                    <option value="work-started" @if($order->status->status=='work-started') selected @endif>{{__('admin.work-started')}}</option>
                                                    <option value="finished" @if($order->status->status=='finished') selected @endif>{{__('admin.finished')}}</option>


                                            </select>
                                        </div>
                                    </div>

                                </div>
                                <div class="d-flex flex-wrap align-items-center py-2">
                                    <div class="d-flex align-items-center mr-10">
                                        <div class="mr-6">
                                            <div class="font-weight-bold mb-2">
                                        <span class="svg-icon svg-icon-md svg-icon-gray-500 mr-1">
                                            <!--begin::Svg Icon | path:C:\wamp64\www\keenthemes\themes\metronic\theme\html\demo1\dist/../src/media/svg/icons\Tools\Hummer.svg--><svg
                                                xmlns="http://www.w3.org/2000/svg"
                                                xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px"
                                                viewBox="0 0 24 24" version="1.1">
    <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
        <rect x="0" y="0" width="24" height="24"/>
        <path
            d="M18.4246212,12.6464466 L21.2530483,9.81801948 C21.4483105,9.62275734 21.764893,9.62275734 21.9601551,9.81801948 L22.6672619,10.5251263 C22.862524,10.7203884 22.862524,11.0369709 22.6672619,11.232233 L19.8388348,14.0606602 C19.6435726,14.2559223 19.3269901,14.2559223 19.131728,14.0606602 L18.4246212,13.3535534 C18.2293591,13.1582912 18.2293591,12.8417088 18.4246212,12.6464466 Z M3.22182541,17.9497475 L13.1213203,8.05025253 C13.5118446,7.65972824 14.1450096,7.65972824 14.5355339,8.05025253 L15.9497475,9.46446609 C16.3402718,9.85499039 16.3402718,10.4881554 15.9497475,10.8786797 L6.05025253,20.7781746 C5.65972824,21.1686989 5.02656326,21.1686989 4.63603897,20.7781746 L3.22182541,19.363961 C2.83130112,18.9734367 2.83130112,18.3402718 3.22182541,17.9497475 Z"
            fill="#000000" opacity="0.3"/>
        <path
            d="M12.3890873,1.28248558 L12.3890873,1.28248558 C15.150511,1.28248558 17.3890873,3.52106183 17.3890873,6.28248558 L17.3890873,10.7824856 C17.3890873,11.058628 17.1652297,11.2824856 16.8890873,11.2824856 L12.8890873,11.2824856 C12.6129449,11.2824856 12.3890873,11.058628 12.3890873,10.7824856 L12.3890873,1.28248558 Z"
            fill="#000000"
            transform="translate(14.889087, 6.282486) rotate(-45.000000) translate(-14.889087, -6.282486) "/>
    </g>
</svg><!--end::Svg Icon-->
                                        </span>

                                                {{__('admin.ordered_at')}} :
                                            </div>
                                            <span
                                                class="btn btn-sm btn-text btn-light-primary text-uppercase font-weight-bold">{{\Carbon\Carbon::parse($order->ordered_at)->locale('ar')->translatedFormat('l dS F G:i - Y') }}</span>
                                        </div>
                                        {{--                                    <div class="">--}}
                                        {{--                                        <div class="font-weight-bold mb-2">{{__('admin.time')}}</div>--}}
                                        {{--                                        <span class="btn btn-sm btn-text btn-light-danger text-uppercase font-weight-bold">{{$order->time}}</span>--}}
                                        {{--                                    </div>--}}
                                    </div>
                                    <div class="flex-grow-1 flex-shrink-0 w-150px w-xl-300px mt-4 mt-sm-0">
                                        <span class="font-weight-bold"><strong>{{__('admin.status')}} : </strong> {{__('admin.'.$order->status->status)}}</span>
                                        @if($order->status->status=='pending')
                                            <div class="progress progress-xs mt-2 mb-2">
                                                <div class="progress-bar bg-success" role="progressbar"
                                                     style="width:0;" aria-valuenow="50" aria-valuemin="0"
                                                     aria-valuemax="100"></div>
                                            </div>
                                            <span class="font-weight-bolder text-dark">0%</span>

                                        @elseif($order->status->status=='accepted')
                                            <div class="progress progress-xs mt-2 mb-2">
                                                <div class="progress-bar bg-success" role="progressbar"
                                                     style="width: 25%;" aria-valuenow="50" aria-valuemin="0"
                                                     aria-valuemax="100"></div>
                                            </div>
                                            <span class="font-weight-bolder text-dark">25%</span>
                                        @elseif($order->status->status=='on-the-way')
                                            <div class="progress progress-xs mt-2 mb-2">
                                                <div class="progress-bar bg-success" role="progressbar"
                                                     style="width: 50%;" aria-valuenow="50" aria-valuemin="0"
                                                     aria-valuemax="100"></div>
                                            </div>
                                            <span class="font-weight-bolder text-dark">50%</span>
                                        @elseif($order->status->status=='work-started')
                                            <div class="progress progress-xs mt-2 mb-2">
                                                <div class="progress-bar bg-success" role="progressbar"
                                                     style="width: 75%;" aria-valuenow="50" aria-valuemin="0"
                                                     aria-valuemax="100"></div>
                                            </div>
                                            <span class="font-weight-bolder text-dark">75%</span>
                                        @else
                                            <div class="progress progress-xs mt-2 mb-2">
                                                <div class="progress-bar bg-success" role="progressbar"
                                                     style="width: 100%;" aria-valuenow="50" aria-valuemin="0"
                                                     aria-valuemax="100"></div>
                                            </div>
                                            <span class="font-weight-bolder text-dark">100%</span>

                                        @endif
                                    </div>
                                </div>
                            </div>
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
                                <span class="font-weight-bolder font-size-sm">{{__('admin.total')}}</span>
                                <span class="font-weight-bolder font-size-h5">
							 {{$order->total}} <span class="text-dark-50 font-weight-bold">{{__('admin.riyal')}}</span></span>
                            </div>
                        </div>
                        <!--end: Item-->
                        <!--begin: Item-->
                        <div class="d-flex align-items-center flex-lg-fill mr-5 my-1">
												<span class="mr-4">
													<i class="flaticon-suitcase icon-2x text-muted font-weight-bold"></i>
												</span>
                            <div class="d-flex flex-column text-dark-75">
                                <span class="font-weight-bolder font-size-sm">{{__('admin.provider_total')}}</span>
                                <span class="font-weight-bolder font-size-h5">
							{{$order->provider_total}} <span
                                        class="text-dark-50 font-weight-bold">{{__('admin.riyal')}}</span></span>
                            </div>
                        </div>
                        <!--end: Item-->
                        <!--begin: Item-->
                        <div class="d-flex align-items-center flex-lg-fill mr-5 my-1">
												<span class="mr-4">
													<i class="flaticon-suitcase icon-2x text-muted font-weight-bold"></i>
												</span>
                            <div class="d-flex flex-column text-dark-75">
                                <span class="font-weight-bolder font-size-sm">{{__('admin.app_total')}}</span>
                                <span class="font-weight-bolder font-size-h5">
							{{$order->app_total}} <span
                                        class="text-dark-50 font-weight-bold">{{__('admin.riyal')}}</span></span>
                            </div>
                        </div>
                        <div class="d-flex align-items-center flex-lg-fill mr-5 my-1">
												<span class="mr-4">
													<i class="flaticon-suitcase icon-2x text-muted font-weight-bold"></i>
												</span>
                            <div class="d-flex flex-column text-dark-75">
                                <span class="font-weight-bolder font-size-sm">{{__('admin.delivery_cost')}}</span>
                                <span class="font-weight-bolder font-size-h5">
							 {{$order->delivery_cost}} <span
                                        class="text-dark-50 font-weight-bold">{{__('admin.riyal')}}</span></span>
                            </div>
                        </div>
                        <div class="d-flex align-items-center flex-lg-fill mr-5 my-1">
												<span class="mr-4">
													<i class="flaticon-suitcase icon-2x text-muted font-weight-bold"></i>
												</span>
                            <div class="d-flex flex-column text-dark-75">
                                <span
                                    class="font-weight-bolder font-size-sm">{{__('admin.user_collected_money')}}</span>
                                <span class="font-weight-bolder font-size-h5">
							 {{$order->user_collected_money}} <span
                                        class="text-dark-50 font-weight-bold">{{__('admin.riyal')}}</span></span>
                            </div>
                        </div>
                        <!--end: Item-->
                    </div>
                    <!--begin: Items-->
                </div>
            </div>
            <!--end::Card-->
            <!--begin::Row-->
            <div class="row">
                <div class="col-lg-12">
                    <!--begin::Advance Table Widget 3-->
                    <div class="card card-custom card-stretch gutter-b">
                        <!--begin::Header-->
                        <div class="card-header border-0 py-5">
                            <h3 class="card-title align-items-start flex-column">
                                <span class="card-label font-weight-bolder text-dark">{{__('admin.services')}}</span>
                                <span class="text-muted mt-3 font-weight-bold font-size-sm">{{__('admin.services-count')}}  ({{count($order->services)}})</span>
                            </h3>
                        </div>
                        <!--end::Header-->
                        <!--begin::Body-->
                        <div class="card-body pt-0 pb-3">
                            <!--begin::Table-->
                            <div class="table-responsive">
                                <table
                                    class="table table-head-custom table-head-bg table-borderless table-vertical-center">
                                    <thead>
                                    <tr class="text-uppercase">
                                        <th style="width: 35%; text-align: right;" class="pl-7">
                                            <span class="text-dark-75">{{__('admin.service-name')}}</span>
                                        </th>
                                        <th style="width: 35%; text-align: right;">{{__('admin.service-price')}}</th>
                                        <th style="width: 30%; text-align: right;">{{__('admin.service-count')}}</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    @foreach($order->services as $service)

                                        <tr>
                                            <td class="pl-0 py-8">
                                                <div class="d-flex align-items-center">
                                                    <div class="symbol symbol-50 flex-shrink-0 mr-4">
                                                        <i class="flaticon-clock-2 text-dark icon-lg"></i>
                                                    </div>
                                                    <div>
                                                        <a href="#"
                                                           class="text-dark-75 font-weight-bolder text-hover-primary mb-1 font-size-lg">{{$service->name}}</a>
                                                    </div>
                                                </div>
                                            </td>
                                            <td class="pl-0 py-8">
                                                <div class="d-flex align-items-center">
                                                    <div class="symbol symbol-50 flex-shrink-0 mr-4">
                                                        <i class="flaticon-suitcase text-dark icon-lg"></i>
                                                    </div>
                                                    <div>
                                                        <a href="#"
                                                           class="text-dark-75 font-weight-bolder text-hover-primary mb-1 font-size-lg">{{$service->price}}  {{__('admin.riyal')}}</a>
                                                    </div>
                                                </div>
                                            </td>
                                            <td class="pl-0 py-8">
                                                <div class="d-flex align-items-center">
                                                    <div class="symbol symbol-50 flex-shrink-0 mr-4">
                                                        <i class="flaticon-suitcase text-dark icon-lg"></i>
                                                    </div>
                                                    <div>
                                                        <a href="#"
                                                           class="text-dark-75 font-weight-bolder text-hover-primary mb-1 font-size-lg">{{$service->pivot->count}}  {{__('admin.service')}}</a>
                                                    </div>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                    </tbody>
                                </table>
                            </div>
                            <!--end::Table-->
                        </div>
                        <!--end::Body-->
                    </div>
                    <!--end::Advance Table Widget 3-->
                </div>
            </div>
            @if(count($order->additionalServices)>0)
                <div class="row">
                    <div class="col-lg-12">
                        <!--begin::Advance Table Widget 3-->
                        <div class="card card-custom card-stretch gutter-b">
                            <!--begin::Header-->
                            <div class="card-header border-0 py-5">
                                <h3 class="card-title align-items-start flex-column">
                                    <span
                                        class="card-label font-weight-bolder text-dark">{{__('admin.additional_services')}}</span>
                                    <span class="text-muted mt-3 font-weight-bold font-size-sm">{{__('admin.services-count')}}  ({{count($order->services)}})</span>
                                </h3>
                            </div>
                            <!--end::Header-->
                            <!--begin::Body-->
                            <div class="card-body pt-0 pb-3">
                                <!--begin::Table-->
                                <div class="table-responsive">
                                    <table
                                        class="table table-head-custom table-head-bg table-borderless table-vertical-center">
                                        <thead>
                                        <tr class="text-uppercase">
                                            <th style="width: 35%; text-align: right;" class="pl-7">
                                                <span class="text-dark-75">{{__('admin.service-name')}}</span>
                                            </th>
                                            <th style="width: 35%; text-align: right;">{{__('admin.service-price')}}</th>
                                            <th style="width: 30%; text-align: right;">{{__('admin.service-count')}}</th>
                                        </tr>
                                        </thead>
                                        <tbody>
                                        @foreach($order->additionalServices as $service)

                                            <tr>
                                                <td class="pl-0 py-8">
                                                    <div class="d-flex align-items-center">
                                                        <div class="symbol symbol-50 flex-shrink-0 mr-4">
                                                            <i class="flaticon-clock-2 text-dark icon-lg"></i>
                                                        </div>
                                                        <div>
                                                            <a href="#"
                                                               class="text-dark-75 font-weight-bolder text-hover-primary mb-1 font-size-lg">{{$service->name}}</a>
                                                        </div>
                                                    </div>
                                                </td>
                                                <td class="pl-0 py-8">
                                                    <div class="d-flex align-items-center">
                                                        <div class="symbol symbol-50 flex-shrink-0 mr-4">
                                                            <i class="flaticon-suitcase text-dark icon-lg"></i>
                                                        </div>
                                                        <div>
                                                            <a href="#"
                                                               class="text-dark-75 font-weight-bolder text-hover-primary mb-1 font-size-lg">{{$service->price}}  {{__('admin.riyal')}}</a>
                                                        </div>
                                                    </div>
                                                </td>
                                                <td class="pl-0 py-8">
                                                    <div class="d-flex align-items-center">
                                                        <div class="symbol symbol-50 flex-shrink-0 mr-4">
                                                            <i class="flaticon-suitcase text-dark icon-lg"></i>
                                                        </div>
                                                        <div>
                                                            <a href="#"
                                                               class="text-dark-75 font-weight-bolder text-hover-primary mb-1 font-size-lg">{{$service->pivot?->count}}  {{__('admin.service')}}</a>
                                                        </div>
                                                    </div>
                                                </td>
                                            </tr>
                                        @endforeach
                                        </tbody>
                                    </table>
                                </div>
                                <!--end::Table-->
                            </div>
                            <!--end::Body-->
                        </div>
                        <!--end::Advance Table Widget 3-->
                    </div>
                </div>
            @endif
            @if(count($order->images))
                <div class="card card-custom gutter-b">
                    <div class="card-body">
                        <div class="card card-custom card-stretch gutter-b">

                        <div class="card-header border-0 py-5">
                            <h3 class="card-title align-items-start flex-column">
                                    <span
                                        class="card-label font-weight-bolder text-dark">{{__('admin.order_images')}}</span>
                                <span class="text-muted mt-3 font-weight-bold font-size-sm">({{count($order->images)}}) {{__('admin.image')}}</span>
                            </h3>
                        </div>
                        </div>

                        <!--begin::Item-->
                        <div class="d-flex flex-wrap align-items-center mb-10">
                            <!--begin::Symbol-->
                            @foreach($order->images as $image )
                            <a href="{{$image->file}}" target="_blank">
                                <div class="symbol symbol-100 symbol-2by3 flex-shrink-0" style="margin-right: 1rem;">
                                    <div class="symbol-label"
                                         style="background-image: url('{{$image->file}}')"></div>
                                </div>
                            </a>
                          @endforeach
                        </div>
                    </div>
                </div>
                      @endif
                <div class="card card-custom gutter-b">
                    <div class="card-body">
                        <div class="card card-custom card-stretch gutter-b">

                        <div class="card-header border-0 py-5">
                            <h3 class="card-title align-items-start flex-column">
                                    <span
                                        class="card-label font-weight-bolder text-dark">{{__('admin.order_reviews')}}</span>
                                <span class="text-muted mt-3 font-weight-bold font-size-sm"></span>
                            </h3>
                        </div>
                        </div>

                        <!--begin::Item-->
                        <div class="card card-custom card-stretch gutter-b">
                            <!--begin::Header-->
                            <!--end::Header-->
                            <!--begin::Body-->
                            <div class="card-body pt-2">
                                <!--begin::Item-->
                                @if($order->user->review)
                                <div class="d-flex flex-wrap align-items-center mb-10">
                                    <!--begin::Symbol-->
                                    <div class="symbol symbol-60 symbol-2by3 flex-shrink-0 mr-4">
                                        <div class="symbol-label" style="background-image: url('{{$order->user->image}}')"></div>
                                    </div>
                                    <!--end::Symbol-->
                                    <!--begin::Title-->
                                    <div class="d-flex flex-column flex-grow-1 my-lg-0 my-2 mr-2">
                                        <a href="#" class="text-dark-75 font-weight-bold text-hover-primary font-size-lg mb-1">{{$order->user->name}} ({{__('admin.user')}})</a>
                                        <span class="text-muted font-weight-bold">{{$order->user->review->review}}</span>
                                    </div>
                                    <!--end::Title-->
                                    <!--begin::Section-->
                                    <div class="d-flex align-items-center mt-lg-0 mt-3">
                                        <!--begin::Label-->
                                        <div class="mr-6">
                                            <i class="fa fa-star-half-alt mr-1 text-warning font-size-lg"></i>
                                            <span class="text-dark-75 font-weight-bolder">{{$order->user->review->rate}}</span>
                                        </div>
                                        <!--end::Label-->
                                    </div>
                                    <!--end::Section-->
                                </div>
                                @endif
                                <!--end::Item-->
                                @if($order->provider && $order->provider->review)
                                    <div class="d-flex flex-wrap align-items-center mb-10">
                                        <!--begin::Symbol-->
                                        <div class="symbol symbol-60 symbol-2by3 flex-shrink-0 mr-4">
                                            <div class="symbol-label" style="background-image: url('{{$order->provider->image}}')"></div>
                                        </div>
                                        <!--end::Symbol-->
                                        <!--begin::Title-->
                                        <div class="d-flex flex-column flex-grow-1 my-lg-0 my-2 mr-2">
                                            <a href="#" class="text-dark-75 font-weight-bold text-hover-primary font-size-lg mb-1">{{$order->provider->name}} ({{__('admin.provider')}})</a>
                                            <span class="text-muted font-weight-bold">{{$order->provider->review->review}}</span>
                                        </div>
                                        <!--end::Title-->
                                        <!--begin::Section-->
                                        <div class="d-flex align-items-center mt-lg-0 mt-3">
                                            <!--begin::Label-->
                                            <div class="mr-6">
                                                <i class="fa fa-star-half-alt mr-1 text-warning font-size-lg"></i>
                                                <span class="text-dark-75 font-weight-bolder">{{$order->provider->review->rate}}</span>
                                            </div>
                                            <!--end::Label-->
                                        </div>
                                        <!--end::Section-->
                                    </div>
                            @endif
                            </div>
                            <!--end::Body-->
                        </div>
                    </div>
                </div>
        </div>
    </div>
@endsection
@section('third_party_scripts')
    <script>
        $('#kt_select2_3').select2({
            placeholder: "{{__('admin.order_status')}}",
        });

    </script>

@endsection
