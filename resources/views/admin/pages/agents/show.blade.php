@extends('layouts.admin.app')

@section('title', __('Agents'))

@section('breadcrumb')
    <li class="breadcrumb-item text-muted">
        <a href="javascript:" class="text-muted text-hover-primary">{{ __('Home') }}</a>
    </li>
@endsection

@section('content')

    <div class="d-flex flex-column-fluid">
        <!--begin::Container-->
        <div class="container">
            <!--begin::Card-->
            <div class="card card-custom gutter-b">
                <div class="card-body">
                    <div class="d-flex">
                        <!--begin::Pic-->
                        <div class="flex-shrink-0 mr-7">
                            <div class="symbol symbol-50 symbol-lg-120">
                                <img alt="Pic" src="{{ $user->image() ? $user->image()  : '/admin_main/media/images/login-logo.png'   }}" />
                            </div>
                        </div>
                        <!--end::Pic-->
                        <!--begin: Info-->
                        <div class="flex-grow-1">
                            <!--begin::Title-->
                            <div class="d-flex align-items-center justify-content-between flex-wrap">
                                <!--begin::User-->
                                <div class="mr-3">
                                    <div class="d-flex align-items-center mr-3">
                                        <!--begin::Name-->
                                        <a href="#"
                                            class="d-flex align-items-center text-dark text-hover-primary font-size-h5 font-weight-bold mr-3">
                                            {{ $user->name }}
                                        </a>
                                        <!--end::Name-->
                                        <span
                                            class="label label-light-success label-inline font-weight-bolder mr-1">{{ __('Agent') }}</span>
                                    </div>
                                    <!--begin::Contacts-->
                                    <div class="d-flex flex-wrap my-2">
                                        <a href="#"
                                            class="text-muted text-hover-primary font-weight-bold mr-lg-8 mr-5 mb-lg-0 mb-2">
                                            <span class="svg-icon svg-icon-md svg-icon-gray-500 mr-1">
                                                <!--begin::Svg Icon | path:assets/media/svg/icons/Communication/Mail-notification.svg-->
                                                <svg xmlns="http://www.w3.org/2000/svg"
                                                    xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px"
                                                    viewBox="0 0 24 24" version="1.1">
                                                    <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                                        <rect x="0" y="0" width="24" height="24" />
                                                        <path
                                                            d="M21,12.0829584 C20.6747915,12.0283988 20.3407122,12 20,12 C16.6862915,12 14,14.6862915 14,18 C14,18.3407122 14.0283988,18.6747915 14.0829584,19 L5,19 C3.8954305,19 3,18.1045695 3,17 L3,8 C3,6.8954305 3.8954305,6 5,6 L19,6 C20.1045695,6 21,6.8954305 21,8 L21,12.0829584 Z M18.1444251,7.83964668 L12,11.1481833 L5.85557487,7.83964668 C5.4908718,7.6432681 5.03602525,7.77972206 4.83964668,8.14442513 C4.6432681,8.5091282 4.77972206,8.96397475 5.14442513,9.16035332 L11.6444251,12.6603533 C11.8664074,12.7798822 12.1335926,12.7798822 12.3555749,12.6603533 L18.8555749,9.16035332 C19.2202779,8.96397475 19.3567319,8.5091282 19.1603533,8.14442513 C18.9639747,7.77972206 18.5091282,7.6432681 18.1444251,7.83964668 Z"
                                                            fill="#000000" />
                                                        <circle fill="#000000" opacity="0.3" cx="19.5" cy="17.5"
                                                            r="2.5" />
                                                    </g>
                                                </svg>
                                                <!--end::Svg Icon-->
                                            </span>{{ $user->email }}</a>
                                    </div>
                                    <div class="d-flex flex-wrap my-2">
                                        <a href="#"
                                            class="text-muted text-hover-primary font-weight-bold mr-lg-8 mr-5 mb-lg-0 mb-2">
                                            <span class="svg-icon svg-icon-md svg-icon-gray-500 mr-1">
                                                <!--begin::Svg Icon | path:assets/media/svg/icons/General/Lock.svg-->
                                                <svg xmlns="http://www.w3.org/2000/svg"
                                                    xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px"
                                                    viewBox="0 0 24 24" version="1.1">
                                                    <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                                        <mask fill="white">
                                                            <use xlink:href="#path-1" />
                                                        </mask>
                                                        <g />
                                                        <path
                                                            d="M7,10 L7,8 C7,5.23857625 9.23857625,3 12,3 C14.7614237,3 17,5.23857625 17,8 L17,10 L18,10 C19.1045695,10 20,10.8954305 20,12 L20,18 C20,19.1045695 19.1045695,20 18,20 L6,20 C4.8954305,20 4,19.1045695 4,18 L4,12 C4,10.8954305 4.8954305,10 6,10 L7,10 Z M12,5 C10.3431458,5 9,6.34314575 9,8 L9,10 L15,10 L15,8 C15,6.34314575 13.6568542,5 12,5 Z"
                                                            fill="#000000" />
                                                    </g>
                                                </svg>
                                                <!--end::Svg Icon-->
                                            </span>{{ $user->phone }}</a>
                                    </div>

                                    <div class="d-flex flex-wrap my-2">
                                        <a href="#"
                                           class="text-muted text-hover-primary font-weight-bold mr-lg-8 mr-5 mb-lg-0 mb-2">
                                            <span class="svg-icon svg-icon-md svg-icon-gray-500 mr-1">
                                                <!--begin::Svg Icon | path:assets/media/svg/icons/General/Lock.svg-->
                                                <svg xmlns="http://www.w3.org/2000/svg"
                                                     xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px"
                                                     viewBox="0 0 24 24" version="1.1">
                                                    <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                                        <mask fill="white">
                                                            <use xlink:href="#path-1" />
                                                        </mask>
                                                        <g />
                                                             <path d="M12,2 C6.48,2 2,6.48 2,12 C2,17.52 6.48,22 12,22 C17.52,22 22,17.52 22,12 C22,6.48 17.52,2 12,2 Z M9,9 C8.45,9 8,9.45 8,10 C8,10.55 8.45,11 9,11 C9.55,11 10,10.55 10,10 C10,9.45 9.55,9 9,9 Z M9,13 C8.45,13 8,13.45 8,14 C8,14.55 8.45,15 9,15 C9.55,15 10,14.55 10,14 C10,13.45 9.55,13 9,13 Z M15,10 C14.45,10 14,10.45 14,11 C14,11.55 14.45,12 15,12 C15.55,12 16,11.55 16,11 C16,10.45 15.55,10 15,10 Z M15,13 C14.45,13 14,13.45 14,14 C14,14.55 14.45,15 15,15 C15.55,15 16,14.55 16,14 C16,13.45 15.55,13 15,13 Z" fill="#000000" />

                                                    </g>
                                                </svg>
                                                <!--end::Svg Icon-->
                                            </span>

                                           {{__('Wallet') . ' : '}} {{ $user->wallet }}</a>
                                    </div>

                                    <br>
                                    <div class="d-flex flex-wrap my-2">
                                        <a href="#" onclick="event.preventDefault(); if (confirm('هل انت متأكد من أنك تريد تصفير محفظه هذا العميل؟')) { document.getElementById('delete-form-{{ $user->id }}').submit(); }"

                                           >
                                            <button class="btn btn-danger">
                                                {{__('Empty the wallet')}}
                                            </button>
                                        </a>

                                    </div>
                                    <form id="delete-form-{{ $user->id }}" action="{{ route('admin.agents.emptyWallet', $user) }}" style="display: none;">
                                        @csrf
                                    </form>
                                    <!--end::Contacts-->
                                </div>
                                <!--begin::User-->
                            </div>
                            <!--end::Content-->
                        </div>
                        <!--end::Info-->
                    </div>
                </div>
            </div>
            <!--end::Card-->
            <!--begin::Row-->
            <div class="row">
                <div class="col-xl-12">
                    <!--begin::Card-->
                    <div class="card card-custom gutter-b">





                        <div class="card-header card-header-tabs-line">
                            <div class="card-toolbar">
                                <ul class="nav nav-tabs nav-tabs-space-lg nav-tabs-line nav-bold nav-tabs-line-3x"
                                    role="tablist">
                                    <li class="nav-item">
                                        <a class="nav-link active" data-toggle="tab" href="#orders">
                                            <span class="nav-icon mr-2">
                                                <span class="svg-icon mr-3">
                                                    <!--begin::Svg Icon | path:assets/media/svg/icons/Communication/Chat-check.svg-->
                                                    <svg xmlns="http://www.w3.org/2000/svg"
                                                         xmlns:xlink="http://www.w3.org/1999/xlink" width="24px"
                                                         height="24px" viewBox="0 0 24 24" version="1.1">
                                                        <g stroke="none" stroke-width="1" fill="none"
                                                           fill-rule="evenodd">
                                                            <rect x="0" y="0" width="24"
                                                                  height="24" />
                                                            <path
                                                                d="M4.875,20.75 C4.63541667,20.75 4.39583333,20.6541667 4.20416667,20.4625 L2.2875,18.5458333 C1.90416667,18.1625 1.90416667,17.5875 2.2875,17.2041667 C2.67083333,16.8208333 3.29375,16.8208333 3.62916667,17.2041667 L4.875,18.45 L8.0375,15.2875 C8.42083333,14.9041667 8.99583333,14.9041667 9.37916667,15.2875 C9.7625,15.6708333 9.7625,16.2458333 9.37916667,16.6291667 L5.54583333,20.4625 C5.35416667,20.6541667 5.11458333,20.75 4.875,20.75 Z"
                                                                fill="#000000" fill-rule="nonzero" opacity="0.3" />
                                                            <path
                                                                d="M2,11.8650466 L2,6 C2,4.34314575 3.34314575,3 5,3 L19,3 C20.6568542,3 22,4.34314575 22,6 L22,15 C22,15.0032706 21.9999948,15.0065399 21.9999843,15.009808 L22.0249378,15 L22.0249378,19.5857864 C22.0249378,20.1380712 21.5772226,20.5857864 21.0249378,20.5857864 C20.7597213,20.5857864 20.5053674,20.4804296 20.317831,20.2928932 L18.0249378,18 L12.9835977,18 C12.7263047,14.0909841 9.47412135,11 5.5,11 C4.23590829,11 3.04485894,11.3127315 2,11.8650466 Z M6,7 C5.44771525,7 5,7.44771525 5,8 C5,8.55228475 5.44771525,9 6,9 L15,9 C15.5522847,9 16,8.55228475 16,8 C16,7.44771525 15.5522847,7 15,7 L6,7 Z"
                                                                fill="#000000" />
                                                        </g>
                                                    </svg>
                                                    <!--end::Svg Icon-->
                                                </span>
                                            </span>
                                            <span class="nav-text">{{ __('Replacements') }}</span>
                                        </a>
                                    </li>
                                    <li class="nav-item mr-3">
                                        <a class="nav-link" data-toggle="tab" href="#addresses">
                                            <span class="nav-icon mr-2">
                                                <span class="svg-icon mr-3">
                                                    <!--begin::Svg Icon | path:assets/media/svg/icons/Home/Globe.svg-->
                                                    <svg xmlns="http://www.w3.org/2000/svg"
                                                         xmlns:xlink="http://www.w3.org/1999/xlink" width="24px"
                                                         height="24px" viewBox="0 0 24 24" version="1.1">
                                                        <g stroke="none" stroke-width="1" fill="none"
                                                           fill-rule="evenodd">
                                                            <rect x="0" y="0" width="24"
                                                                  height="24" />
                                                            <path
                                                                d="M13,18.9450712 L13,20 L14,20 C15.1045695,20 16,20.8954305 16,22 L8,22 C8,20.8954305 8.8954305,20 10,20 L11,20 L11,18.9448245 C9.02872877,18.7261967 7.20827378,17.866394 5.79372555,16.5182701 L4.73856106,17.6741866 C4.36621808,18.0820826 3.73370941,18.110904 3.32581341,17.7385611 C2.9179174,17.3662181 2.88909597,16.7337094 3.26143894,16.3258134 L5.04940685,14.367122 C5.46150313,13.9156769 6.17860937,13.9363085 6.56406875,14.4106998 C7.88623094,16.037907 9.86320756,17 12,17 C15.8659932,17 19,13.8659932 19,10 C19,7.73468744 17.9175842,5.65198725 16.1214335,4.34123851 C15.6753081,4.01567657 15.5775721,3.39010038 15.903134,2.94397499 C16.228696,2.49784959 16.8542722,2.4001136 17.3003976,2.72567554 C19.6071362,4.40902808 21,7.08906798 21,10 C21,14.6325537 17.4999505,18.4476269 13,18.9450712 Z"
                                                                fill="#000000" fill-rule="nonzero" />
                                                            <circle fill="#000000" opacity="0.3" cx="12"
                                                                    cy="10" r="6" />
                                                        </g>
                                                    </svg>
                                                    <!--end::Svg Icon-->
                                                </span>
                                            </span>
                                            <span class="nav-text">{{ __('Wallet history') }}</span>
                                        </a>
                                    </li>
                                </ul>
                            </div>
                        </div>


                        <div class="card-body px-0">
                            <div class="tab-content pt-5">
                                <!--begin::Tab Content-->
{{--                                <div class="tab-pane active" id="orders" role="tabpanel">--}}
    <div class="tab-pane active" id="orders" role="tabpanel">
        <div class="card-body">

        <table class="table table-separate table-head-custom table-checkable"
                                            id="kt_datatable1">
                                            <thead>
                                                <tr>
                                                    <th>{{ __('Id') }}</th>
                                                    <th>{{ __('Replacement name') }}</th>
                                                    <th>{{ __('User name') }}</th>
                                                    <th>{{ __('User phone') }}</th>
{{--                                                    <th>{{ __('User email') }}</th>--}}
                                                    <th>{{ __('User rate') }}</th>
                                                    <th>{{ __('Price') }}</th>
                                                    <th>{{ __('Status') }}</th>
                                                    <th>{{ __('Date') }}</th>
{{--                                                    <th>{{ __('admin.actions') }}</th>--}}
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @if (count($replacements) > 0)
                                                    @foreach ($replacements as $replacement)
                                                        <tr>
                                                            <td >{{ $replacement->id }}</td>
                                                            <td>{{ $replacement->name }}</td>
                                                            <td>{{ $replacement->user? $replacement->user->name : "" }}</td>
                                                            <td>{{ $replacement->user ? $replacement->user->country_code.$replacement->agent->phone  :"" }}</td>
{{--                                                            <td>{{ $replacement->user->email }}</td>--}}
                                                            <td>{{ $replacement->rate ? $replacement->rate->rate : '_' }}</td>
                                                            <td>{{ $replacement->price ? $replacement->price : '_' }}</td>
                                                            @if($replacement->status())
                                                            <td>{{ __(array_search($replacement->status->status , \App\Helpers\Constant::REPLACEMENT_STATUS)) }}</td>
                                                            @else
                                                                <td> - </td>
                                                            @endif
                                                            <td>{{ $replacement->date }}</td>
                                                            {{--                                                            <td nowrap="nowrap">--}}
{{--                                                                <a href="{{route('order.show',$order->id)}}" class="btn btn-sm btn-clean btn-icon"--}}
{{--                                                                    title="Edit details">--}}
{{--                                                                    <i class="la la-info"></i>--}}
{{--                                                                </a>--}}
{{--                                                                <a href="{{ route('order.destroy', $order->id) }}" class="btn btn-sm btn-clean btn-icon"--}}
{{--                                                                    title="Delete">--}}
{{--                                                                    <i class="la la-trash"></i>--}}
{{--                                                                </a>--}}
{{--                                                            </td>--}}
                                                        </tr>
                                                    @endforeach
                                                @endif
                                            </tbody>
                                        </table>
                                    </div>
                                </div>

    <div class="tab-pane" id="addresses" role="tabpanel">
        <div class="card-body">

            <table class="table table-separate table-head-custom table-checkable"
                   id="kt_datatable2">
                <thead>
                <tr>
                    <th>{{ __('Id') }}</th>
                    <th>{{ __('Amount') }}</th>

                    <th>{{ __('Text') }}</th>
                    <th>{{ __('Created at') }}</th>
                </tr>
                </thead>
                <tbody>
                @if (count($walletHistory) > 0)
                    @foreach ($walletHistory as $history)
                        <tr>
                            <td>{{ $history->id }}</td>
                            <td>{{ $history->amount ? $history->amount : '-'  }}</td>
                            <td>{{ $history->getTranslation(app()->getLocale())->text }}</td>
                            <td>{{ $history->created_at }}</td>
                        </tr>
                    @endforeach
                @endif
                </tbody>
            </table>
        </div>
    </div>
                            </div>
                        </div>
                        <!--end::Body-->
                    </div>
                    <!--end::Card-->
                </div>
            </div>
            <!--end::Row-->
        </div>
        <!--end::Container-->
    </div>
@endsection
@section('third_party_scripts')
    <script>
        "use strict";
        var KTDatatablesBasicScrollable = function() {

            var initTable1 = function() {
                var table = $('#kt_datatable1');

                // begin first table
                table.DataTable({
                    "language": {
                        "sProcessing": "{{ __('Loading') }}...",
                        "sLengthMenu": "{{ __('Show') }} _MENU_ {{ __('Entries') }}",
                        "sZeroRecords": "{{ __('No entries') }}",
                        "sInfo": "إظهار _START_ إلى _END_ من أصل _TOTAL_ مدخل",
                        "sInfoEmpty": "يعرض 0 إلى 0 من أصل 0 سجل",
                        "sInfoFiltered": "(منتقاة من مجموع _MAX_ مُدخل)",
                        "sInfoPostFix": "",
                        "sSearch": "{{ __('Search') }}:",
                        "sUrl": "",
                        "oPaginate": {
                            "sFirst": "{{ __('First') }}",
                            "sPrevious": "{{ __('Previous') }}",
                            "sNext": "{{ __('Next') }}",
                            "sLast": "{{ __('Last') }}"
                        }
                    },

                    scrollY: '75vh',
                    scrollX: true,
                    scrollCollapse: true,
                    columnDefs: [{
                            targets: 7,
                            width: '75px',
                            render: function(data, type, full, meta) {
                                var status = {
                                    1: {
                                        'title': 'Pending',
                                        'class': 'label-light-primary'
                                    },
                                    2: {
                                        'title': 'Delivered',
                                        'class': ' label-light-danger'
                                    },
                                    3: {
                                        'title': 'Canceled',
                                        'class': ' label-light-primary'
                                    },
                                    4: {
                                        'title': 'Success',
                                        'class': ' label-light-success'
                                    },
                                    5: {
                                        'title': 'Info',
                                        'class': ' label-light-info'
                                    },
                                    6: {
                                        'title': 'Danger',
                                        'class': ' label-light-danger'
                                    },
                                    7: {
                                        'title': 'Warning',
                                        'class': ' label-light-warning'
                                    },
                                };
                                if (typeof status[data] === 'undefined') {
                                    return data;
                                }
                                return '<span class="label label-lg font-weight-bold' + status[data]
                                    .class + ' label-inline">' + status[data].title + '</span>';
                            },
                        },

                    ],
                });
            };
            var initTable2 = function() {
                var table = $('#kt_datatable2');

                // begin first table
                table.DataTable({
                    "language": {
                        "sProcessing": "{{ __('Loading') }}...",
                        "sLengthMenu": "{{ __('Show') }} _MENU_ {{ __('Entries') }}",
                        "sZeroRecords": "{{ __('No entries') }}",
                        "sInfo": "إظهار _START_ إلى _END_ من أصل _TOTAL_ مدخل",
                        "sInfoEmpty": "يعرض 0 إلى 0 من أصل 0 سجل",
                        "sInfoFiltered": "(منتقاة من مجموع _MAX_ مُدخل)",
                        "sInfoPostFix": "",
                        "sSearch": "{{ __('Search') }}:",
                        "sUrl": "",
                        "oPaginate": {
                            "sFirst": "{{ __('First') }}",
                            "sPrevious": "{{ __('Previous') }}",
                            "sNext": "{{ __('Next') }}",
                            "sLast": "{{ __('Last') }}"
                        }
                    },

                    scrollY: '50vh',
                    scrollX: true,
                    scrollCollapse: true,
                    columnDefs: [{
                        targets: 3,
                        width: '150px',
                        render: function(data, type, full, meta) {
                            var status = {
                                1: {
                                    'title': 'Pending',
                                    'class': 'label-light-primary'
                                },
                                2: {
                                    'title': 'Delivered',
                                    'class': ' label-light-danger'
                                },
                                3: {
                                    'title': 'Canceled',
                                    'class': ' label-light-primary'
                                },
                                4: {
                                    'title': 'Success',
                                    'class': ' label-light-success'
                                },
                                5: {
                                    'title': 'Info',
                                    'class': ' label-light-info'
                                },
                                6: {
                                    'title': 'Danger',
                                    'class': ' label-light-danger'
                                },
                                7: {
                                    'title': 'Warning',
                                    'class': ' label-light-warning'
                                },
                            };
                            if (typeof status[data] === 'undefined') {
                                return data;
                            }
                            return '<span class="label label-lg font-weight-bold' + status[data]
                                .class + ' label-inline">' + status[data].title + '</span>';
                        },
                    },
                    ],
                });
            };
            return {

                //main function to initiate the module
                init: function() {
                    initTable1();
                    initTable2();
                },

            };

        }();

        jQuery(document).ready(function() {
            KTDatatablesBasicScrollable.init();
        });
    </script>

@endsection
