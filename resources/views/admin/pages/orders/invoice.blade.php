@extends('layouts.admin.app')

@section('title', __('admin.order-invoice'))


@section('content')

    <div class="content d-flex flex-column flex-column-fluid" id="kt_content">
    <!--begin::Subheader-->
    <!--end::Subheader-->
    <!--begin::Entry-->
    <div class="d-flex flex-column-fluid">
        <!--begin::Container-->
        <div class="container">
            <!-- begin::Card-->
            <div class="card card-custom overflow-hidden">
                <div class="card-body p-0">
                    <!-- begin: Invoice-->
                    <!-- begin: Invoice header-->
                    <div class="row justify-content-center bgi-size-cover bgi-no-repeat py-8 px-8 py-md-27 px-md-0" style="background-image: url({{asset('admin_main/media/images/invoice-bg.png')}});">
                        <div class="col-md-9">
                            <div class="d-flex justify-content-between pb-10 pb-md-20 flex-column flex-md-row">
                                <h1 class="display-6 text-white font-weight-boldest mb-10">{{__('admin.order_number')}} {{$order->order_number}}</h1>
                                <img src="/admin_main/media/logos/logo-white.png" alt="" height="150px" />

                                <div class="d-flex flex-column align-items-md-end px-0">
                                    <!--begin::Logo-->
                                    <!--end::Logo-->
                                    <span class="text-white d-flex flex-column align-items-md-end opacity-70">
															<span>{{$order->address->address}}</span>
															<span>{{$order->address->area?$order->address->area->name:'-'}} / {{$order->address->city?$order->address->city->name:'-'}}</span>
														</span>
                                </div>
                            </div>
                            <div class="border-bottom w-100 opacity-20"></div>
                            <div class="d-flex justify-content-between text-white pt-6">
                                <div class="d-flex flex-column flex-root">
                                    <span class="font-weight-bolde mb-2r">{{__('admin.ordered_at')}}</span>
                                    <span class="opacity-70">{{\Carbon\Carbon::parse($order->ordered_at)->locale('ar')->translatedFormat('l dS F G:i - Y') }}</span>
                                </div>
                                <div class="d-flex flex-column flex-root">
                                    <span class="font-weight-bolder mb-2">{{__('admin.order_type')}}</span>
                                    <span class="opacity-70">{{__('admin.'.$order->order_type)}}</span>
                                </div>
                                <div class="d-flex flex-column flex-root">
                                    <span class="font-weight-bolder mb-2">{{__('admin.description')}}</span>
                                    <span class="opacity-70">{{$order->extra_notes}}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- end: Invoice header-->
                    <!-- begin: Invoice body-->
                    <div class="row justify-content-center py-8 px-8 py-md-10 px-md-0">
                        <div class="col-md-9">
                            <div class="table-responsive">
                                <table class="table">
                                    <thead>
                                    <tr>
                                        <th class="pl-0 font-weight-bold text-muted text-uppercase">{{__('admin.service-name')}}</th>
                                        <th class="text-right font-weight-bold text-muted text-uppercase">{{__('admin.service-price')}}</th>
                                        <th class="text-right font-weight-bold text-muted text-uppercase">{{__('admin.service-count')}}</th>
                                        <th class="text-right pr-0 font-weight-bold text-muted text-uppercase">{{__('admin.total')}}</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    @foreach($order->services as $service)
                                    <tr class="font-weight-boldest border-bottom-0 font-size-lg">
                                        <td class="border-top-0 pl-0 py-4">{{$service->name}}</td>
                                        <td class="border-top-0 text-right py-4">{{$service->price}} {{__('admin.riyal')}}</td>
                                        <td class="border-top-0 text-right py-4">{{$service->pivot->count}}</td>
                                        <td class="text-danger border-top-0 pr-0 py-4 text-right">{{$service->price* $service->pivot->count}} {{__('admin.riyal')}} </td>
                                    </tr>
                                    @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                    @if(count($order->additionalServices)>0)
                    <div class="row justify-content-center py-8 px-8 py-md-10 px-md-0">
                        <div class="col-md-9">
                            <div class="table-responsive">
                                <table class="table">
                                    <thead>
                                    <tr>
                                        <th class="pl-0 font-weight-bold text-muted text-uppercase">{{__('admin.service-name')}}</th>
                                        <th class="text-right font-weight-bold text-muted text-uppercase">{{__('admin.service-price')}}</th>
                                        <th class="text-right font-weight-bold text-muted text-uppercase">{{__('admin.service-count')}}</th>
                                        <th class="text-right pr-0 font-weight-bold text-muted text-uppercase">{{__('admin.total')}}</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    @foreach($order->additionalServices as $service)
                                    <tr class="font-weight-boldest border-bottom-0 font-size-lg">
                                        <td class="border-top-0 pl-0 py-4">{{$service->name}}</td>
                                        <td class="border-top-0 text-right py-4">{{$service->price}} {{__('admin.riyal')}}</td>
                                        <td class="border-top-0 text-right py-4">{{$service->pivot->count}}</td>
                                        <td class="text-danger border-top-0 pr-0 py-4 text-right">{{$service->price* $service->pivot->count}} {{__('admin.riyal')}} </td>
                                    </tr>
                                    @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                    @endif
                    <!-- end: Invoice body-->
                    <!-- begin: Invoice footer-->
                    <div class="row justify-content-center bg-gray-100 py-8 px-8 py-md-10 px-md-0">
                        <div class="col-md-9">
                            <div class="d-flex justify-content-between flex-column flex-md-row font-size-lg">
                                <div class="d-flex flex-column mb-10 mb-md-0">
                                    <div class="font-weight-bolder font-size-lg mb-3">{{__('admin.order_information')}} :</div>
                                    <div class="d-flex justify-content-between mb-3">
                                        <span class="mr-15 font-weight-bold">{{__('admin.provider_name')}}:</span>
                                        <span class="text-right">{{$order->provider?$order->provider->name:__('admin.not-accepted-yet')}}</span>
                                    </div>
                                    <div class="d-flex justify-content-between mb-3">
                                        <span class="mr-15 font-weight-bold">{{__('admin.user_name')}}:</span>
                                        <span class="text-right">{{$order->user->name}}</span>
                                    </div>
{{--                                    <div class="d-flex justify-content-between">--}}
{{--                                        <span class="mr-15 font-weight-bold">Code:</span>--}}
{{--                                        <span class="text-right">BARC0032UK</span>--}}
{{--                                    </div>--}}
                                </div>
                                <div class="d-flex flex-column text-md-right">
                                    <span class="font-size-lg font-weight-bolder mb-1">{{__('admin.total')}}</span>
                                    <span class="font-size-h2 font-weight-boldest text-danger mb-1">{{count($order->additionalServices)?$order->total+$order->additionalServices->sum('price'):$order->total}} {{__('admin.riyal')}}</span>
                                    <span>{{__('admin.additional_services_included_if_exists')}}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- end: Invoice footer-->
                    <!-- begin: Invoice action-->
                    <div class="row justify-content-center py-8 px-8 py-md-10 px-md-0">
                        <div class="col-md-9">
                            <div class="d-flex justify-content-between">
                                <button type="button" class="btn btn-primary font-weight-bold" onclick="window.print();">{{__('admin.print-invoice')}}</button>
                            </div>
                        </div>
                    </div>
                    <!-- end: Invoice action-->
                    <!-- end: Invoice-->
                </div>
            </div>
            <!-- end::Card-->
        </div>
        <!--end::Container-->
    </div>
    <!--end::Entry-->
</div>
@endsection
@section('third_party_scripts')
@endsection
