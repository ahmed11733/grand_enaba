@extends('layouts.admin.app')

@section('title', __('admin.add-new'))

@section('breadcrumb')
    <li class="breadcrumb-item">
        <a href="{{ route('home') }}" class="text-muted">{{__('admin.home')}}</a>
    </li>
    <li class="breadcrumb-item">
        <a href="{{ route('all-categories.index') }}" class="text-muted">{{__('admin.categories')}}</a>
    </li>
    <li class="breadcrumb-item">
        <a href="" class="text-muted">{{__('admin.edit')}}</a>
    </li>
@endsection


@section('content')
    <div class="card card-custom">
        <!--begin::Header-->
        <!--end::Header-->
        <!--begin::Form-->
        <form class="form" method="POST" id="form-builder" action="{{route('all-categories.update',$category->id)}}" enctype="multipart/form-data">
            <!--begin::Body-->
            @csrf
            @method('PATCH')
            <div class="card-body">
                <div class="tab-content pt-3">
                    <!--begin::Tab Pane-->

                    <div class="form-group row">
                        <label class="col-2 col-form-label">{{__('name')}} :</label>
                        <div class="col-4">

                            <input type="text" required value="{{$category->name}}" class="form-control" name="ar[name]"
                                   placeholder="{{__('name')}}">
                        </div>
                    </div>
                    <div class="form-group row">
                        <label class="col-2 col-form-label">{{__('app fees')}} :</label>
                        <div class="col-4">

                            <input type="number" required value="{{$category->app_fees}}" class="form-control" name="app_fees"
                                   placeholder="{{__('app fees')}}">
                        </div>
                    </div>
                    <div class="form-group row">
                        <label class="col-2 col-form-label">{{__('delivery fees')}} :</label>
                        <div class="col-4">

                            <input type="number" required value="{{$category->delivery_fees}}" class="form-control" name="delivery_fees"
                                   placeholder="{{__('delivery fees')}}">
                        </div>
                    </div>
                    <div class="form-group row">
                        <label class="col-2 col-form-label">{{__('user cancellation fees')}} :</label>
                        <div class="col-4">

                            <input type="number" required value="{{$category->user_cancellation_fees}}" class="form-control" name="user_cancellation_fees"
                                   placeholder="{{__('user cancellation fees')}}">
                        </div>
                    </div>
                    <div class="form-group row">
                        <label class="col-2 col-form-label">{{__('provider cancellation fees')}} :</label>
                        <div class="col-4">

                            <input type="number" required value="{{$category->provider_cancellation_fees}}" class="form-control" name="provider_cancellation_fees"
                                   placeholder="{{__('provider cancellation fees')}}">
                        </div>
                    </div>
                    <div class="form-group row">
                        <label class="col-2 col-form-label">{{__('order min price')}} :</label>
                        <div class="col-4">

                            <input type="number" required value="{{$category->order_min_price}}" class="form-control" name="order_min_price"
                                   placeholder="{{__('order min price')}}">
                        </div>
                    </div>
{{--                    <div class="form-group row">--}}
{{--                        <label class="col-2 col-form-label">{{__('order min price for extra')}} :</label>--}}
{{--                        <div class="col-4">--}}

{{--                            <input type="number" required value="{{$category->order_min_price_for_extra}}" class="form-control" name="order_min_price_for_extra"--}}
{{--                                   placeholder="{{__('order min price for extra')}}">--}}
{{--                        </div>--}}
{{--                    </div>--}}
                    <!--end::Tab Pane-->
                    <!--begin::Tab Pane-->
                    <!--end::Tab Pane-->
                    <div class="form-group row">
                        <label class="col-xl-12 col-lg-12 col-form-label text-left">{{__('admin.add-image')}}</label>
                        <div class="col-lg-9 col-xl-6">
                            <div class="image-input image-input-empty image-input-outline" id="kt_image_5" style="background-image: url({{$category->image}})">
                                <div class="image-input-wrapper"></div>
                                <label class="btn btn-xs btn-icon btn-circle btn-white btn-hover-text-primary btn-shadow" data-action="change" data-toggle="tooltip" title="" data-original-title="{{__('admin.add-image')}}">
                                    <i class="fa fa-pen icon-sm text-muted"></i>
                                    <input type="file" name="image" accept=".png, .jpg, .jpeg" />
                                    <input type="hidden" name="image_remove" />
                                </label>
                                <span class="btn btn-xs btn-icon btn-circle btn-white btn-hover-text-primary btn-shadow" data-action="cancel" data-toggle="tooltip" title="Cancel avatar">
															<i class="ki ki-bold-close icon-xs text-muted"></i>
														</span>
                                <span class="btn btn-xs btn-icon btn-circle btn-white btn-hover-text-primary btn-shadow" data-action="remove" data-toggle="tooltip" title="Remove avatar">
															<i class="ki ki-bold-close icon-xs text-muted"></i>
														</span>
                            </div>
                            {{--                                <span class="form-text text-muted">Default empty input with blank image</span>--}}
                        </div>
                    </div>

                </div>
            </div>
            <div class="card-footer">
                <div class="row">
                    <div class="col-lg-9">

                        <button type="submit" id="kt_submit"
                                class="btn btn-primary font-weight-boldest btn-sm px-6 font-size-h4 ml-2">
                            {{__('admin.edit')}}
                        </button>
                    </div>
                </div>
            </div>

        </form>
        <!--end::Form-->
    </div>

@endsection

@section('third_party_scripts')
    @include('vendor.alerts.message')
@endsection


