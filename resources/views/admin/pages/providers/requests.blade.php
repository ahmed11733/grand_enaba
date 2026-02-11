@extends('layouts.admin.app')

@section('title', __('admin.home'))

@section('breadcrumb')
{{--    <li class="breadcrumb-item text-muted">--}}
{{--        <a href="javascript:" class="text-muted text-hover-primary">{{__('admin.home')}}</a>--}}
{{--    </li>--}}
@endsection

@section('content')
    <div class="card card-custom gutter-b">
        <div class="card-header flex-wrap py-3">
            <div class="card-title">
                <h3 class="card-label">{{__('admin.providers')}}
            </div>
        </div>
        <div class="card-body">
            <!--begin: Datatable-->
            <table class="table table-bordered " id="kt_datatable2">
                <thead>
                <tr>
                    <th>{{__('admin.identifier')}}</th>
                    <th>{{__('admin.image')}}</th>
                    <th>{{__('admin.name')}}</th>
                    <th>{{__('admin.phone')}}</th>
                    <th>{{__('admin.wallet')}}</th>
                    <th>{{__('admin.birth_date')}}</th>
                    <th>{{__('admin.address')}}</th>
                    <th>{{__('admin.rate')}}</th>
                    <th>{{__('admin.approve')}}</th>
                    <th>{{__('admin.created_at')}}</th>
                    <th>{{__('admin.actions')}}</th>
                </tr>
                </thead>
                <tbody>
                @if(count($providers)>0)
                    @foreach($providers as $provider)
                <tr>
                    <td>{{$provider->id}}</td>
                    <td><img src="{{$provider->image}}" height="150px" width="150px"></td>
                    <td>{{$provider->name}}</td>
                    <td>{{$provider->phone}}</td>
                    <td>{{$provider->wallet}}</td>
                    <td>{{$provider->birth_date}}</td>
                    <td>{{$provider->address}}</td>
                    <td>
                        <div style="display: flex;">
                        @for($i=0; $i<$provider->average_rate; $i++)
                            <span class="fa fa-star"></span>
                        @endfor
                        @if($provider->average_rate<5)
                            @for($i=0; $i<(5-$provider->average_rate); $i++)
                                <span class="far fa-star "></span>

                            @endfor
                        @endif
                        </div>


                    </td>
                    <td>
                        <span class="switch switch-outline switch-icon switch-warning">
                            <label>
                                <input type="checkbox" onchange="return window.location.href = '{{route('providers.approve',$provider->id)}}'" name="select"  />
                                <span></span>
                            </label>
                        </span>
                    </td>

                    <td>{{$provider->created_at}}</td>

                    <td nowrap="nowrap">
                        <a href="#" class="btn btn-lg btn-clean btn-icon" data-toggle="modal" title="{{__('admin.services')}}" data-target="#services-{{$provider->id}}">
                            <i class="fa fa-hammer"></i>
                        </a>


                        <button id="delete" title="{{__('Delete')}}" class="btn btn-lg btn-clean btn-icon" onclick="
                            event.preventDefault();
                            if (confirm('{{__('Are you sure? It will delete the data permanently')}}')) {
                            document.getElementById('destroy{{ $provider->id }}').submit()
                            }
                            ">
                            <i class="la la-trash"></i>
                            <form id="destroy{{ $provider->id }}" class="d-none" action="{{ route('providers.destroy', $provider->id) }}" method="POST">
                                @csrf
                                @method('delete')
                            </form>
                        </button>

                    </td>
                </tr>
                    @endforeach
                    @endif
                </tbody>
            </table>
            <!--end: Datatable-->
        </div>
    </div>

@endsection

@section('third_party_scripts')
    @include('vendor.alerts.message')

    <script>
    "use strict";
    var KTDatatablesBasicScrollable = function() {

        var initTable1 = function() {
            var table = $('#kt_datatable2');

            // begin first table
            table.DataTable({
                "language": {
                    "sProcessing": "{{__('admin.loading')}}...",
                    "sLengthMenu": "{{__('admin.show')}} _MENU_ {{__('admin.entries')}}",
                    "sZeroRecords": "{{__('admin.no-entries')}}",
                    "sInfo": "إظهار _START_ إلى _END_ من أصل _TOTAL_ مدخل",
                    "sInfoEmpty": "يعرض 0 إلى 0 من أصل 0 سجل",
                    "sInfoFiltered": "(منتقاة من مجموع _MAX_ مُدخل)",
                    "sInfoPostFix": "",
                    "sSearch": "{{__('admin.search')}}:",
                    "sUrl": "",
                    "oPaginate": {
                        "sFirst": "{{__('admin.first')}}",
                        "sPrevious": "{{__('admin.previous')}}",
                        "sNext": "{{__('admin.next')}}",
                        "sLast": "{{__('admin.last')}}"
                    }
                },

                scrollY: '100vh',
                scrollX: true,
                scrollCollapse: true,
            });
        };


        return {

            //main function to initiate the module
            init: function() {
                initTable1();
            },

        };

    }();

    jQuery(document).ready(function() {
        KTDatatablesBasicScrollable.init();
    });

</script>
<script>
    function openModalDelete(company_id) {
        $('.action_form').attr('action', '{{route('providers.destroy', '')}}' + '/' + company_id);
        $('#deleteModal').modal('show');
    }
</script>
@endsection

@component('includes.modal')
    @slot('modalID')
        deleteModal
    @endslot
    @slot('modalTitle')
        {{__('Delete')}}
    @endslot
    @slot('modalMethodPutOrDelete')
        @method('post')
    @endslot
    @slot('modalContent')
        <div class="text-center">
                <span class="text-danger font-16">
                    {{__('Are you sure you want to run this action?')}}
                </span>
        </div>
    @endslot
@endcomponent
@foreach($providers as $provider)
@component('includes.modal')
    @slot('modalID')
        services-{{$provider->id}}
    @endslot
    @slot('modalTitle')
        {{__('admin.services')}}
    @endslot
    @slot('modalRoute')
        {{route('providers.services.update')}}
    @endslot
    @slot('modalButtonName')
       {{__('admin.approve')}}
    @endslot
    @slot('modalContent')
        <div class="row">
            <div class="col-xl-3 col-md-6">
            </div>
            <div class="col-xl-6 col-md-6">
                <!--begin::Stats Widget 30-->
                <div class="card card-custom  card-stretch gutter-b" style="background: #00000017;">
                    <!--begin::Body-->
                    <div class="card-body" style="text-align: center;">
                    <span class="svg-icon  svg-icon-6x svg-icon-warning">
<!--begin::Svg Icon | path:C:\wamp64\www\keenthemes\themes\metronic\theme\html\demo1\dist/../src/media/svg/icons\Tools\Roller.svg-->
                        <svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
                            <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                <rect x="0" y="0" width="24" height="24"/>
                                <rect fill="#000000" x="3" y="2" width="15" height="5" rx="1"/>
                                <rect fill="#000000" x="9" y="12" width="4" height="10" rx="1"/>
                                <path d="M12,12 L10,12 L10,11 C10,9.8954305 10.8954305,9 12,9 L19,9 L19,5.5 L18,5.5 L18,3.5 L19,3.5 C20.1045695,3.5 21,4.3954305 21,5.5 L21,9 C21,10.1045695 20.1045695,11 19,11 L12,11 L12,12 Z" fill="#000000" fill-rule="nonzero" opacity="0.3"/>
                            </g>
                        </svg>
                    </span>
                        <span class="card-title font-weight-bolder text-dark font-size-h2 mb-0 mt-6 d-block">{{$provider->category->name}} </span>
                           <span class="card-title font-weight-bolder text-dark font-size-h2 mb-0 mt-6 d-block">
                            @foreach($provider->services as $key=> $service){{$service->name}}@if($key!=count($provider->services)-1)- @endif @endforeach
                           </span>

                    </div>
                    <!--end::Body-->
                </div>
                <!--end::Stats Widget 30-->
            </div>
            <div class="col-xl-3 col-md-6">
            </div>
        </div>
    @endslot
@endcomponent
@endforeach


