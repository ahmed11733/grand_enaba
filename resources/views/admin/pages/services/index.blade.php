@extends('layouts.admin.app')

@section('title', __('admin.home'))


@section('content')
    <div class="card card-custom gutter-b">
        <div class="card-header flex-wrap py-3">
            <div class="card-title">
                <h3 class="card-label">{{__('admin.services')}}
            </div>
            @can('create_services')

                <div class="card-toolbar">
                    <a href="{{route('services.create')}}" class="btn btn-primary font-weight-bolder">
											<span class="svg-icon svg-icon-md">
												<!--begin::Svg Icon | path:assets/media/svg/icons/Design/Flatten.svg-->
												<svg xmlns="http://www.w3.org/2000/svg"
                                                     xmlns:xlink="http://www.w3.org/1999/xlink" width="24px"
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
											</span>{{__('admin.add-new')}}</a>
                    <!--end::Button-->
                </div>
            @endcan
        </div>
        <div class="card-body">
            <!--begin: Datatable-->
            <table class="table table-bordered " id="kt_datatable2">
                <thead>
                <tr>
                    <th>{{__('admin.identifier')}}</th>
                    {{--                    <th>{{__('admin.image')}}</th>--}}
                    <th>{{__('admin.name')}}</th>
                    <th>{{__('admin.category_name')}}</th>
                    <th>{{__('admin.status')}}</th>
                    <th>{{__('admin.created_at')}}</th>

                    <th>{{__('admin.actions')}}</th>

                </tr>
                </thead>
                <tbody>
                @if(count($services)>0)
                    @foreach($services as $service)
                        <tr>
                            <td>{{$service->id}}</td>
                            {{--                    <td><img src="{{$service->image}}" height="100px" width="100px"></td>--}}
                            <td>{{$service->name}}</td>
                            <td>{{$service->category?$service->category->name:'-'}}</td>
                            <td>
                    <span class="switch switch-outline switch-icon switch-warning">
					<label>
                    <input type="checkbox"
                           onchange="return window.location.href = '{{route('services.change-status',$service->id)}}'"
                           @if($service->active==1) checked="checked" @endif name="select"/>
                    <span></span>
                    </label>
                    </span>
                            </td>
                            <td>{{$service->created_at}}</td>

                            <td nowrap="nowrap">
                                @can('edit_services')

                                    <a href="{{route('services.edit',$service->id)}}"
                                       class="btn btn-lg btn-clean btn-icon" title="{{__('admin.edit')}}">
                                        <i class="la la-edit"></i>
                                    </a>
                                @endcan
                                {{--                        <form method="post" action="{{route('categories.destroy',$category->id)}}">--}}
                                {{--                            @method('DELETE')--}}
                                {{--                            @csrf--}}
                                {{--                            <button type="submit" class="btn btn-lg btn-clean btn-icon" title="{{__('admin.delete')}}">--}}
                                {{--                                <i class="la la-trash"></i>--}}
                                {{--                            </button>--}}
                                {{--                        </form>--}}
                                @can('delete_services')

                                    <button id="delete" title="{{__('Delete')}}" class="btn btn-lg btn-clean btn-icon"
                                            onclick="
                                                event.preventDefault();
                                                if (confirm('{{__('Are you sure? It will delete the data permanently')}}')) {
                                                document.getElementById('destroy{{ $service->id }}').submit()
                                                }
                                                ">
                                        <i class="la la-trash"></i>
                                        <form id="destroy{{ $service->id }}" class="d-none"
                                              action="{{ route('services.destroy', $service->id) }}" method="POST">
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
        function openModalDelete(service_id) {
            $('.action_form').attr('action', '{{route('services.destroy', '')}}' + '/' + service_id);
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
