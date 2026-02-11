@extends('layouts.admin.app')

@section('title', __('Agents Requests'))


@section('extra-css')
    <link rel="stylesheet" type="text/css" href="{{ asset('admin_main/plugins/table/datatable/datatables.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('admin_main/plugins/table/datatable/custom_dt_html5.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('admin_main/plugins/table/datatable/dt-global_style.css') }}">@endsection

@section('content')
    <div class="card-header flex-wrap py-3">
        <div class="card-title">
            <h3 class="card-label">{{ __('Agents Requests') }}
        </div>
    </div>
    <div class="card card-custom gutter-b">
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
@endsection
