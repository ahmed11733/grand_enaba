@extends('layouts.admin.app')

@section('title', __('admin.add-new'))

@section('breadcrumb')
    <li class="breadcrumb-item">
        <a href="{{ route('home') }}" class="text-muted">{{__('admin.home')}}</a>
    </li>
    <li class="breadcrumb-item">
        <a href="{{ route('areas.index') }}" class="text-muted">{{__('admin.areas')}}</a>
    </li>
    <li class="breadcrumb-item">
        <a href="" class="text-muted">{{__('admin.add-new')}}</a>
    </li>
@endsection


@section('content')
    <div class="card card-custom">
        @if ($errors->any())
            @foreach ($errors->all() as $error)
                <div class="alert alert-danger inverse alert-dismissible fade show" role="alert"><i class="icon-thumb-down"></i>

                    <p>{{ $error }}</p>
                    <button class="close" type="button" data-dismiss="alert" aria-label="Close" data-original-title="" title=""><span aria-hidden="true">×</span></button>

                </div>

            @endforeach
        @endif

        <form class="form" method="POST" id="form-builder" action="{{route('areas.store')}}"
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
                        <label class="col-2 col-form-label">{{__('admin.select-city')}}</label>
                        <div class="col-lg-4 col-md-9 col-sm-12">
                            <select class="form-control select2" id="kt_select2_3"
                                    name="city_id">
                                <option label="{{__('admin.select-city')}}"></option>

                                @if(count($cities)>0)
                                    @foreach($cities as $city)
                                        <option value="{{$city->id}}">{{$city->name}}</option>
                                    @endforeach
                                @endif
                            </select>
                        </div>
                    </div>

                    <div class="separator separator-dashed my-10"></div>

                    <!--end::Tab Pane-->
                    <!--begin::Tab Pane-->
                    <!--end::Tab Pane-->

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
            placeholder: "{{__('admin.select-city')}}",
        });

    </script>

@endsection


