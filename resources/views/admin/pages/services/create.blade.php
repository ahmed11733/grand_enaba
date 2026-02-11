@extends('layouts.admin.app')

@section('title', __('admin.add-new'))

@section('breadcrumb')
    <li class="breadcrumb-item">
        <a href="{{ route('home') }}" class="text-muted">{{__('admin.home')}}</a>
    </li>
    <li class="breadcrumb-item">
        <a href="{{ route('services.index') }}" class="text-muted">{{__('admin.services')}}</a>
    </li>
    <li class="breadcrumb-item">
        <a href="" class="text-muted">{{__('admin.add-new')}}</a>
    </li>
@endsection


@section('content')
    <div class="card card-custom">
        <!--begin::Header-->
    {{--        <div class="card-header card-header-tabs-line">--}}
    {{--            <ul class="nav nav-dark nav-bold nav-tabs nav-tabs-line" data-remember-tab="tab_id" role="tablist">--}}
    {{--                <li class="nav-item">--}}
    {{--                    <a class="nav-link active" data-toggle="tab" href="#arabic">{{__('admin.arabic')}}</a>--}}
    {{--                </li>--}}
    {{--                <li class="nav-item">--}}
    {{--                    <a class="nav-link" data-toggle="tab" href="#english">{{__('admin.english')}}</a>--}}
    {{--                </li>--}}
    {{--            </ul>--}}
    {{--        </div>--}}
    <!--end::Header-->
        <!--begin::Form-->
        @if ($errors->any())
            @foreach ($errors->all() as $error)
                <div class="alert alert-danger inverse alert-dismissible fade show" role="alert"><i class="icon-thumb-down"></i>

                    <p>{{ $error }}</p>
                    <button class="close" type="button" data-dismiss="alert" aria-label="Close" data-original-title="" title=""><span aria-hidden="true">×</span></button>

                </div>

            @endforeach
        @endif

        <form class="form" method="POST" id="form-builder" action="{{route('services.store')}}"
              enctype="multipart/form-data">
            <!--begin::Body-->
            @csrf
            <div class="card-body">
                <div class="tab-content pt-3">
                    <!--begin::Tab Pane-->

                    <div class="form-group row">
                        <label class="col-2 col-form-label">{{__('name')}} :</label>
                        <div class="col-4">

                            <input type="text" required value="{{old('ar[name]')}}" class="form-control" name="ar[name]"
                                   placeholder="{{__('name')}}">
                        </div>
                    </div>
                    <div class="form-group row">
                        <label class="col-2 col-form-label">{{__('Price')}} :</label>
                        <div class="col-4">

                            <input type="number" required value="{{old('price')}}" class="form-control" name="price"
                                   placeholder="{{__('Price')}}">
                        </div>
                    </div>
                    <div class="form-group row">
                        <label class="col-2 col-form-label">{{__('admin.select-category')}}</label>
                        <div class="col-lg-4 col-md-9 col-sm-12">
                            <select class="form-control select2" id="kt_select2_3"
                                    name="category_id">
                                <option label="{{__('admin.select-category')}}"></option>

                                @if(count($categories)>0)
                                    @foreach($categories as $category)
                                        <option value="{{$category->id}}">{{$category->name}}</option>
                                    @endforeach
                                @endif
                            </select>
                        </div>
                    </div>

                    <div class="separator separator-dashed my-10"></div>

                    <!--end::Tab Pane-->
                    <!--begin::Tab Pane-->
                    <!--end::Tab Pane-->
{{--                    <div class="form-group row">--}}
{{--                        <label class="col-xl-12 col-lg-12 col-form-label text-left">{{__('admin.add-image')}}</label>--}}
{{--                        <div class="col-lg-9 col-xl-6">--}}
{{--                            <div class="image-input image-input-empty image-input-outline" id="kt_image_5"--}}
{{--                                 style="background-image: url(/logo.png)">--}}
{{--                                <div class="image-input-wrapper"></div>--}}
{{--                                <label--}}
{{--                                    class="btn btn-xs btn-icon btn-circle btn-white btn-hover-text-primary btn-shadow"--}}
{{--                                    data-action="change" data-toggle="tooltip" title=""--}}
{{--                                    data-original-title="{{__('admin.add-image')}}">--}}
{{--                                    <i class="fa fa-pen icon-sm text-muted"></i>--}}
{{--                                    <input type="file" name="image" accept=".png, .jpg, .jpeg"/>--}}
{{--                                    <input type="hidden" name="image_remove"/>--}}
{{--                                </label>--}}
{{--                                <span class="btn btn-xs btn-icon btn-circle btn-white btn-hover-text-primary btn-shadow"--}}
{{--                                      data-action="cancel" data-toggle="tooltip" title="Cancel avatar">--}}
{{--															<i class="ki ki-bold-close icon-xs text-muted"></i>--}}
{{--														</span>--}}
{{--                                <span class="btn btn-xs btn-icon btn-circle btn-white btn-hover-text-primary btn-shadow"--}}
{{--                                      data-action="remove" data-toggle="tooltip" title="Remove avatar">--}}
{{--															<i class="ki ki-bold-close icon-xs text-muted"></i>--}}
{{--														</span>--}}
{{--                            </div>--}}
{{--                            --}}{{--                                <span class="form-text text-muted">Default empty input with blank image</span>--}}
{{--                        </div>--}}
{{--                    </div>--}}

                </div>
            </div>
            <div class="card-footer">
                <div class="row">
                    <div class="col-lg-9">

                        <button type="submit" id="kt_submit"
                                class="btn btn-primary font-weight-boldest btn-sm px-6 font-size-h4 ml-2">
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
    <script>
        $('#kt_select2_3').select2({
            placeholder: "{{__('admin.select-category')}}",
        });

    </script>

@endsection


