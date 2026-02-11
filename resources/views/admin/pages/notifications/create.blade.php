@extends('layouts.admin.app')

@section('title', __('Send notification'))

@section('breadcrumb')
    <li class="breadcrumb-item">
        <a href="{{ route('admin.home') }}" class="text-muted">{{__('Home')}}</a>
    </li>
    <li class="breadcrumb-item">
        <a href="{{ route('admin.all-notifications.index') }}" class="text-muted">{{__('Notifications')}}</a>
    </li>
    <li class="breadcrumb-item">
        <a href="" class="text-muted">{{__('Send notification')}}</a>
    </li>
@endsection


@section('content')
    <div class="card card-custom">
      <!--begin::Header-->
      <div class="card-header card-header-tabs-line">
        <ul class="nav nav-dark nav-bold nav-tabs nav-tabs-line" data-remember-tab="tab_id" role="tablist">
            <li class="nav-item">
                <a class="nav-link active" data-toggle="tab" id="ar" href="#arabic">{{ __('Arabic') }}</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" data-toggle="tab" id="en" href="#english">{{ __('English') }}</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" data-toggle="tab" id="fr" href="#french">{{ __('French') }}</a>
            </li>
        </ul>
    </div>
    <!--end::Header-->

        <!--begin::Form-->
        <form class="form" method="POST" id="form-builder" action="{{route('admin.all-notifications.store')}}" enctype="multipart/form-data">
            <!--begin::Body-->
            @csrf
            <div class="card-body">
                <div class="tab-content pt-3">
                    <!--begin::Tab Pane-->
                    <div class="tab-pane active" id="arabic">
                        <div class="form-group">
                            <label>{{__('Please enter arabic title')}}</label>
                            <input type="text" required value="{{old('ar[title]')}}" class="form-control" name="ar[title]" >
                        </div>
                        <div class="form-group mb-1">
                            <label for="exampleTextarea">{{__('Please enter arabic description')}}</label>
                            <textarea class="form-control" required name="ar[description]" id="exampleTextarea" rows="3">{{old('ar[description]')}}</textarea>
                        </div>
                    </div>
                    <div class="tab-pane " id="english">
                        <div class="form-group">
                            <label>{{__('Please enter english title')}}</label>
                            <input type="text" required value="{{old('en[title]')}}" class="form-control" name="en[title]" >
                        </div>
                        <div class="form-group mb-1">
                            <label for="exampleTextarea">{{__('Please enter english description')}}</label>
                            <textarea class="form-control" required name="en[description]" id="exampleTextarea" rows="3">{{old('en[description]')}}</textarea>
                        </div>
                    </div>
                    <div class="tab-pane " id="french">
                        <div class="form-group">
                            <label>{{__('Please enter french title')}}</label>
                            <input type="text" required value="{{old('fr[title]')}}" class="form-control" name="fr[title]" >
                        </div>
                        <div class="form-group mb-1">
                            <label for="exampleTextarea">{{__('Please enter french description')}}</label>
                            <textarea class="form-control" required name="fr[description]" id="exampleTextarea" rows="3">{{old('fr[description]')}}</textarea>
                        </div>
                    </div>
                    <!--end::Tab Pane-->

                </div>
                <div class="form-group row">
                    <label class="col-form-label text-left col-lg-12 col-sm-12">{{__('The Users')}}</label>
                    <div class="col-lg-4 col-md-9 col-sm-12">
                        <select class="form-control select2" id="kt_select2_3" multiple="multiple"
                                name="users[]">
                            <optgroup>
                                <option value="all">{{__('All')}}</option>
                                <option value="all-users">{{__('Users')}}</option>
                                <option value="all-agents">{{__('Agents')}}</option>

                            </optgroup>

                            <optgroup label="{{__('Select user')}}">
                                @if(count($users)>0)
                                    @foreach($users as $user)
                                <option value="{{$user->id}}">{{$user->name ? $user->name : ''}} - {{$user->phone}}</option>
                                    @endforeach
                                    @endif
                            </optgroup>
                            <optgroup label="{{__('Select agent')}}">
                                @if(count($agents)>0)
                                    @foreach($agents as $agent)
                                        <option value="{{$agent->id}}">{{$agent->name ? $agent->name : ''}} - {{$agent->phone}}</option>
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
                            {{__('Send')}}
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
            placeholder: "{{__('Select user')}}",
        });

    </script>

<script>
    document.getElementById("en").click();
    </script>
@endsection


