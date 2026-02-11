@extends('layouts.admin.app')

@section('title', __('admin.add-new'))

@section('breadcrumb')
    <li class="breadcrumb-item">
        <a href="{{ route('home') }}" class="text-muted">{{__('admin.home')}}</a>
    </li>
    <li class="breadcrumb-item">
        <a href="{{ route('sliders.index') }}" class="text-muted">{{__('admin.sliders')}}</a>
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
        <form class="form" method="POST" id="form-builder" action="{{route('sliders.update',$slider->id)}}" enctype="multipart/form-data">
            <!--begin::Body-->
            @csrf
            @method('PATCH')
            <div class="card-body">
                <div class="form-group row">
                    <label class="col-xl-12 col-lg-12 col-form-label text-left">{{__('admin.add-image')}}</label>
                    <div class="col-lg-9 col-xl-6">
                        <div class="image-input  image-input-outline" id="kt_image_5"
                             data-kt-image-input="true">
                            <div class="image-input-wrapper"  style="background-image: url({{$slider->image}})"></div>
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

                <div class="form-group row">
                    <label class="col-form-label text-left col-lg-12 col-sm-12">{{__('admin.select-type')}}</label>
                    <div class="col-lg-4 col-md-9 col-sm-12">
                        <select class="form-control select2" id="link_type"
                                name="link_type">
                            <option value="public" @if($slider->link_type=='public') selected @endif>{{__('admin.public')}}</option>
                            <option value="service" @if($slider->link_type=='service') selected @endif>{{__('admin.service')}}</option>

                        </select>
                    </div>
                </div>
                <div class="form-group row" id="providers-section">
                    <label class="col-form-label text-left col-lg-12 col-sm-12">{{__('admin.select-service')}}</label>
                    <div class="col-lg-4 col-md-9 col-sm-12">
                        <select class="form-control select2" id="providers"
                                name="link_id">
                            <option label="{{__('select-service')}}"></option>
                            <optgroup label="{{__('admin.services')}}">
                                @if(count($services)>0)
                                    @foreach($services as $service)
                                        <option value="{{$service->id}}" @if($slider->link_type=='service' && $slider->link_id==$service->id) selected @endif>{{$service->name}}</option>
                                    @endforeach
                                @endif
                            </optgroup>

                        </select>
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
    <script>
        $('#link_type').select2({
            placeholder: "{{__('admin.select-type')}}",
        });
        $('#providers').select2({
            placeholder: "{{__('admin.select-service')}}",
        });

    </script>
    <script>
        @if($slider->link_type=='public')
        $('#providers-section').hide();
        @endif

        $('#link_type').on('change',function (){

            if( $('#link_type').val() == 'public'){
                $('#providers-section').hide();
            }
            else{
                $('#providers-section').show();

            }
        })

    </script>

@endsection


