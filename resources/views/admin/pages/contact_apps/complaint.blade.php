@extends('layouts.admin.app')

@section('title', __('admin.home'))

@section('breadcrumb')
    <li class="breadcrumb-item text-muted">
        <a href="javascript:" class="text-muted text-hover-primary">{{__('admin.home')}}</a>
    </li>
@endsection

@section('content')
    <div class="card card-custom gutter-b">
        <div class="card-header flex-wrap py-3">
            <div class="card-title">
                <h3 class="card-label">{{__('admin.complaints')}}
            </div>
        </div>
        <div class="card-body">
            <!--begin: Datatable-->
            <table class="table table-bordered " id="kt_datatable2">
                <thead>
                <tr>
                    <th>{{__('admin.identifier')}}</th>
                    <th>{{__('admin.name')}}</th>
                    <th>{{__('admin.email')}}</th>
                    <th>{{__('admin.phone')}}</th>
                    <th>{{__('admin.message')}}</th>
                    <th>{{__('admin.order')}}</th>
                    <th>{{__('admin.created_at')}}</th>
                    <th>{{__('admin.actions')}}</th>
                </tr>
                </thead>
                <tbody>
                @if(count($complaints)>0)
                    @foreach($complaints as $complaint)
                        <tr>
                            <td>{{$complaint->id}}</td>
                            <td>{{$complaint->name}}</td>
                            <td>{{$complaint->email}}</td>
                            <td>{{$complaint->phone}}</td>
                            <td>{{$complaint->message}}</td>
                            <td>
                                @if($complaint->order_id!=null)

                    <td>
                        <a href="{{route('all-orders.show',$complaint->order_id)}}">{{__('admin.click-here')}}</a>
                    </td>
                    <td>{{$complaint->created_at}}</td>
                    <td nowrap="nowrap">
{{--                        <form method="post" action="{{route('complaints.destroy',$complaint->id)}}">--}}
{{--                            @method('DELETE')--}}
{{--                            @csrf--}}
{{--                            <button type="submit" class="btn btn-lg btn-clean btn-icon" title="{{__('admin.delete')}}">--}}
{{--                                <i class="la la-trash"></i>--}}
{{--                            </button>--}}
{{--                        </form>--}}
                        @can('delete_suggestions')

                        <button id="delete" title="{{__('Delete')}}" class="btn btn-lg btn-clean btn-icon" onclick="
                            event.preventDefault();
                            if (confirm('{{__('Are you sure? It will delete the data permanently')}}')) {
                            document.getElementById('destroy{{ $complaint->id }}').submit()
                            }
                            ">
                            <i class="la la-trash"></i>
                            <form id="destroy{{ $complaint->id }}" class="d-none" action="{{ route('contact-apps.destroy', $complaint->id) }}" method="POST">
                                @csrf
                                @method('delete')
                            </form>
                        </button>
                        @endcan
                                    <a href="{{route('all-orders.show',$complaint->order_id)}}">{{__('admin.click-here')}}</a>
                                @else
                                    -
                                @endif
                            </td>

                            <td>{{$complaint->created_at}}</td>
                            <td nowrap="nowrap">
                                {{--                        <form method="post" action="{{route('complaints.destroy',$complaint->id)}}">--}}
                                {{--                            @method('DELETE')--}}
                                {{--                            @csrf--}}
                                {{--                            <button type="submit" class="btn btn-lg btn-clean btn-icon" title="{{__('admin.delete')}}">--}}
                                {{--                                <i class="la la-trash"></i>--}}
                                {{--                            </button>--}}
                                {{--                        </form>--}}
                                @can('delete_suggestions')

                                    <button id="delete" title="{{__('Delete')}}" class="btn btn-lg btn-clean btn-icon"
                                            onclick="
                                                event.preventDefault();
                                                if (confirm('{{__('Are you sure? It will delete the data permanently')}}')) {
                                                document.getElementById('destroy{{ $complaint->id }}').submit()
                                                }
                                                ">
                                        <i class="la la-trash"></i>
                                        <form id="destroy{{ $complaint->id }}" class="d-none"
                                              action="{{ route('contact-apps.destroy', $complaint->id) }}"
                                              method="POST">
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
        function openModalDelete(company_id) {
            $('.action_form').attr('action', '{{route('contact-apps.destroy', '')}}' + '/' + company_id);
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
