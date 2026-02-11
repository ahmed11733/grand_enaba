@extends('layouts.admin.app')

@section('title', __('Edit'))

@section('breadcrumb')
    <li class="breadcrumb-item">
        <a href="{{ route('admin.home') }}" class="text-muted">{{ __('Home') }}</a>
    </li>
    <li class="breadcrumb-item">
        <a href="{{ route('admin.settings.index', $type) }}" class="text-muted">{{ __('Settings') }}</a>
    </li>
    <li class="breadcrumb-item">
        <a href="" class="text-muted">{{ __(array_search($type, \App\Helpers\Constant::SETTING_KEYS)) }}</a>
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
                    <a class="nav-link" data-toggle="tab" id="en" href="#french">{{ __('French') }}</a>
                </li>
            </ul>
        </div>
        <!--end::Header-->
        <!--begin::Form-->
        <form class="form" method="POST" id="form-builder" action="{{ route('admin.settings.update', $setting->id) }}"
              enctype="multipart/form-data">
            <!--begin::Body-->
            @csrf
            <div class="card-body">
                <div class="tab-content pt-3">
                    <!--begin::Tab Pane-->

                    <div class="tab-pane active" id="arabic">
                            <label class="col-2 col-form-label">{{ __('Arabic content') }} :</label>
                        <div class="col-12" >
                            <textarea name="ar[content]" class="form-control form-control-solid" rows="3" id="kt-ckeditor-1"> {{ $setting->getTranslation('ar')->content }}</textarea>

                        </div>
                    </div>


                    <div class="tab-pane" id="english">
                        <label class="col-2 col-form-label">{{ __('English content') }} :</label>
                        <div class="col-12">
                            <textarea name="en[content]" class="form-control form-control-solid" rows="3" id="kt-ckeditor-2"> {{ $setting->getTranslation('en')->content }}</textarea>

                        </div>
                    </div>

                    <div class="tab-pane" id="french">
                        <label class="col-2 col-form-label">{{ __('French content') }} :</label>
                        <div class="col-12">
                            <textarea name="fr[content]" class="form-control form-control-solid" rows="3" id="kt-ckeditor-3">Test</textarea>

                        </div>
                    </div>


                </div>
            </div>
            <div class="card-footer">
                <div class="row">
                    <div class="col-lg-9">

                        <button type="submit" id="kt_submit"
                                class="btn btn-primary font-weight-boldest btn-sm px-6 font-size-h4 ml-2">
                            {{ __('Update') }}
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
        var KTCkeditorDocument = function() {
            // Private functions
            var editor1 = function() {
                DecoupledEditor
                    .create(document.querySelector('#kt-ckeditor-1'))

                    .catch(error => {
                        console.error(error);
                    });
            };

            var editor2 = function() {
                DecoupledEditor
                    .create(document.querySelector('#kt-ckeditor-2'))

                    .catch(error => {
                        console.error(error);
                    });
            }

            var editor3 = function() {
                DecoupledEditor
                    .create(document.querySelector('#kt-ckeditor-3'))

                    .catch(error => {
                        console.error(error);
                    });
            }

            return {
                // public functions
                init: function() {
                    editor1();
                    editor2();
                    editor3();
                }
            };
        }();

        // Initialization
        jQuery(document).ready(function() {
            KTCkeditorDocument.init();
        });
    </script>

    <script>
        document.getElementById("ar").click();
    </script>
@endsection
