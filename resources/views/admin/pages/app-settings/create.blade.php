@extends('layouts.admin.app')

@section('title', __('Add app setting'))

@section('breadcrumb')
    <li class="breadcrumb-item">
        <a href="{{ route('admin.home') }}" class="text-muted">{{__('Home')}}</a>
    </li>
    <li class="breadcrumb-item">
        <a href="{{ route('admin.app-settings.index') }}" class="text-muted">{{__('App settings')}}</a>
    </li>
    <li class="breadcrumb-item">
        <a href="" class="text-muted">{{__('Add')}}</a>
    </li>
@endsection


@section('content')
    <div class="card card-custom">
        <!--begin::Form-->
        @if ($errors->any())
            @foreach ($errors->all() as $error)
                <div class="alert alert-danger inverse alert-dismissible fade show" role="alert"><i class="icon-thumb-down"></i>

                    <p>{{ $error }}</p>
                    <button class="close" type="button" data-dismiss="alert" aria-label="Close" data-original-title="" title=""><span aria-hidden="true">×</span></button>

                </div>

            @endforeach
        @endif

        <form class="form" method="POST" id="form-builder" action="{{route('admin.app-settings.store')}}"
              enctype="multipart/form-data">
            <!--begin::Body-->
            @csrf
            <div class="card-body">
                <div class="tab-content pt-3">
                    <!--begin::Tab Pane-->

                    <div class="form-group row">
                        <label class="col-2 col-form-label">{{__('Key')}} :</label>
                        <div class="col-4">
                            <input type="text" required value="{{old('key')}}" class="form-control" name="key"
                                   placeholder="{{__('Key')}}">
                        </div>
                    </div>

                    <div class="form-group row">
                        <label class="col-2 col-form-label">{{__('Value')}} :</label>
                        <div class="col-4">
                            <input type="text" required value="{{old('value')}}" class="form-control" name="value"
                                   placeholder="{{__('Value')}}">
                        </div>
                    </div>

                </div>
            </div>
            <div class="card-footer">
                <div class="row">
                    <div class="col-lg-9">

                        <button type="submit" id="kt_submit"
                                class="btn btn-primary font-weight-boldest btn-sm px-6 font-size-h4 ml-2">
                            {{__('Add')}}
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


