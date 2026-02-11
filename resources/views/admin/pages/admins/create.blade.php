@extends('layouts.admin.app')

@section('title', __('Add admin'))

@section('breadcrumb')
    <li class="breadcrumb-item">
        <a href="{{ route('admin.home') }}" class="text-muted">{{__('Home')}}</a>
    </li>
    <li class="breadcrumb-item">
        <a href="{{ route('admin.admins.index') }}" class="text-muted">{{__('Admins')}}</a>
    </li>
    <li class="breadcrumb-item">
        <a href="" class="text-muted">{{__('Add admin')}}</a>
    </li>
@endsection


@section('content')
    <div class="card card-custom">
        @if ($errors->any())
            @foreach ($errors->all() as $error)
                <div class="alert alert-danger inverse alert-dismissible fade show" role="alert"><i
                        class="icon-thumb-down"></i>

                    <p>{{ $error }}</p>
                    <button class="close" type="button" data-dismiss="alert" aria-label="Close" data-original-title=""
                            title=""><span aria-hidden="true">×</span></button>

                </div>

            @endforeach
        @endif


        <form action="{{route('admin.admins.store')}}" method="post" enctype="multipart/form-data">
            @csrf
            <div class="card-body">
                <div class="tab-content pt-3">
                    <!--begin::Tab Pane-->
                    <div class="tab-pane active" id="arabic">
                        <div class="form-group row">
                            <label class="col-2 col-form-label">{{__('Name')}}:</label>
                            <div class="col-4">
                                <input type="text" required value="{{old('name')}}" class="form-control" name="name"
                                       placeholder="{{__('Name')}}">
                            </div>
                        </div>
                        <div class="form-group row">
                            <label class="col-2 col-form-label">{{__('Email')}}:</label>
                            <div class="col-4">
                                <input type="email" required value="{{old('email')}}" class="form-control" name="email"
                                       placeholder="{{__('Email')}}">
                            </div>
                        </div>
                        <div class="form-group row">
                            <label class="col-2 col-form-label">{{__('Country code')}}:</label>
                            <div class="col-4">
                                <input type="text" required value="{{old('country_code')}}" class="form-control" name="country_code"
                                       placeholder="{{__('Country code')}}">
                            </div>
                        </div>
                        <div class="form-group row">
                            <label class="col-2 col-form-label">{{__('Phone')}}:</label>
                            <div class="col-4">
                                <input type="text" required value="{{old('phone')}}" class="form-control" name="phone"
                                       placeholder="{{__('Phone')}}">
                            </div>
                        </div>
                        <div class="form-group row">
                            <label class="col-2 col-form-label">{{__('Password')}}:</label>
                            <div class="col-4">
                                <input type="password" required  value="{{old('password')}}" class="form-control" name="password"
                                       placeholder="{{__('Password')}}">
                            </div>
                        </div>
                    </div>
                    <div class="form-group row">
                        <label class="col-2 col-form-label">{{__('Select role')}}</label>
                        <div class="col-lg-4 col-md-9 col-sm-12">
                            <select class="form-control select2" id="kt_select2_3"
                                    name="role[]" required>
                                <option label="{{__('Select role')}}"></option>

                                @if(count($roles)>0)
                                    @foreach($roles as $role)
                                        <option value="{{$role->id}}">{{$role->name}}</option>
                                    @endforeach
                                @endif
                            </select>
                        </div>
                    </div>

                    <div class="form-group row">
                        <label class="col-xl-12 col-lg-12 col-form-label text-left">{{__('Add image')}}</label>
                        <div class="col-lg-9 col-xl-6">
                            <div class="image-input  image-input-outline" id="kt_image_5"
                                 data-kt-image-input="true">
                                <div class="image-input-wrapper"
                                     style="background-image: url('')"></div>
                                <label
                                    class="btn btn-xs btn-icon btn-circle btn-white btn-hover-text-primary btn-shadow"
                                    data-action="change" data-toggle="tooltip" title=""
                                    data-original-title="{{__('Add image')}}">
                                    <i class="fa fa-pen icon-sm text-muted"></i>
                                    <input type="file" name="image" accept=".png, .jpg, .jpeg"/>
                                    <input type="hidden" name="image_remove"/>
                                </label>
                                <span class="btn btn-xs btn-icon btn-circle btn-white btn-hover-text-primary btn-shadow"
                                      data-action="cancel" data-toggle="tooltip" title="Cancel avatar">
															<i class="ki ki-bold-close icon-xs text-muted"></i>
														</span>
                                <span class="btn btn-xs btn-icon btn-circle btn-white btn-hover-text-primary btn-shadow"
                                      data-action="remove" data-toggle="tooltip" title="Remove avatar">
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
                            {{__('Add')}}
                        </button>
                    </div>
                </div>
            </div>

        </form>

    </div>
@endsection
@section('third_party_scripts')
    @include('vendor.alerts.message')
    <script>
        $('#kt_select2_3').select2({
            placeholder: "{{__('Select role')}}",
        });

    </script>

@endsection

