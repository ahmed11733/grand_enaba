@extends('layouts.admin.app')

@section('title', __('Admins'))


@section('extra-css')
    <link rel="stylesheet" type="text/css" href="{{ asset('admin_main/plugins/table/datatable/datatables.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('admin_main/plugins/table/datatable/custom_dt_html5.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('admin_main/plugins/table/datatable/dt-global_style.css') }}">
@endsection

@section('content')
    @if(session()->has('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if(session()->has('danger'))
        <div class="alert alert-danger">
            {{ session('danger') }}
        </div>
    @endif
    <div class="card card-custom gutter-b">
        <div class="card-header flex-wrap py-3">
            <div class="card-title">
                <h3 class="card-label">{{ __('Admins') }}
            </div>
{{--            @can('create_admins')--}}
                <div class="card-toolbar">
                    <a href="{{ route('admin.admins.create') }}" class="btn btn-primary font-weight-bolder">
                        <span class="svg-icon svg-icon-md">
                            <!--begin::Svg Icon | path:assets/media/svg/icons/Design/Flatten.svg-->
                            <svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px"
                                height="24px" viewBox="0 0 24 24" version="1.1">
                                <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                    <rect x="0" y="0" width="24" height="24"></rect>
                                    <circle fill="#000000" cx="9" cy="15" r="6"></circle>
                                    <path
                                        d="M8.8012943,7.00241953 C9.83837775,5.20768121 11.7781543,4 14,4 C17.3137085,4 20,6.6862915 20,10 C20,12.2218457 18.7923188,14.1616223 16.9975805,15.1987057 C16.9991904,15.1326658 17,15.0664274 17,15 C17,10.581722 13.418278,7 9,7 C8.93357256,7 8.86733422,7.00080962 8.8012943,7.00241953 Z"
                                        fill="#000000" opacity="0.3"></path>
                                </g>
                            </svg>
                            <!--end::Svg Icon-->
                        </span>{{ __('Add admin') }}</a>
                    <!--end::Button-->
                </div>
{{--            @endcan--}}
        </div>
        <div class="card-body">
            <!--begin: Datatable-->
            <div class="table-responsive mb-4 mt-4" style="padding:15px">
                {!! $dataTable->table(['class' => 'table']) !!}
            </div>
            <!--end: Datatable-->
        </div>
    </div>

@endsection


@section('third_party_scripts')
    <!-- datatable scripts -->

    <!-- datatable scripts -->
    <script src="{{ URL::asset('admin_main/plugins/table/datatable/datatables.js') }}"></script>
    <script src="{{ URL::asset('admin_main/plugins/table/datatable/button-ext/dataTables.buttons.min.js') }}"></script>
    <script src="{{ URL::asset('admin_main/plugins/table/datatable/custom_miscellaneous.js') }}"></script>
    <!-- END PAGE LEVEL SCRIPTS -->
    {!! $dataTable->scripts() !!}

    <script>
        {{--$(document).ready(function() {--}}
        {{--    var table = $('.table').DataTable();--}}

        {{--    // Modify the language options of the existing DataTable instance--}}
        {{--    table.language({--}}
        {{--        "sProcessing": "{{__('Loading')}}...",--}}
        {{--        "sLengthMenu": "{{_('Show')}} _MENU {{__('Entries')}}",--}}
        {{--        "sZeroRecords": "{{__('No entries')}}",--}}
        {{--        "sInfo": "إظهار START إلى END من أصل TOTAL مدخل",--}}
        {{--        "sInfoEmpty": "يعرض 0 إلى 0 من أصل 0 سجل",--}}
        {{--        "sInfoFiltered": "(منتقاة من مجموع MAX مُدخل)",--}}
        {{--        "sInfoPostFix": "",--}}
        {{--        "sSearch": "{{__('Search')}}:",--}}
        {{--        "sUrl": "",--}}
        {{--        "oPaginate": {--}}
        {{--            "sFirst": "{{__('First')}}",--}}
        {{--            "sPrevious": "{{__('Previous')}}",--}}
        {{--            "sNext": "{{__('Next')}}",--}}
        {{--            "sLast": "{{__('Last')}}"--}}
        {{--        }--}}
        {{--    }).draw();--}}
        {{--});--}}
    </script>






@endsection
