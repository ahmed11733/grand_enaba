@extends('layouts.admin.app')

@section('title', __('admin.home'))

@section('breadcrumb')
    <li class="breadcrumb-item text-muted">
        <a href="javascript:" class="text-muted text-hover-primary">{{__('admin.home')}}</a>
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
@endsection

@section('content')
    <div class="card card-custom gutter-b">
        <div class="card-header flex-wrap py-3">
            <div class="card-title" style="width: 100%;">
                <form class="row" style="width: 100%;" id="search-form" method="get">
                    <div class="form-group col-sm-4 col-md-4 col-lg-4">
                        <label class="col-12 col-form-label">{{__('admin.start_date')}} :</label>
                        <div class="col-12">
                            <div class="input-group date">
                                <input type="text" class="form-control" readonly="readonly" name="from"
                                       value="{{old('from')}}" id="kt_datepicker_3"/>
                                <div class="input-group-append">
															<span class="input-group-text">
																<i class="la la-calendar"></i>
															</span>
                                </div>
                            </div>

                        </div>
                    </div>

                    <div class="form-group col-sm-4 col-md-4 col-lg-4">
                        <label class="col-12 col-form-label">{{__('admin.end_date')}} :</label>
                        <div class="col-12">
                            <div class="input-group date">
                                <input type="text" class="form-control" readonly="readonly" name="to"
                                       value="{{old('to')}}" id="kt_datepicker_3"/>
                                <div class="input-group-append">
                                    <span class="input-group-text">
                                        <i class="la la-calendar"></i>
                                    </span>
                                </div>
                            </div>

                        </div>
                    </div>
                    <div class="col-sm-4 col-md-4 col-lg-4 search-button">

                        <button type="submit" id="kt_submit" onclick="window.location='{{route('all-orders.index')}}'"
                                class="btn btn-primary font-weight-boldest btn-sm px-6 font-size-h4 ml-2 search-button">
                            {{__('admin.search')}}
                        </button>
                    </div>

                </form>
                <form action="{{route('all-orders.download')}}" method="get">
                    <input type="hidden" name="from" value="{{request()->from}}">
                    <input type="hidden" name="to" value="{{request()->to}}">
                    <button type="submit" id="kt_submit"
                            class="btn btn-primary font-weight-boldest btn-lg px-6 font-size-h4 ml-2 search-button">
                        {{__('admin.download')}}
                    </button>
                </form>

            </div>

        </div>
        <div class="card-body">
            <!--begin: Datatable-->
            <table class="table table-separate table-head-custom table-checkable" id="kt_datatable1">
                <thead>
                <tr>
                    <th>{{__('admin.identifier')}}</th>
                    <th>{{__('admin.order_type')}}</th>
                    <th>{{__('admin.order_number')}}</th>
                    <th>{{__('admin.user_name')}}</th>
                    <th>{{__('admin.provider_name')}}</th>
                    <th>{{__('admin.address')}}</th>
                    <th>{{__('admin.status')}}</th>
                    <th>{{__('admin.total')}}</th>
                    <th>{{__('admin.collected_money_flag')}}</th>

                    <th>{{__('admin.user_collected_money')}}</th>
                    <th>{{__('admin.delivery_cost')}}</th>
                    <th>{{__('admin.ordered_at')}}</th>
                    <th>{{__('admin.created_at')}}</th>
                    <th>{{__('admin.actions')}}</th>
                </tr>

                </thead>
                <tbody>
                @if(count($orders)>0)
                    @foreach($orders as $order)
                        <tr>
                            <td>{{$order->id}}</td>
                            <td>{{__('admin.'.$order->order_type)}}</td>

                            <td>{{$order->order_number}}</td>
                            <td><a href="{{route('users.show',$order->user->id)}}">{{$order->user->name}}</a></td>
                            <td>
                                @if($order->provider)
                                    <a href="{{route('providers.show',$order->provider->id)}}">{{$order->provider->name}}</a>
                                @else
                                    {{__('admin.not-accepted-yet')}}
                                @endif
                            </td>
                            <td>{{$order->address->address}}</td>

                            <td>{{__('admin.'.$order->status->status)}}</td>
                            <td>{{$order->total}}</td>
                            <td>
                                @if($order->collected_money_flag==1)
                                    {{__('admin.approved_by_user')}}
                                @else
                                    {{__('admin.not_approved_by_user')}}

                                @endif
                            </td>
                            <td>{{$order->user_collected_money}}</td>

                            <td>{{$order->delivery_cost}}</td>
                            <td>{{$order->ordered_at}}</td>
                            <td>{{$order->created_at}}</td>

                            <td nowrap="nowrap">
                                @can('edit_orders')

                                    <a href="{{route('all-orders.show',$order->id)}}"
                                       class="btn btn-lg btn-clean btn-icon"
                                       title="{{__('admin.show')}}">
                                        <i class="la la-info"></i>
                                    </a>
                                @endcan

                                @can('print_orders')

                                    <a href="{{route('all-orders.invoice',$order->id)}}"
                                       class="btn btn-lg btn-clean btn-icon"
                                       title="{{__('admin.order-invoice')}}">
                                        <i class="la la-file-invoice"></i>
                                    </a>
                                @endcan
                                @can('delete_orders')

                                    <button id="delete" title="{{__('Delete')}}" class="btn btn-lg btn-clean btn-icon"
                                            onclick="
                                                event.preventDefault();
                                                if (confirm('{{__('Are you sure? It will delete the data permanently')}}')) {
                                                document.getElementById('destroy{{ $order->id }}').submit()
                                                }
                                                ">
                                        <i class="la la-trash"></i>
                                        <form id="destroy{{ $order->id }}" class="d-none"
                                              action="{{ route('all-orders.destroy', $order->id) }}" method="POST">
                                            @csrf
                                            @method('delete')
                                        </form>
                                    </button>
                                @endcan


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
    <script>
        "use strict";
        var KTDatatablesBasicScrollable = function () {

            var initTable1 = function () {
                var table = $('#kt_datatable1');

                // begin first table
                table.DataTable(
                    {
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
                        scrollX: '100px',
                        scrollCollapse: true,
                        // columnDefs: [
                        //     {
                        //         targets: 8,
                        //         width: '75px',
                        //         render: function(data, type, full, meta) {
                        //             var status = {
                        //                 1: {
                        //                     'title': 'Pending',
                        //                     'class': 'label-light-primary'
                        //                 },
                        //                 2: {
                        //                     'title': 'Delivered',
                        //                     'class': ' label-light-danger'
                        //                 },
                        //                 3: {
                        //                     'title': 'Canceled',
                        //                     'class': ' label-light-primary'
                        //                 },
                        //                 4: {
                        //                     'title': 'Success',
                        //                     'class': ' label-light-success'
                        //                 },
                        //                 5: {
                        //                     'title': 'Info',
                        //                     'class': ' label-light-info'
                        //                 },
                        //                 6: {
                        //                     'title': 'Danger',
                        //                     'class': ' label-light-danger'
                        //                 },
                        //                 7: {
                        //                     'title': 'Warning',
                        //                     'class': ' label-light-warning'
                        //                 },
                        //             };
                        //             if (typeof status[data] === 'undefined') {
                        //                 return data;
                        //             }
                        //             return '<span class="label label-lg font-weight-bold' + status[data].class + ' label-inline">' + status[data].title + '</span>';
                        //         },
                        //     },
                        //     {
                        //         targets: 9,
                        //         width: '75px',
                        //         render: function(data, type, full, meta) {
                        //             var status = {
                        //                 1: {
                        //                     'title': 'Online',
                        //                     'state': 'danger'
                        //                 },
                        //                 2: {
                        //                     'title': 'Retail',
                        //                     'state': 'primary'
                        //                 },
                        //                 3: {
                        //                     'title': 'Direct',
                        //                     'state': 'success'
                        //                 },
                        //             };
                        //             if (typeof status[data] === 'undefined') {
                        //                 return data;
                        //             }
                        //             return '<span class="label label-' + status[data].state + ' label-dot mr-2"></span>' +
                        //                 '<span class="font-weight-bold text-' + status[data].state + '">' + status[data].title + '</span>';
                        //         },
                        //     },
                        // ],
                    }
                );
            };


            return {

                //main function to initiate the module
                init: function () {
                    initTable1();
                },

            };

        }();

        jQuery(document).ready(function () {
            KTDatatablesBasicScrollable.init();
        });

    </script>
    <script>
        function openModalDelete(company_id) {
            $('.action_form').attr('action', '{{route('all-orders.destroy', '')}}' + '/' + company_id);
            $('#deleteModal').modal('show');
        }
    </script>
    <script>
        $('#kt_datepicker_3, #kt_datepicker_3_validate').datepicker({
            rtl: KTUtil.isRTL(),
            todayBtn: "linked",
            clearBtn: true,
            todayHighlight: true,
            format: "yyyy-mm-dd",

        });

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
        @method('delete')
    @endslot
    @slot('modalContent')
        <div class="text-center">
                <span class="text-danger font-16">
                    {{__('Are you sure you want to run this action?')}}
                </span>
        </div>
    @endslot
@endcomponent

