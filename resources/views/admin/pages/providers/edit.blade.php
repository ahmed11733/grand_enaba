@extends('layouts.admin.app')

@section('title', __('admin.edit'))

@section('breadcrumb')
    <li class="breadcrumb-item">
        <a href="{{ route('home') }}" class="text-muted">{{__('admin.home')}}</a>
    </li>
    <li class="breadcrumb-item">
        <a href="{{ route('users.index') }}" class="text-muted">{{__('admin.settings')}}</a>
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
        @if ($errors->any())
            @foreach ($errors->all() as $error)
                <div class="alert alert-danger inverse alert-dismissible fade show" role="alert"><i class="icon-thumb-down"></i>

                    <p>{{ $error }}</p>
                    <button class="close" type="button" data-dismiss="alert" aria-label="Close" data-original-title="" title=""><span aria-hidden="true">×</span></button>

                </div>

            @endforeach
        @endif

        <form class="form" method="POST" id="form-builder" action="{{route('users.update',$user->id)}}"
              enctype="multipart/form-data">
            <!--begin::Body-->
            @csrf
            @method('patch')
            <div class="card-body">
                <div class="tab-content pt-3">
                    <!--begin::Tab Pane-->
                    <div class="tab-pane active" id="arabic">
                        <div class="form-group row">
                            <label class="col-2 col-form-label">{{__('admin.name')}}:</label>
                            <div class="col-4">
                                <input type="text" required value="{{$user->name}}" class="form-control" name="name"
                                       placeholder="{{__('admin.name')}}">
                            </div>
                        </div>
                        <div class="form-group row">
                            <label class="col-2 col-form-label">{{__('admin.email')}}:</label>
                            <div class="col-4">
                                <input type="email" required value="{{$user->email}}" class="form-control" name="email"
                                       placeholder="{{__('admin.email')}}">
                            </div>
                        </div>
                        <div class="form-group row">
                            <label class="col-2 col-form-label">{{__('admin.phone')}}:</label>
                            <div class="col-4">
                                <input type="tel" id="phone"  required value="{{$user->phone}}"
                                       class="form-control" name="phone"
                                       placeholder="{{__('admin.phone')}}">
                            </div>
                        </div>
{{--                        <div class="form-group row">--}}
{{--                            <label class="col-2 col-form-label">{{__('admin.password')}}:</label>--}}
{{--                            <div class="col-4">--}}
{{--                                <input type="password"   class="form-control" name="password"--}}
{{--                                       placeholder="{{__('admin.password')}}">--}}
{{--                            </div>--}}
{{--                        </div>--}}
{{--                        <div class="form-group row">--}}
{{--                            <label class="col-2 col-form-label">{{__('admin.password confirmation')}}:</label>--}}
{{--                            <div class="col-4">--}}
{{--                                <input type="password"   class="form-control"--}}
{{--                                       name="password_confirmation"--}}
{{--                                       placeholder="{{__('admin.password confirmation')}}">--}}
{{--                            </div>--}}
{{--                        </div>--}}
                        <div class="form-group">
                            <input type="hidden" class="form-control" name="longitude"  value="{{$user->longitude}}" id="userlat"
                                   placeholder="Enter lat ">
                        </div>
                        <div class="form-group">
                            <input type="hidden" class="form-control" name="latitude" value="{{$user->latitude}}" id="userlng"
                                   placeholder="Enter long">
                        </div>

                        <div class="form-group row">
                            <div class="col">
                                <div class="form-group">
                                    <div id="userlocation" style="width:100%;height:350px"></div>
                                </div>
                            </div>
                        </div>
                        <div class="form-group row">
                            <label class="col-2 col-form-label">{{__('admin.search-for-address')}}:</label>
                            <div class="col-4">

                                <label for="autocomplete">{{__('admin.search-for-address')}}</label>
                                <input type="text" name="address" {{$user->address}} class="form-control" id="autocomplete"
                                       placeholder="{{__('admin.search-for-address')}}">
                            </div>
                        </div>


                    </div>
                    <!--end::Tab Pane-->
                    <!--begin::Tab Pane-->
                    <!--end::Tab Pane-->
                    <div class="form-group row">
                        <label class="col-xl-12 col-lg-12 col-form-label text-left">{{__('admin.add-image')}}</label>
                        <div class="col-lg-9 col-xl-6">
                            <div class="image-input  image-input-outline" id="kt_image_5"
                                 data-kt-image-input="true">
                                <div class="image-input-wrapper"
                                     style="background-image: url({{$user->image}})"></div>
                                <label
                                    class="btn btn-xs btn-icon btn-circle btn-white btn-hover-text-primary btn-shadow"
                                    data-action="change" data-toggle="tooltip" title=""
                                    data-original-title="{{__('admin.add-image')}}">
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
    <script src="/admin_main/plugins/custom/ckeditor/ckeditor-classic.bundle.js?v=7.0.5"></script>
    <!--end::Page Vendors-->
    <!--begin::Page Scripts(used by this page)-->
    <script src="/admin_main/js/pages/crud/forms/editors/ckeditor-classic.js?v=7.0.5"></script>
    <script>

        var KTCkeditorDocument = function () {
            // Private functions
            var editor1 = function () {
                DecoupledEditor
                    .create(document.querySelector('#kt-ckeditor-1'))

                    .catch(error => {
                        console.error(error);
                    });
            };

            var editor2 = function () {
                DecoupledEditor
                    .create(document.querySelector('#kt-ckeditor-2'))

                    .catch(error => {
                        console.error(error);
                    });
            }

            return {
                // public functions
                init: function () {
                    editor1();
                    editor2();
                }
            };
        }();

        // Initialization
        jQuery(document).ready(function () {
            KTCkeditorDocument.init();
        });

    </script>
    <script>
        var marker = null;
        var placeSearch, autocomplete;
        function initMap() {
            autocomplete =
                new google.maps.places.Autocomplete((document.getElementById('autocomplete')),
                    {types: ['geocode']});
            var map = new google.maps.Map(document.getElementById('userlocation'), {
                zoom: 7,
                center: {lat: {{$user->latitude??0}}, lng: {{$user->longitude??0}} }
            });
            var MaekerPos = new google.maps.LatLng({{$user->latitude??0}} , {{$user->longitude??0}});
            marker = new google.maps.Marker({
                position: MaekerPos,
                map: map
            });
            autocomplete.addListener('place_changed', function(){
                placeMarkerAndPanTo(autocomplete.getPlace().geometry.location, map);
                document.getElementById("userlat").value=autocomplete.getPlace().geometry.location.lat();
                document.getElementById("userlng").value=autocomplete.getPlace().geometry.location.lng();
            });
            map.addListener('click', function(e) {
                placeMarkerAndPanTo(e.latLng, map);
                document.getElementById("userlat").value=e.latLng.lat();
                document.getElementById("userlng").value=e.latLng.lng();
            });
        }
        function placeMarkerAndPanTo(latLng, map) {
            map.setZoom(9);
            marker.setPosition(latLng);
            map.panTo(latLng);
        }
    </script>
    <script async defer
            src="https://maps.googleapis.com/maps/api/js?key=AIzaSyC3v87eZbr5W2fye6oMJJtkLX9iQ-Po0pk&libraries=places&callback=initMap">
    </script>
@endsection


