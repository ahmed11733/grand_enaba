@extends('layouts.admin.app')

@section('title', __('Home'))

@section('breadcrumb')
    <li class="breadcrumb-item text-muted">
        <a href="javascript:" class="text-muted text-hover-primary">{{__('Home')}}</a>
    </li>
@endsection

@section('content')
    <div class="card card-custom gutter-b">
        <div class="card-header flex-wrap py-3">
            <div class="card-title">
                <h3 class="card-label">
                </h3>
            </div>
        </div>
        <div class="card-body">
            <!--begin: Datatable-->
            <table class="table table-bordered " id="kt_datatable2">
                <thead>
                <tr>
                    <th>{{__('Content')}}</th>
                    <th>{{__('Actions')}}</th>
                </tr>
                </thead>
                <tbody>

                <tr>
                    <td>{!! $setting->content !!}</td>
                    <td nowrap="nowrap">
                        <a href="{{route('admin.settings.edit',['id'=>$setting->id,'type'=>$type])}}" class="btn btn-lg btn-clean btn-icon" title="{{__('admin.edit')}}">
                            <i class="la la-edit"></i>
                        </a>

                    </td>
                </tr>

                </tbody>
            </table>
            <!--end: Datatable-->
        </div>
    </div>

@endsection

@section('third_party_scripts')

@endsection

