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
        <div class="container">
            <!--begin::Card-->
            <div class="card card-custom gutter-b">
                <div class="card-body">
                    <div class="d-flex">
                        <!--begin::Pic-->
                        <div class="flex-shrink-0 mr-7">
                            <div class="symbol symbol-50 symbol-lg-120">
                                <img alt="Pic" src="{{$provider->image}}"/>
                            </div>
                        </div>
                        <!--end::Pic-->
                        <!--begin: Info-->
                        <div class="flex-grow-1">
                            <!--begin::Title-->
                            <div class="d-flex align-items-center justify-content-between flex-wrap">
                                <!--begin::User-->
                                <div class="mr-3">
                                    <div class="d-flex align-items-center mr-3">
                                        <!--begin::Name-->
                                        <a href="#"
                                           class="d-flex align-items-center text-dark text-hover-primary font-size-h5 font-weight-bold mr-3">
                                            {{$provider->name}}
                                        </a>
                                        <!--end::Name-->
                                        <span
                                            class="label label-success label-inline font-weight-bolder mr-1">@if($provider->orders_flag==1){{__('admin.online')}} @else {{__('admin.offline')}} @endif</span>
                                    </div>
                                    <!--begin::Contacts-->
                                    <div class="d-flex flex-wrap my-2">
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
															</span>{{$provider->phone}}</a>
                                    </div>
                                    <div class="d-flex flex-wrap my-2">
                                        <a href="#"
                                           class="text-muted text-hover-primary font-weight-bold mr-lg-8 mr-5 mb-lg-0 mb-2">
															<span class="svg-icon svg-icon-md svg-icon-gray-500 mr-1">
																<!--begin::Svg Icon | path:assets/media/svg/icons/General/Lock.svg-->
                                                                <!--begin::Svg Icon | path:C:\wamp64\www\keenthemes\themes\metronic\theme\html\demo1\dist/../src/media/svg/icons\Map\Direction1.svg-->
                                                                <svg xmlns="http://www.w3.org/2000/svg"
                                                                     xmlns:xlink="http://www.w3.org/1999/xlink"
                                                                     width="24px" height="24px" viewBox="0 0 24 24"
                                                                     version="1.1">
                                                                    <g stroke="none" stroke-width="1" fill="none"
                                                                       fill-rule="evenodd">
                                                                        <rect x="0" y="0" width="24" height="24"/>
                                                                        <path
                                                                            d="M12,16.381038 L12,6.47213595 L5.99460483,18.4829263 L12,16.381038 Z M2.88230018,20.2353996 L11.2844582,3.43108351 C11.4820496,3.03590071 11.9625881,2.87572123 12.3577709,3.07331263 C12.5125928,3.15072359 12.6381308,3.27626158 12.7155418,3.43108351 L21.1176998,20.2353996 C21.3152912,20.6305824 21.1551117,21.1111209 20.7599289,21.3087123 C20.5664522,21.4054506 20.3420471,21.4197165 20.1378777,21.3482572 L12,18.5 L3.86212227,21.3482572 C3.44509941,21.4942152 2.98871325,21.2744737 2.84275525,20.8574509 C2.77129597,20.6532815 2.78556182,20.4288764 2.88230018,20.2353996 Z"
                                                                            fill="#000000" fill-rule="nonzero"/>
                                                                    </g>
                                                                </svg>
                                                                <!--end::Svg Icon-->
															</span>{{$provider->birth_date}}</a>
                                    </div>
                                    <!--end::Contacts-->
                                </div>
                                <!--begin::User-->
                                <!--begin::Actions-->
                                <!--end::Actions-->
                            </div>
                            <!--end::Title-->
                            <!--begin::Content-->
                            <div class="d-flex align-items-center flex-wrap justify-content-between">
                                <!--begin::Description-->
                                <div class="flex-grow-1 font-weight-bold text-dark-50 py-2 py-lg-2 mr-5">
                                    {{$provider->category->name}} <br>
                                    @foreach($provider->services as $key=> $service){{$service->name}}@if($key!=count($provider->services)-1)
                                        - @endif @endforeach                                </div>
                                <!--end::Description-->
                                <!--begin::Progress-->
                                <!--end::Progress-->
                            </div>
                            <!--end::Content-->
                        </div>
                        <!--end::Info-->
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
							 {{$provider['total']}} <span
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
                                <span class="font-weight-bolder font-size-sm">{{__('admin.sub-total')}}</span>
                                <span class="font-weight-bolder font-size-h5">
							{{$provider['sub_total']}} <span
                                        class="text-dark-50 font-weight-bold">{{__('admin.riyal')}}</span></span>
                            </div>
                        </div>
                        <div class="d-flex align-items-center flex-lg-fill mr-5 my-1">
												<span class="mr-4">
													<i class="flaticon-suitcase icon-2x text-muted font-weight-bold"></i>
												</span>
                            <div class="d-flex flex-column text-dark-75">
                                <span class="font-weight-bolder font-size-sm">{{__('admin.provider_total')}}</span>
                                <span class="font-weight-bolder font-size-h5">
							{{$provider['provider_total']}} <span
                                        class="text-dark-50 font-weight-bold">{{__('admin.riyal')}}</span></span>
                            </div>
                        </div>
                        <!--end: Item-->
                    </div>

                </div>
            </div>
            <!--end::Card-->
            <!--begin::Row-->
            <div class="row">
                <div class="col-xl-4">
                    <!--begin::Card-->
                    <div class="card card-custom">
                        <!--begin::Header-->
                        <div class="card-header h-auto py-4">
                            <div class="card-title">
                                <h3 class="card-label">{{$provider->name}}
                                    <span
                                        class="d-block text-muted pt-2 font-size-sm">{{__('admin.contact-info')}}</span>
                                </h3>
                            </div>
                        </div>
                        <!--end::Header-->
                        <!--begin::Body-->
                        <div class="card-body py-4">
                            <div class="form-group row my-2">
                                <label class="col-4 col-form-label">{{__('admin.phone')}}:</label>
                                <div class="col-8">
                                    <span class="form-control-plaintext font-weight-bolder">{{$provider->phone}}</span>
                                </div>
                            </div>
                            <div class="form-group row my-2">
                                <label class="col-4 col-form-label">{{__('admin.birth_date')}}:</label>
                                <div class="col-8">
                                    <span
                                        class="form-control-plaintext font-weight-bolder">{{$provider->birth_date}}</span>
                                </div>
                            </div>
                            <div class="form-group row my-2">
                                <label class="col-4 col-form-label">{{__('admin.wallet')}}:</label>
                                <div class="col-8">
														<span class="form-control-plaintext">
														<span class="font-weight-bolder">{{$provider->wallet}}</span>
                                                        </span>
                                </div>
                            </div>
                            <div class="form-group row my-2">
                                <label class="col-4 col-form-label">{{__('admin.rate')}}:</label>
                                <div class="col-8">
                                    <span class="form-control-plaintext font-weight-bolder">
                            @for($i=0; $i<$provider->average_rate; $i++)
                                            <span class="fa fa-star checked" style="color:#d5d02d; "></span>
                                        @endfor
                                        @if($provider->rate_count<5)
                                            @for($i=1; $i<(5-$provider->average_rate); $i++)
                                                <span class="fa fa-star"></span>

                                            @endfor
                                        @endif

                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!--end::Card-->
                </div>
                <div class="col-xl-8">
                    <!--begin::Card-->
                    <div class="card card-custom gutter-b">
                        <!--begin::Header-->
                        <div class="card-header card-header-tabs-line">
                            <div class="card-toolbar">
                                <ul class="nav nav-tabs nav-tabs-space-lg nav-tabs-line nav-bold nav-tabs-line-3x"
                                    role="tablist">
                                    <li class="nav-item">
                                        <a class="nav-link active" data-toggle="tab" href="#orders">
																<span class="nav-icon mr-2">
																	<span class="svg-icon mr-3">
																		<!--begin::Svg Icon | path:assets/media/svg/icons/Communication/Chat-check.svg-->
																		<svg xmlns="http://www.w3.org/2000/svg"
                                                                             xmlns:xlink="http://www.w3.org/1999/xlink"
                                                                             width="24px" height="24px"
                                                                             viewBox="0 0 24 24" version="1.1">
																			<g stroke="none" stroke-width="1"
                                                                               fill="none" fill-rule="evenodd">
																				<rect x="0" y="0" width="24"
                                                                                      height="24"/>
																				<path
                                                                                    d="M4.875,20.75 C4.63541667,20.75 4.39583333,20.6541667 4.20416667,20.4625 L2.2875,18.5458333 C1.90416667,18.1625 1.90416667,17.5875 2.2875,17.2041667 C2.67083333,16.8208333 3.29375,16.8208333 3.62916667,17.2041667 L4.875,18.45 L8.0375,15.2875 C8.42083333,14.9041667 8.99583333,14.9041667 9.37916667,15.2875 C9.7625,15.6708333 9.7625,16.2458333 9.37916667,16.6291667 L5.54583333,20.4625 C5.35416667,20.6541667 5.11458333,20.75 4.875,20.75 Z"
                                                                                    fill="#000000" fill-rule="nonzero"
                                                                                    opacity="0.3"/>
																				<path
                                                                                    d="M2,11.8650466 L2,6 C2,4.34314575 3.34314575,3 5,3 L19,3 C20.6568542,3 22,4.34314575 22,6 L22,15 C22,15.0032706 21.9999948,15.0065399 21.9999843,15.009808 L22.0249378,15 L22.0249378,19.5857864 C22.0249378,20.1380712 21.5772226,20.5857864 21.0249378,20.5857864 C20.7597213,20.5857864 20.5053674,20.4804296 20.317831,20.2928932 L18.0249378,18 L12.9835977,18 C12.7263047,14.0909841 9.47412135,11 5.5,11 C4.23590829,11 3.04485894,11.3127315 2,11.8650466 Z M6,7 C5.44771525,7 5,7.44771525 5,8 C5,8.55228475 5.44771525,9 6,9 L15,9 C15.5522847,9 16,8.55228475 16,8 C16,7.44771525 15.5522847,7 15,7 L6,7 Z"
                                                                                    fill="#000000"/>
																			</g>
																		</svg>
                                                                        <!--end::Svg Icon-->
																	</span>
																</span>
                                            <span class="nav-text">{{__('admin.orders')}}</span>
                                        </a>
                                    </li>
                                    <li class="nav-item mr-3">
                                        <a class="nav-link" data-toggle="tab" href="#previous_works">
																<span class="nav-icon mr-2">
																	<span class="svg-icon mr-3">
																		<!--begin::Svg Icon | path:assets/media/svg/icons/Home/Globe.svg-->
																		<svg xmlns="http://www.w3.org/2000/svg"
                                                                             xmlns:xlink="http://www.w3.org/1999/xlink"
                                                                             width="24px" height="24px"
                                                                             viewBox="0 0 24 24" version="1.1">
																			<g stroke="none" stroke-width="1"
                                                                               fill="none" fill-rule="evenodd">
																				<rect x="0" y="0" width="24"
                                                                                      height="24"/>
																				<path
                                                                                    d="M13,18.9450712 L13,20 L14,20 C15.1045695,20 16,20.8954305 16,22 L8,22 C8,20.8954305 8.8954305,20 10,20 L11,20 L11,18.9448245 C9.02872877,18.7261967 7.20827378,17.866394 5.79372555,16.5182701 L4.73856106,17.6741866 C4.36621808,18.0820826 3.73370941,18.110904 3.32581341,17.7385611 C2.9179174,17.3662181 2.88909597,16.7337094 3.26143894,16.3258134 L5.04940685,14.367122 C5.46150313,13.9156769 6.17860937,13.9363085 6.56406875,14.4106998 C7.88623094,16.037907 9.86320756,17 12,17 C15.8659932,17 19,13.8659932 19,10 C19,7.73468744 17.9175842,5.65198725 16.1214335,4.34123851 C15.6753081,4.01567657 15.5775721,3.39010038 15.903134,2.94397499 C16.228696,2.49784959 16.8542722,2.4001136 17.3003976,2.72567554 C19.6071362,4.40902808 21,7.08906798 21,10 C21,14.6325537 17.4999505,18.4476269 13,18.9450712 Z"
                                                                                    fill="#000000" fill-rule="nonzero"/>
																				<circle fill="#000000" opacity="0.3"
                                                                                        cx="12" cy="10" r="6"/>
																			</g>
																		</svg>
                                                                        <!--end::Svg Icon-->
																	</span>
																</span>
                                            <span class="nav-text">{{__('admin.previous_works')}}</span>
                                        </a>
                                    </li>
                                    <li class="nav-item mr-3">
                                        <a class="nav-link" data-toggle="tab" href="#rates">
																<span class="nav-icon mr-2">
																	<span class="svg-icon mr-3">
																		<!--begin::Svg Icon | path:assets/media/svg/icons/Home/Globe.svg-->
																		<svg xmlns="http://www.w3.org/2000/svg"
                                                                             xmlns:xlink="http://www.w3.org/1999/xlink"
                                                                             width="24px" height="24px"
                                                                             viewBox="0 0 24 24" version="1.1">
																			<g stroke="none" stroke-width="1"
                                                                               fill="none" fill-rule="evenodd">
																				<rect x="0" y="0" width="24"
                                                                                      height="24"/>
																				<path
                                                                                    d="M13,18.9450712 L13,20 L14,20 C15.1045695,20 16,20.8954305 16,22 L8,22 C8,20.8954305 8.8954305,20 10,20 L11,20 L11,18.9448245 C9.02872877,18.7261967 7.20827378,17.866394 5.79372555,16.5182701 L4.73856106,17.6741866 C4.36621808,18.0820826 3.73370941,18.110904 3.32581341,17.7385611 C2.9179174,17.3662181 2.88909597,16.7337094 3.26143894,16.3258134 L5.04940685,14.367122 C5.46150313,13.9156769 6.17860937,13.9363085 6.56406875,14.4106998 C7.88623094,16.037907 9.86320756,17 12,17 C15.8659932,17 19,13.8659932 19,10 C19,7.73468744 17.9175842,5.65198725 16.1214335,4.34123851 C15.6753081,4.01567657 15.5775721,3.39010038 15.903134,2.94397499 C16.228696,2.49784959 16.8542722,2.4001136 17.3003976,2.72567554 C19.6071362,4.40902808 21,7.08906798 21,10 C21,14.6325537 17.4999505,18.4476269 13,18.9450712 Z"
                                                                                    fill="#000000" fill-rule="nonzero"/>
																				<circle fill="#000000" opacity="0.3"
                                                                                        cx="12" cy="10" r="6"/>
																			</g>
																		</svg>
                                                                        <!--end::Svg Icon-->
																	</span>
																</span>
                                            <span class="nav-text">{{__('admin.rates')}}</span>
                                        </a>
                                    </li>
                                </ul>
                            </div>
                        </div>
                        <!--end::Header-->
                        <!--begin::Body-->
                        <div class="card-body px-0">
                            <div class="tab-content pt-5">
                                <!--begin::Tab Content-->
                                <div class="tab-pane active" id="orders" role="tabpanel">
                                    <div class="card-body">

                                        <table class="table table-separate table-head-custom table-checkable"
                                               id="kt_datatable1">
                                            <thead>
                                            <tr>
                                                <th>{{__('admin.identifier')}}</th>
                                                <th>{{__('admin.order_type')}}</th>
                                                <th>{{__('admin.order_number')}}</th>
                                                <th>{{__('admin.user_name')}}</th>
                                                <th>{{__('admin.address')}}</th>
                                                <th>{{__('admin.status')}}</th>
                                                <th>{{__('admin.total')}}</th>
                                                <th>{{__('admin.collected_money_flag')}}</th>

                                                <th>{{__('admin.user_collected_money')}}</th>
                                                <th>{{__('admin.delivery_cost')}}</th>
                                                <th>{{__('admin.ordered_at')}}</th>
                                                <th>{{__('admin.created_at')}}</th>
                                                <th>{{__('admin.actions')}}</th>
                                            </tr>
                                            </thead>
                                            <tbody>
                                            @if(count($provider->providerOrders)>0)
                                                @foreach($provider->providerOrders as $order)
                                                    <tr>
                                                        <td>{{$order->id}}</td>
                                                        <td>{{__('admin.'.$order->order_type)}}</td>

                                                        <td>{{$order->order_number}}</td>

                                                        <td>
                                                            @if($order->user)
                                                            <a href="{{route('users.show',$order->user->id)}}">{{$order->user->name}}</a>
                                                            @else
                                                                -
                                                            @endif
                                                        </td>
                                                        <td>{{$order->address->address}}</td>

                                                        <td>{{__('admin.'.$order->status->status)}}</td>
                                                        <td>{{$order->total}}</td>
                                                        <td>@if($order->collected_money_flag==1)
                                                                {{__('admin.approved_by_user')}}
                                                            @else
                                                                {{__('admin.not_approved_by_user')}}

                                                            @endif
                                                        </td>
                                                        <td>{{$order->user_collected_money}}</td>

                                                        <td>{{$order->delivery_cost}}</td>
                                                        <td>{{$order->ordered_at}}</td>
                                                        <td>{{$order->created_at}}</td>

                                                        <td nowrap="nowrap">
                                                            <a href="{{route('orders.show',$order->id)}}"
                                                               class="btn btn-lg btn-clean btn-icon"
                                                               title="{{__('admin.show')}}">
                                                                <i class="la la-info"></i>
                                                            </a>
                                                            <a href="{{route('provider.orders.invoice',$order->id)}}"
                                                               class="btn btn-lg btn-clean btn-icon"
                                                               title="{{__('admin.order-invoice')}}">
                                                                <i class="la la-file-invoice"></i>
                                                            </a>
                                                            <button id="delete" title="{{__('Delete')}}"
                                                                    class="btn btn-lg btn-clean btn-icon"
                                                                    onclick="
                                                                        event.preventDefault();
                                                                        if (confirm('Are you sure? It will delete the data permanently!')) {
                                                                        document.getElementById('destroy{{ $order->id }}').submit()
                                                                        }
                                                                        ">
                                                                <i class="la la-trash"></i>
                                                                <form id="destroy{{ $order->id }}" class="d-none"
                                                                      action="{{ route('orders.destroy', $order->id) }}"
                                                                      method="POST">
                                                                    @csrf
                                                                    @method('delete')
                                                                </form>
                                                            </button>


                                                        </td>
                                                    </tr>
                                                @endforeach
                                            @endif
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                                <!--end::Tab Content-->
                                <!--begin::Tab Content-->
                                <div class="tab-pane" id="previous_works" role="tabpanel">
                                    @if($provider->previousWork)
                                        <div class="card card-custom gutter-b">
                                            <div class="card-body">
                                                <div class="card card-custom card-stretch gutter-b">

                                                    <div class="card-header border-0 py-5">
                                                        <h3 class="card-title align-items-start flex-column">
                                                            <span
                                                                class="text-muted mt-3 font-weight-bold font-size-sm"> {{$provider->previousWork->description}}</span>
                                                        </h3>
                                                    </div>
                                                </div>

                                                <!--begin::Item-->
                                                <div class="d-flex flex-wrap align-items-center mb-10">
                                                    <!--begin::Symbol-->
                                                    @foreach($provider->previousWork->images as $image )
                                                        <a href="{{$image->file}}" target="_blank">
                                                            <div class="symbol symbol-100 symbol-2by3 flex-shrink-0"
                                                                 style="margin-right: 1rem;">
                                                                <div class="symbol-label"
                                                                     style="background-image: url('{{$image->file}}')"></div>
                                                            </div>
                                                        </a>
                                                    @endforeach
                                                </div>
                                            </div>
                                        </div>
                                    @endif
                                </div>
                                <div class="tab-pane" id="rates" role="tabpanel">
                                    <div class="container">
                                        <div class="separator separator-dashed my-10"></div>
                                        <!--begin::Timeline-->
                                        <div class="timeline timeline-3">
                                            <div class="timeline-items">
                                                @if(count($provider->reviews)>0)
                                                    @foreach($provider->reviews as $rate)
                                                        @if($rate->user)
                                                        <div class="timeline-item">
                                                            <div class="timeline-media">
                                                                <img alt="Pic" src="{{$rate->user->image}}"/>
                                                            </div>
                                                            <div class="timeline-content">
                                                                <div
                                                                    class="d-flex align-items-center justify-content-between mb-3">
                                                                    <div class="mr-2">
                                                                        <a href="#"
                                                                           class="text-dark-75 text-hover-primary font-weight-bold">New
                                                                            {{$rate->user->name}}</a>
                                                                        <span
                                                                            class="text-muted ml-2">{{$rate->created_at}}</span>

                                                                    </div>
                                                                    <div class="mr-2">
                                                                        @for($i=0; $i<$rate->rate; $i++)
                                                                            <span class="fa fa-star checked"
                                                                                  style="color:#d5d02d; "></span>
                                                                        @endfor
                                                                        @if($provider->rate_count<5)
                                                                            @for($i=1; $i<(5-$rate->rate); $i++)
                                                                                <span class="fa fa-star"></span>

                                                                            @endfor
                                                                        @endif

                                                                    </div>
                                                                </div>
                                                                <p class="p-0">
                                                                    {{$rate->review}}
                                                                </p>
                                                            </div>
                                                        </div>
                                                        @endif
                                                    @endforeach
                                                @endif
                                            </div>
                                        </div>
                                        <!--end::Timeline-->
                                    </div>
                                </div>
                                <!--end::Tab Content-->
                            </div>
                        </div>
                        <!--end::Body-->
                    </div>
                    <!--end::Card-->
                </div>
            </div>
            <!--end::Row-->
        </div>
        <!--end::Container-->
    </div>
@endsection
@section('third_party_scripts')
    <script>
        "use strict";
        var KTDatatablesBasicScrollable = function () {

            var initTable1 = function () {
                var table = $('#kt_datatable1');

                // begin first table
                table.DataTable({
                    "language": {
                        "sProcessing": "{{__('admin.loading')}}...",
                        "sLengthMenu": "{{__('admin.show')}} _MENU_ {{__('admin.entries')}}",
                        "sZeroRecords": "{{__('admin.no-entries')}}",
                        "sInfo": "إظهار _START_ إلى _END_ من أصل _TOTAL_ مدخل",
                        "sInfoEmpty": "يعرض 0 إلى 0 من أصل 0 سجل",
                        "sInfoFiltered": "(منتقاة من مجموع _MAX_ مُدخل)",
                        "sInfoPostFix": "",
                        "sSearch": "{{__('admin.search')}}:",
                        "sUrl": "",
                        "oPaginate": {
                            "sFirst": "{{__('admin.first')}}",
                            "sPrevious": "{{__('admin.previous')}}",
                            "sNext": "{{__('admin.next')}}",
                            "sLast": "{{__('admin.last')}}"
                        }
                    },

                    scrollY: '50vh',
                    scrollX: true,
                    scrollCollapse: true,
                    columnDefs: [
                        {
                            targets: 8,
                            width: '75px',
                            render: function (data, type, full, meta) {
                                var status = {
                                    1: {
                                        'title': 'Pending',
                                        'class': 'label-light-primary'
                                    },
                                    2: {
                                        'title': 'Delivered',
                                        'class': ' label-light-danger'
                                    },
                                    3: {
                                        'title': 'Canceled',
                                        'class': ' label-light-primary'
                                    },
                                    4: {
                                        'title': 'Success',
                                        'class': ' label-light-success'
                                    },
                                    5: {
                                        'title': 'Info',
                                        'class': ' label-light-info'
                                    },
                                    6: {
                                        'title': 'Danger',
                                        'class': ' label-light-danger'
                                    },
                                    7: {
                                        'title': 'Warning',
                                        'class': ' label-light-warning'
                                    },
                                };
                                if (typeof status[data] === 'undefined') {
                                    return data;
                                }
                                return '<span class="label label-lg font-weight-bold' + status[data].class + ' label-inline">' + status[data].title + '</span>';
                            },
                        },
                        // {
                        //     targets: 9,
                        //     width: '75px',
                        //     render: function(data, type, full, meta) {
                        //         var status = {
                        //             1: {
                        //                 'title': 'Online',
                        //                 'state': 'danger'
                        //             },
                        //             2: {
                        //                 'title': 'Retail',
                        //                 'state': 'primary'
                        //             },
                        //             3: {
                        //                 'title': 'Direct',
                        //                 'state': 'success'
                        //             },
                        //         };
                        //         if (typeof status[data] === 'undefined') {
                        //             return data;
                        //         }
                        //         return '<span class="label label-' + status[data].state + ' label-dot mr-2"></span>' +
                        //             '<span class="font-weight-bold text-' + status[data].state + '">' + status[data].title + '</span>';
                        //     },
                        // },
                    ],
                });
            };
            var initTable2 = function () {
                var table = $('#kt_datatable2');

                // begin first table
                table.DataTable({
                    "language": {
                        "sProcessing": "{{__('admin.loading')}}...",
                        "sLengthMenu": "{{__('admin.show')}} _MENU_ {{__('admin.entries')}}",
                        "sZeroRecords": "{{__('admin.no-entries')}}",
                        "sInfo": "إظهار _START_ إلى _END_ من أصل _TOTAL_ مدخل",
                        "sInfoEmpty": "يعرض 0 إلى 0 من أصل 0 سجل",
                        "sInfoFiltered": "(منتقاة من مجموع _MAX_ مُدخل)",
                        "sInfoPostFix": "",
                        "sSearch": "{{__('admin.search')}}:",
                        "sUrl": "",
                        "oPaginate": {
                            "sFirst": "{{__('admin.first')}}",
                            "sPrevious": "{{__('admin.previous')}}",
                            "sNext": "{{__('admin.next')}}",
                            "sLast": "{{__('admin.last')}}"
                        }
                    },

                    scrollY: '50vh',
                    scrollX: true,
                    scrollCollapse: true,
                    columnDefs: [
                        {
                            targets: 8,
                            width: '75px',
                            render: function (data, type, full, meta) {
                                var status = {
                                    1: {
                                        'title': 'Pending',
                                        'class': 'label-light-primary'
                                    },
                                    2: {
                                        'title': 'Delivered',
                                        'class': ' label-light-danger'
                                    },
                                    3: {
                                        'title': 'Canceled',
                                        'class': ' label-light-primary'
                                    },
                                    4: {
                                        'title': 'Success',
                                        'class': ' label-light-success'
                                    },
                                    5: {
                                        'title': 'Info',
                                        'class': ' label-light-info'
                                    },
                                    6: {
                                        'title': 'Danger',
                                        'class': ' label-light-danger'
                                    },
                                    7: {
                                        'title': 'Warning',
                                        'class': ' label-light-warning'
                                    },
                                };
                                if (typeof status[data] === 'undefined') {
                                    return data;
                                }
                                return '<span class="label label-lg font-weight-bold' + status[data].class + ' label-inline">' + status[data].title + '</span>';
                            },
                        },
                        // {
                        //     targets: 9,
                        //     width: '75px',
                        //     render: function(data, type, full, meta) {
                        //         var status = {
                        //             1: {
                        //                 'title': 'Online',
                        //                 'state': 'danger'
                        //             },
                        //             2: {
                        //                 'title': 'Retail',
                        //                 'state': 'primary'
                        //             },
                        //             3: {
                        //                 'title': 'Direct',
                        //                 'state': 'success'
                        //             },
                        //         };
                        //         if (typeof status[data] === 'undefined') {
                        //             return data;
                        //         }
                        //         return '<span class="label label-' + status[data].state + ' label-dot mr-2"></span>' +
                        //             '<span class="font-weight-bold text-' + status[data].state + '">' + status[data].title + '</span>';
                        //     },
                        // },
                    ],
                });
            };
            var initTable3 = function () {
                var table = $('#promo_codes');

                // begin first table
                table.DataTable({
                    "language": {
                        "sProcessing": "{{__('admin.loading')}}...",
                        "sLengthMenu": "{{__('admin.show')}} _MENU_ {{__('admin.entries')}}",
                        "sZeroRecords": "{{__('admin.no-entries')}}",
                        "sInfo": "إظهار _START_ إلى _END_ من أصل _TOTAL_ مدخل",
                        "sInfoEmpty": "يعرض 0 إلى 0 من أصل 0 سجل",
                        "sInfoFiltered": "(منتقاة من مجموع _MAX_ مُدخل)",
                        "sInfoPostFix": "",
                        "sSearch": "{{__('admin.search')}}:",
                        "sUrl": "",
                        "oPaginate": {
                            "sFirst": "{{__('admin.first')}}",
                            "sPrevious": "{{__('admin.previous')}}",
                            "sNext": "{{__('admin.next')}}",
                            "sLast": "{{__('admin.last')}}"
                        }
                    },

                    scrollY: '50vh',
                    scrollX: true,
                    scrollCollapse: true,
                    columnDefs: [
                        {
                            targets: 8,
                            width: '75px',
                            render: function (data, type, full, meta) {
                                var status = {
                                    1: {
                                        'title': 'Pending',
                                        'class': 'label-light-primary'
                                    },
                                    2: {
                                        'title': 'Delivered',
                                        'class': ' label-light-danger'
                                    },
                                    3: {
                                        'title': 'Canceled',
                                        'class': ' label-light-primary'
                                    },
                                    4: {
                                        'title': 'Success',
                                        'class': ' label-light-success'
                                    },
                                    5: {
                                        'title': 'Info',
                                        'class': ' label-light-info'
                                    },
                                    6: {
                                        'title': 'Danger',
                                        'class': ' label-light-danger'
                                    },
                                    7: {
                                        'title': 'Warning',
                                        'class': ' label-light-warning'
                                    },
                                };
                                if (typeof status[data] === 'undefined') {
                                    return data;
                                }
                                return '<span class="label label-lg font-weight-bold' + status[data].class + ' label-inline">' + status[data].title + '</span>';
                            },
                        },
                        // {
                        //     targets: 9,
                        //     width: '75px',
                        //     render: function(data, type, full, meta) {
                        //         var status = {
                        //             1: {
                        //                 'title': 'Online',
                        //                 'state': 'danger'
                        //             },
                        //             2: {
                        //                 'title': 'Retail',
                        //                 'state': 'primary'
                        //             },
                        //             3: {
                        //                 'title': 'Direct',
                        //                 'state': 'success'
                        //             },
                        //         };
                        //         if (typeof status[data] === 'undefined') {
                        //             return data;
                        //         }
                        //         return '<span class="label label-' + status[data].state + ' label-dot mr-2"></span>' +
                        //             '<span class="font-weight-bold text-' + status[data].state + '">' + status[data].title + '</span>';
                        //     },
                        // },
                    ],
                });
            };


            return {

                //main function to initiate the module
                init: function () {
                    initTable1();
                    initTable2();
                    initTable3();
                },

            };

        }();

        jQuery(document).ready(function () {
            KTDatatablesBasicScrollable.init();
        });

    </script>

@endsection
