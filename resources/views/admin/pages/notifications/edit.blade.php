@extends('layouts.admin.app')

@section('title', __('admin.add-new'))

@section('breadcrumb')
    <li class="breadcrumb-item">
        <a href="{{ route('home') }}" class="text-muted">{{__('admin.home')}}</a>
    </li>
    <li class="breadcrumb-item">
        <a href="{{ route('all-notifications.index') }}" class="text-muted">{{__('admin.notifications')}}</a>
    </li>
    <li class="breadcrumb-item">
        <a href="" class="text-muted">{{__('admin.edit')}}</a>
    </li>
@endsection


@section('content')
    <div class="card card-custom">
        <!--begin::Header-->
        <div class="card-header card-header-tabs-line">
            <ul class="nav nav-dark nav-bold nav-tabs nav-tabs-line" data-remember-tab="tab_id" role="tablist">
                <li class="nav-item">
                    <a class="nav-link active" data-toggle="tab" href="#arabic">{{__('admin.arabic')}}</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" data-toggle="tab" href="#english">{{__('admin.english')}}</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" data-toggle="tab" id="fr" href="#french">{{ __('French') }}</a>
                </li>

            </ul>
        </div>
        <!--end::Header-->
        <!--begin::Form-->
        <form class="form" method="POST" id="form-builder" action="{{route('all-notifications.update',$category->id)}}" enctype="multipart/form-data">
            <!--begin::Body-->
            @csrf
            @method('PATCH')
            <div class="card-body">
                <div class="tab-content pt-3">
                    <!--begin::Tab Pane-->
                    <div class="tab-pane active" id="arabic">
                        <div class="form-group">
                            <label>{{__('admin.name')}}</label>
                            <input type="text" required value="{{$category->name}}" class="form-control" name="ar[name]" placeholder="{{__('admin.name')}}">
                            <span class="form-text text-muted">{{__('admin.please-enter-arabic-name')}}</span>
                        </div>
                    </div>
                    <!--end::Tab Pane-->
                    <!--begin::Tab Pane-->
                    <div class="tab-pane" id="english">
                        <div class="form-group">
                            <label>{{__('admin.name')}}</label>
                            <input type="text" required name="en[name]" value="{{$category->getTranslation('en')->name}}" class="form-control" placeholder="{{__('admin.name')}}">
                            <span class="form-text text-muted">{{__('admin.please-enter-english-name')}}</span>
                        </div>
                    </div>
                    <div class="tab-pane" id="french">
                        <div class="form-group">
                            <label>{{__('admin.name')}}</label>
                            <input type="text" required name="fr[name]" value="{{$category->getTranslation('fr')?->name}}" class="form-control" placeholder="{{__('admin.name')}}">
                            <span class="form-text text-muted">{{__('admin.please-enter-french-name')}}</span>
                        </div>
                    </div>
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
                        <a href="javascript:history.back()" class="btn btn-default font-weight-bold btn-sm px-3 font-size-base">
                            {{__('admin.back')}}
                        </a>

                        <button type="submit" id="kt_submit" class="btn btn-primary font-weight-bold btn-sm px-3 font-size-base ml-2">
                            {{__('admin.save')}}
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


