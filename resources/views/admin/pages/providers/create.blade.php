@extends('layouts.admin.app')

@section('title', __('admin.add-new'))

@section('breadcrumb')
    <li class="breadcrumb-item">
        <a href="{{ route('home') }}" class="text-muted">{{__('admin.home')}}</a>
    </li>
    <li class="breadcrumb-item">
        <a href="{{ route('users.index') }}" class="text-muted">{{__('admin.settings')}}</a>
    </li>
    <li class="breadcrumb-item">
        <a href="" class="text-muted">{{__('admin.add-new')}}</a>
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

        <form class="form" method="POST" id="form-builder" action="{{route('providers.store')}}"
              enctype="multipart/form-data">
            <!--begin::Body-->
            @csrf
            <div class="card-body">
                <div class="tab-content pt-3">
                    <!--begin::Tab Pane-->
                    <div class="tab-pane active" id="arabic">
                        <div class="form-group row">
                            <label class="col-xl-12 col-lg-12 col-form-label text-left">{{__('admin.add-image')}}</label>
                            <div class="col-lg-9 col-xl-6">
                                <div class="image-input  image-input-outline" id="kt_image_5"
                                     data-kt-image-input="true">
                                    <div class="image-input-wrapper"
                                         style="background-image: url('')"></div>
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

                        <div class="form-group row">
                            <label class="col-2 col-form-label">{{__('admin.name')}}:</label>
                            <div class="col-4">
                                <input type="text" required value="{{old('name')}}" class="form-control" name="name"
                                       placeholder="{{__('admin.name')}}">
                            </div>
                        </div>
                        <div class="form-group row">
                            <label class="col-2 col-form-label">{{__('admin.phone')}}:</label>
                            <div class="col-4">
                                <input type="tel" id="phone"  required value="{{old('phone')}}"
                                       class="form-control" name="phone"
                                       placeholder="{{__('admin.phone')}}">
                            </div>
                        </div>
                        <div class="form-group row">
                            <label class="col-2 col-form-label">{{__('admin.address_permenet')}}:</label>
                            <div class="col-4">
                                <input type="text" id="address"  required value="{{old('address')}}"
                                       class="form-control" name="address"
                                       placeholder="{{__('admin.address_permenet')}}">
                            </div>
                        </div>
                        <div class="form-group row">
                            <label class="col-2 col-form-label">{{__('admin.birth_date')}}:</label>
                            <div class="col-4">
                                <input type="text" id="birth_date"  required value="{{old('birth_date')}}"
                                       class="form-control" name="birth_date"
                                       placeholder="{{__('admin.birth_date')}}">
                                <p>{{__('admin.birthdate_info')}}</p>

                            </div>
                        </div>
                        <div class="form-group row">
                            <label class="col-2 col-form-label">{{__('admin.relative_phone')}}:</label>
                            <div class="col-4">
                                <input type="text" id="relative_phone"  required value="{{old('relative_phone')}}"
                                       class="form-control" name="relative_phone"
                                       placeholder="{{__('admin.relative_phone')}}">
                            </div>
                        </div>



                    </div>
                    <!--end::Tab Pane-->
                    <!--begin::Tab Pane-->
                    <!--end::Tab Pane-->
                    <div class="form-group row">
                        <label class="col-2 col-form-label">{{__('admin.category')}}</label>
                        <div class="col-4">
                            <label class="text-muted font-14">{{__('admin.category')}}</label>
                            <select class="form-control" id="category" onchange="services()" required name="category_id">
                                <option disabled selected >{{__('admin.choose-category')}}</option>
                                @foreach($categories as $category)
                                    <option value="{{$category->id}}"

                                    >{{$category->name}}</option>
                                @endforeach
                            </select>
                            @include('includes.alerts.error', ['input' => 'category_id'])
                        </div>

                    </div>
                    <div class="form-group row">
                        <label class="col-2 col-form-label">{{__('admin.services')}}</label>
                        <div class="col-4">
                            <label class="text-muted font-14">{{__('admin.services')}}</label>
                            <select class="form-control select2"  data-placeholder="{{__('admin.choose-a-service')}}"
                                    id="kt_select2_3" multiple="multiple"
                                    name="services[]" required>
                                {{--                    <option selected disabled >{{__('Select Action')}}</option>--}}
                                @foreach($services as $service)
                                    <option
                                        value="{{$service->id}}">{{$service->name}}</option>
                                @endforeach

                            </select>
                            @include('includes.alerts.error', ['input' => 'services'])
                        </div>

                    </div>
                    <div class="form-group row">
                        <label class="col-2 col-form-label">{{__('admin.password')}}:</label>
                        <div class="col-4">
                            <input type="password" required  class="form-control" name="password" value="{{old('password')}}"
                                   placeholder="{{__('admin.password')}}">
                        </div>
                    </div>
                    <div class="form-group row">
                        <label class="col-2 col-form-label">{{__('admin.password confirmation')}}:</label>
                        <div class="col-4">
                            <input type="password" required  value="{{old('password_confirmation')}}" class="form-control"
                                   name="password_confirmation"
                                   placeholder="{{__('admin.password confirmation')}}">
                        </div>
                    </div>
                    <div class="form-group row">
                        <label class="col-xl-12 col-lg-12 col-form-label text-left">{{__('admin.intro_video')}}</label>
                        <div class="col-lg-9 col-xl-6">
                            <div class="image-input  image-input-outline" id="kt_image_6"
                                 data-kt-image-input="true">
                                <div class="image-input-wrapper"
                                     style="background-image: url('')"></div>
                                <label
                                    class="btn btn-xs btn-icon btn-circle btn-white btn-hover-text-primary btn-shadow"
                                    data-action="change" data-toggle="tooltip" title=""
                                    data-original-title="{{__('admin.intro_video')}}">
                                    <i class="fa fa-pen icon-sm text-muted"></i>
                                    <input type="file" name="intro_video" />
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
                    <div class="form-group row">
                        <label class="col-xl-12 col-lg-12 col-form-label text-left">{{__('admin.image_id')}}</label>
                        <div class="col-lg-2 col-xl-2">
                            <div class="image-input  image-input-outline" id="kt_image_7"
                                 data-kt-image-input="true">
                                <div class="image-input-wrapper"
                                     style="background-image: url('')"></div>
                                <label
                                    class="btn btn-xs btn-icon btn-circle btn-white btn-hover-text-primary btn-shadow"
                                    data-action="change" data-toggle="tooltip" title=""
                                    data-original-title="{{__('admin.image_id')}}">
                                    <i class="fa fa-pen icon-sm text-muted"></i>
                                    <input type="file" name="image_front_id" accept=".png, .jpg, .jpeg"/>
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
                        <div class="col-lg-2 col-xl-2">
                            <div class="image-input  image-input-outline" id="kt_image_8"
                                 data-kt-image-input="true">
                                <div class="image-input-wrapper"
                                     style="background-image: url('')"></div>
                                <label
                                    class="btn btn-xs btn-icon btn-circle btn-white btn-hover-text-primary btn-shadow"
                                    data-action="change" data-toggle="tooltip" title=""
                                    data-original-title="{{__('admin.image_front_id')}}">
                                    <i class="fa fa-pen icon-sm text-muted"></i>
                                    <input type="file" name="image_back_id" accept=".png, .jpg, .jpeg"/>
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
                    <div class="form-group row">
                        <label class="col-xl-12 col-lg-12 col-form-label text-left">{{__('admin.image_accommodation')}}</label>
                        <div class="col-lg-2 col-xl-2">
                            <div class="image-input  image-input-outline" id="kt_image_9"
                                 data-kt-image-input="true">
                                <div class="image-input-wrapper"
                                     style="background-image: url('')"></div>
                                <label
                                    class="btn btn-xs btn-icon btn-circle btn-white btn-hover-text-primary btn-shadow"
                                    data-action="change" data-toggle="tooltip" title=""
                                    data-original-title="{{__('admin.add-image')}}">
                                    <i class="fa fa-pen icon-sm text-muted"></i>
                                    <input type="file" name="image_front_accommodation" accept=".png, .jpg, .jpeg"/>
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
                        <div class="col-lg-2 col-xl-2">
                            <div class="image-input  image-input-outline" id="kt_image_10"
                                 data-kt-image-input="true">
                                <div class="image-input-wrapper"
                                     style="background-image: url('')"></div>
                                <label
                                    class="btn btn-xs btn-icon btn-circle btn-white btn-hover-text-primary btn-shadow"
                                    data-action="change" data-toggle="tooltip" title=""
                                    data-original-title="{{__('admin.add-image')}}">
                                    <i class="fa fa-pen icon-sm text-muted"></i>
                                    <input type="file" name="image_back_accommodation" accept=".png, .jpg, .jpeg"/>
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
    <script src="/admin_main/js/pages/crud/forms/widgets/select2.js"></script>
    <script>
        function services() {
            let category = $('#category');
            let category_id=category.val();


            axios.get("{{route('services')}}?category_id="+category_id)
                .then(function (response) {
                    let servicesSelect =$('#kt_select2_3');
                    servicesSelect.empty();
                    let services = response.data;
                    $.each(services, function (index,service) {
                        var data = {
                            id: service.id,
                            text: service.name
                        };
                        // console.log(service,index);

                        var newOption = new Option(data.text, data.id, false, false);
                        $('#kt_select2_3').append(newOption).trigger('change');

                    })
                })
                .catch(function (error) {
                    // handle error
                    console.log(error);
                });
        }





    </script>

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
                center: {lat: 26.719517, lng: 29.2161655}
            });
            var MaekerPos = new google.maps.LatLng(0, 0);
            marker = new google.maps.Marker({
                position: MaekerPos,
                map: map
            });
            autocomplete.addListener('place_changed', function () {
                placeMarkerAndPanTo(autocomplete.getPlace().geometry.location, map);
                document.getElementById("userlat").value = autocomplete.getPlace().geometry.location.lat();
                document.getElementById("userlng").value = autocomplete.getPlace().geometry.location.lng();
            });
            map.addListener('click', function (e) {
                placeMarkerAndPanTo(e.latLng, map);
                document.getElementById("userlat").value = e.latLng.lat();
                document.getElementById("userlng").value = e.latLng.lng();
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


