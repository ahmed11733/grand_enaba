@extends('layouts.admin.app')

@section('title', __('admin.add-new'))

@section('breadcrumb')
    <li class="breadcrumb-item">
        <a href="{{ route('home') }}" class="text-muted">{{__('admin.home')}}</a>
    </li>
    <li class="breadcrumb-item">
        <a href="{{ route('cities.index') }}" class="text-muted">{{__('admin.cities')}}</a>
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
        <form class="form" method="POST" id="form-builder" action="{{route('cities.update',$city->id)}}" enctype="multipart/form-data">
            <!--begin::Body-->
            @csrf
            @method('PATCH')
            <div class="card-body">
                <div class="tab-content pt-3">
                    <!--begin::Tab Pane-->

                    <div class="form-group row">
                        <label class="col-2 col-form-label">{{__('name')}} :</label>
                        <div class="col-4">

                            <input type="text" required value="{{$city->name}}" class="form-control" name="ar[name]"
                                   placeholder="{{__('name')}}">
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


