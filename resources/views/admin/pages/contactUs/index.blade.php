@extends('layouts.admin.app')

@section('title', __('Home'))

@section('breadcrumb')
    <li class="breadcrumb-item text-muted">
        <a href="javascript:" class="text-muted text-hover-primary">{{ __('Home') }}</a>
    </li>
@endsection

@section('extra-css')
    <link rel="stylesheet" type="text/css" href="{{ asset('admin_main/plugins/table/datatable/datatables.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('admin_main/plugins/table/datatable/custom_dt_html5.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('admin_main/plugins/table/datatable/dt-global_style.css') }}">@endsection

@section('content')
    <div class="card card-custom gutter-b">
        <div class="card-header flex-wrap py-3">
            <div class="card-title">
                @if(request()->type == \App\Helpers\Constant::CONTACT_TYPE['Contact us'])
                <h3 class="card-label">{{ __('Contact us') }}
                @else
                        <h3 class="card-label">{{ __('Suggestions and complaints') }}
                @endif
            </div>
        </div>
        <div class="card-body">
            <!--begin: Datatable-->
            <div class="table-responsive mb-4 mt-4" style="padding:15px">
                {!! $dataTable->table(['class' => 'table']) !!}
            </div>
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
