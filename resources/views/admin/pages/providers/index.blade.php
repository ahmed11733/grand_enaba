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
                        <div class="card-toolbar">
                            <a href="{{route('providers.create')}}" class="btn btn-primary font-weight-bolder">
            											<span class="svg-icon svg-icon-md">
            												<!--begin::Svg Icon | path:assets/media/svg/icons/Design/Flatten.svg-->
            												<svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
            													<g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
            														<rect x="0" y="0" width="24" height="24"></rect>
            														<circle fill="#000000" cx="9" cy="15" r="6"></circle>
            														<path d="M8.8012943,7.00241953 C9.83837775,5.20768121 11.7781543,4 14,4 C17.3137085,4 20,6.6862915 20,10 C20,12.2218457 18.7923188,14.1616223 16.9975805,15.1987057 C16.9991904,15.1326658 17,15.0664274 17,15 C17,10.581722 13.418278,7 9,7 C8.93357256,7 8.86733422,7.00080962 8.8012943,7.00241953 Z" fill="#000000" opacity="0.3"></path>
            													</g>
            												</svg>
                                                            <!--end::Svg Icon-->
            											</span>{{__('admin.add-new')}}</a>
                            <!--end::Button-->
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
                    <th>{{__('admin.company')}}</th>
                    <th>{{__('admin.premium')}}</th>
                    <th>{{__('admin.close_account')}}</th>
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
                                <input type="checkbox"
                                       onchange="return window.location.href = '{{route('providers.company-switch',$provider->id)}}'"
                                       @if($provider->company==1) checked="checked" @endif name="select"/>
                                <span></span>
                            </label>
                        </span>
                            </td>
                            <td>
                        <span class="switch switch-outline switch-icon switch-warning">
                            <label>
                                <input type="checkbox"
                                       onchange="return window.location.href = '{{route('providers.premium-switch',$provider->id)}}'"
                                       @if($provider->premium==1) checked="checked" @endif name="select"/>
                                <span></span>
                            </label>
                        </span>
                            </td>
                            <td>
                        <span class="switch switch-outline switch-icon switch-warning">
                            <label>
                                <input type="checkbox"
                                       onchange="return window.location.href = '{{route('providers.deactivate-account',$provider->id)}}'"
                                       @if($provider->verified==1) checked="checked" @endif name="select"/>
                                <span></span>
                            </label>
                        </span>
                            </td>

                            <td>{{$provider->created_at}}</td>

                            <td nowrap="nowrap">
                                @can('show_providers')

                                    <a href="{{route('providers.show',$provider->id)}}"
                                       class="btn btn-lg btn-clean btn-icon" title="{{__('admin.edit')}}">
                                        <i class="la la-eye"></i>
                                    </a>
                                @endcan
                                @can('services_providers')
                                    <a href="#" class="btn btn-lg btn-clean btn-icon" data-toggle="modal"
                                       title="{{__('admin.services')}}" data-target="#services-{{$provider->id}}">
                                        <i class="fa fa-hammer"></i>
                                    </a>
                                @endcan
                                @can('files_providers')

                                    <a href="#" class="btn btn-lg btn-clean btn-icon" data-toggle="modal"
                                       title="{{__('admin.images')}}" data-target="#images-{{$provider->id}}">
                                        <i class="fa fa-file"></i>
                                    </a>
                                @endcan
                                @can('wallet_providers')


                                    <a href="#" class="btn btn-lg btn-clean btn-icon" data-toggle="modal"
                                       title="{{__('admin.wallet')}}" data-target="#wallet-{{$provider->id}}">
                                        <i class="fa fa-wallet"></i>
                                    </a>
                                @endcan
                                @can('delete_providers')

                                    <button id="delete" title="{{__('Delete')}}" class="btn btn-lg btn-clean btn-icon"
                                            onclick="
                                                event.preventDefault();
                                                if (confirm('{{__('Are you sure? It will delete the data permanently')}}')) {
                                                document.getElementById('destroy{{ $provider->id }}').submit()
                                                }
                                                ">
                                        <i class="la la-trash"></i>
                                        <form id="destroy{{ $provider->id }}" class="d-none"
                                              action="{{ route('providers.destroy', $provider->id) }}" method="POST">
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
    @include('vendor.alerts.message')

    <script>
        "use strict";
        var KTDatatablesBasicScrollable = function () {

            var initTable1 = function () {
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
            wallet-{{$provider->id}}
        @endslot
        @slot('modalTitle')
            {{__('admin.wallet')}}
        @endslot
        @slot('modalRoute')
            {{route('providers.wallet')}}
        @endslot
        @slot('modalButtonShow')
            show


        @endslot

        @slot('modalContent')
            <div class="row">
                <div class="col-xl-5 col-md-6">
                </div>
                <div class="col-xl-3 col-md-6">
                    <!--begin::Stats Widget 30-->
                    <div class="card card-custom  card-stretch gutter-b" style="background: #00000017;">
                        <!--begin::Body-->
                        <div class="card-body" style="text-align: center;">
                    <span class="svg-icon  svg-icon-6x svg-icon-warning">
                        <!--begin::Svg Icon | path:assets/media/svg/icons/Communication/Group.svg-->
                        <svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px"
                             height="24px" viewBox="0 0 24 24" version="1.1">
    <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
        <rect x="0" y="0" width="24" height="24"/>
        <rect fill="#000000" opacity="0.3" x="2" y="2" width="10" height="12" rx="2"/>
        <path
            d="M4,6 L20,6 C21.1045695,6 22,6.8954305 22,8 L22,20 C22,21.1045695 21.1045695,22 20,22 L4,22 C2.8954305,22 2,21.1045695 2,20 L2,8 C2,6.8954305 2.8954305,6 4,6 Z M18,16 C19.1045695,16 20,15.1045695 20,14 C20,12.8954305 19.1045695,12 18,12 C16.8954305,12 16,12.8954305 16,14 C16,15.1045695 16.8954305,16 18,16 Z"
            fill="#000000"/>
    </g>
                        </svg>
                        <!--end::Svg Icon-->
                    </span>
                            <span
                                class="card-title font-weight-bolder text-dark font-size-h2 mb-0 mt-6 d-block">{{$provider->wallet}} {{__('admin.riyal')}}</span>
                        </div>
                        <!--end::Body-->
                    </div>
                    <!--end::Stats Widget 30-->
                </div>
                <div class="col-xl-4 col-md-6">
                </div>
            </div>

            <div class="row">
                <input type="hidden" value="{{$provider->id}}" name="user_id">
                <div class="col-sm-12 mt-2">
                    <label class="text-muted font-14">{{__('admin.amount')}} <span style="color:red">*</span></label>
                    <input type="text" name="amount" class="form-control" value="{{old('amount')}}"
                           placeholder="{{__('admin.amount')}}"
                           title="{{__('Please fill out this field')}}" required>
                    @include('includes.alerts.error', ['input' => 'amount'])
                </div>
                <div class="col-sm-12 mt-2">
                    <label class="text-muted font-14">{{__('admin.reason')}}</label>
                    <select class="form-control" name="wallet_reason">
                        <option selected disabled>{{__('Select Action')}}</option>
                        <option value="cancelled-order">{{__('admin.cancelled-order')}}</option>
                        <option value="app-percentage">{{__('admin.app-percentage')}}</option>
                        <option value="wallet-addition">{{__('admin.wallet-addition')}}</option>
                    </select>
                    @include('includes.alerts.error', ['input' => 'wallet_reason'])
                </div>

                <div class="col-sm-12 mt-2">
                    <label class="text-muted font-14">{{__('admin.wallet_type')}}</label>
                    <select class="form-control" name="wallet_type">
                        <option selected disabled>{{__('Select Action')}}</option>
                        <option value="add">{{__('admin.add')}}</option>
                        <option value="minus">{{__('admin.minus')}}</option>
                    </select>
                    @include('includes.alerts.error', ['input' => 'wallet_type'])
                </div>


            </div><!-- row -->
        @endslot
    @endcomponent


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
        @if(count($provider->pendingServices))

            @slot('modalButtonShow')
                show


                @endslot
        @endif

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
                        <svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px"
                             height="24px" viewBox="0 0 24 24" version="1.1">
                            <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                <rect x="0" y="0" width="24" height="24"/>
                                <rect fill="#000000" x="3" y="2" width="15" height="5" rx="1"/>
                                <rect fill="#000000" x="9" y="12" width="4" height="10" rx="1"/>
                                <path
                                    d="M12,12 L10,12 L10,11 C10,9.8954305 10.8954305,9 12,9 L19,9 L19,5.5 L18,5.5 L18,3.5 L19,3.5 C20.1045695,3.5 21,4.3954305 21,5.5 L21,9 C21,10.1045695 20.1045695,11 19,11 L12,11 L12,12 Z"
                                    fill="#000000" fill-rule="nonzero" opacity="0.3"/>
                            </g>
                        </svg>
                    </span>
                            <span
                                class="card-title font-weight-bolder text-dark font-size-h2 mb-0 mt-6 d-block">{{$provider->category->name}} </span>
                            <span class="card-title font-weight-bolder text-dark font-size-h2 mb-0 mt-6 d-block">
                            @foreach($provider->services as $key=> $service){{$service->name}}@if($key!=count($provider->services)-1)
                                    - @endif @endforeach
                           </span>

                        </div>
                        <!--end::Body-->
                    </div>
                    <!--end::Stats Widget 30-->
                </div>
                <div class="col-xl-3 col-md-6">
                </div>
            </div>
            @if(count($provider->pendingServices))
                <div class="row">
                    <div class="col-xl-3 col-md-6">
                    </div>
                    <div class="col-xl-6 col-md-6">
                        <div class="card-header border-0 py-5">
                            <h3 class="card-title align-items-start flex-column">
                                <span
                                    class="card-label font-weight-bolder text-dark">{{__('admin.services-change')}}</span>
                                <br>
                                <span class="text-muted mt-3 font-weight-bold font-size-sm">{{__('admin.services-change-desc')}} :</span>
                            </h3>
                        </div>
                    </div>
                    <div class="col-xl-3 col-md-6">
                    </div>
                </div>
                <div class="row">
                    <input type="hidden" value="{{$provider->id}}" name="user_id">
                    <div class="col-sm-12 mt-2">
                        <label class="text-muted font-14">{{__('admin.category')}}</label>
                        <select class="form-control" name="category_id">
                            @foreach($categories as $category)
                                <option value="{{$category->id}}"
                                        @if(in_array($category->id,$provider->pendingServices()->pluck('provider_services.category_id')->toArray())) selected @endif>{{$category->name}}</option>
                            @endforeach
                        </select>
                        @include('includes.alerts.error', ['input' => 'category_id'])
                    </div>

                    <div class="col-sm-12 mt-2">
                        <label class="text-muted font-14">{{__('admin.services')}}</label>
                        <select class="form-control select2" id="kt_select2_3" multiple="multiple"
                                name="services[]" disabled>
                            {{--                    <option selected disabled >{{__('Select Action')}}</option>--}}
                            @foreach($services as $service)
                                <option
                                    value="{{$service->id}}" {{in_array($service->id,$provider->pendingServices()->pluck('service_id')->toArray())?'selected':'-'}} >{{$service->name}}</option>
                            @endforeach

                        </select>
                        @include('includes.alerts.error', ['input' => 'services'])
                    </div>


                </div><!-- row -->
            @endif
        @endslot
    @endcomponent

    @component('includes.modal')
        @slot('modalID')
            images-{{$provider->id}}
        @endslot
        @slot('modalTitle')
            {{__('admin.images')}}
        @endslot
        @slot('modalButtonName')
            {{__('admin.approve')}}
        @endslot
        @slot('modalButtons')
            true
        @endslot
        @slot('modalContent')
            @if(count($provider->media))

                <div class="card card-custom gutter-b">
                    <div class="card-body">
                        <div class="card card-custom card-stretch gutter-b">

                            <div class="card-header border-0 py-5">
                                <h3 class="card-title align-items-start flex-column">
                                    <span
                                        class="card-label font-weight-bolder text-dark">{{__('admin.images')}}</span>
                                    <span class="text-muted mt-3 font-weight-bold font-size-sm"></span>
                                </h3>
                            </div>
                        </div>

                        <!--begin::Item-->
                        <div class="card card-custom card-stretch gutter-b">
                            <!--begin::Header-->
                            <!--end::Header-->
                            <!--begin::Body-->
                            <div class="card-body pt-2">
                                <!--begin::Item-->
                                @for($i=0; $i<4; $i++)
                                    @if(isset($provider->media[$i]))
                                        <div class="d-flex flex-wrap align-items-center mb-10">
                                            <!--begin::Symbol-->
                                            <div class="symbol symbol-60 symbol-2by3 flex-shrink-0 mr-4">
                                                <div class="symbol-label"
                                                     style="background-image: url('{{$provider->media[$i]->file}}')"></div>
                                            </div>
                                            <!--end::Symbol-->
                                            <!--begin::Title-->
                                            <div class="d-flex flex-column flex-grow-1 my-lg-0 my-2 mr-2">
                                                <a href="{{$provider->media[$i]->file}}"
                                                   class="text-dark-75 font-weight-bold text-hover-primary font-size-lg mb-1">{{__('admin.'.$provider->media[$i]->type)}}
                                                </a>
                                            </div>
                                            <!--end::Title-->
                                            <!--begin::Section-->
                                            <div class="d-flex align-items-center mt-lg-0 mt-3">
                                                <!--begin::Label-->
                                                <div class="mr-6">
                                                     <span class="switch switch-outline switch-icon switch-warning">
                                                        <label>
                                                            <input type="checkbox"
                                                                   onchange="return window.location.href = '{{route('providers.update.images',$provider->media[$i]->id)}}'"
                                                                   @if($provider->media[$i]->status=='approved') checked="checked"
                                                                   @endif name="select"/>
                                                            <span></span>
                                                        </label>
                                                    </span>

                                                </div>
                                                <!--end::Label-->
                                            </div>
                                            <!--end::Section-->
                                        </div>
                                    @endif
                                @endfor
                            </div>
                            <!--end::Body-->
                        </div>
                    </div>
                </div>
            @endif
        @endslot
    @endcomponent
@endforeach


