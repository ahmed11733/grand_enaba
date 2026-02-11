@extends('layouts.admin.app')

@section('title', __('Replacements'))

@section('breadcrumb')
    <li class="breadcrumb-item text-muted">
        <a href="javascript:" class="text-muted text-hover-primary">{{ __('Home') }}</a>
    </li>
@endsection

@section('extra-css')
    <style>
        .search-button {
            display: flex;
            align-items: center;
            top: 10px;
        }
    </style>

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
    <div class="card card-custom gutter-b">
        <div class="card-header flex-wrap py-3">
            <div class="card-title" style="width: 100%;">
                <form class="row" style="width: 100%;" id="search-form" method="get">
                    <div class="form-group col-sm-4 col-md-4 col-lg-4">
                        <label class="col-12 col-form-label">{{__('Start date')}} :</label>
                        <div class="col-12">
                            <div class="input-group date">
                                <input type="text" class="form-control" readonly="readonly" name="from"
{{--                                       value="{{old('from') ? old('from') : (isset($_GET['from']) ? date('m-d-Y', strtotime($_GET['from'])) : '')}}"--}}
                                       id="kt_datepicker_3"/>
                                <div class="input-group-append">
                    <span class="input-group-text">
                        <i class="la la-calendar"></i>
                    </span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="form-group col-sm-4 col-md-4 col-lg-4">
                        <label class="col-12 col-form-label">{{__('End date')}} :</label>
                        <div class="col-12">
                            <div class="input-group date">
                                <input type="text" class="form-control" readonly="readonly" name="to"
{{--                                       value="{{old('to') ? old('to') : (isset($_GET['to']) ? date('m-d-Y', strtotime($_GET['to'])) : '')}}"--}}
                                       id="kt_datepicker_3"/>
                                <div class="input-group-append">
                    <span class="input-group-text">
                        <i class="la la-calendar"></i>
                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-4 col-md-4 col-lg-4 search-button">
                        <button type="submit" id="kt_submit"
                                onclick="window.location='{{route('admin.replacements.index')}}?from={{old('from') ? old('from') : (isset($_GET['from']) ? date('m-d-Y', strtotime($_GET['from'])) : '')}}&to={{old('to') ? old('to') : (isset($_GET['to']) ? date('m-d-Y', strtotime($_GET['to'])) : '')}}'"
                                class="btn btn-primary font-weight-boldest btn-sm px-6 font-size-h4 ml-2 search-button">
                            {{__('Search')}}
                        </button>
                    </div>
                </form>
            </div>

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
    <script src="{{ URL::asset('admin_main/plugins/table/datatable/datatables.js') }}"></script>
    <script src="{{ URL::asset('admin_main/plugins/table/datatable/button-ext/dataTables.buttons.min.js') }}"></script>
    <script src="{{ URL::asset('admin_main/plugins/table/datatable/custom_miscellaneous.js') }}"></script>
    <!-- END PAGE LEVEL SCRIPTS -->
    {!! $dataTable->scripts() !!}
@endsection


