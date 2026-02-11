@extends('layouts.admin.app')

@section('title', __('Edit role'))

@section('breadcrumb')
    <li class="breadcrumb-item">
        <a href="{{ route('admin.home') }}" class="text-muted">{{__('Home')}}</a>
    </li>
    <li class="breadcrumb-item">
        <a href="{{ route('admin.roles.index') }}" class="text-muted">{{__('Roles')}}</a>
    </li>
    <li class="breadcrumb-item">
        <a href="" class="text-muted">{{__('Edit role')}}</a>
    </li>
@endsection
@section('content')

    <div class="card card-custom">
        <!--begin::Header-->
        <!--end::Header-->
        <!--begin::Form-->
        @if ($errors->any())
            @foreach ($errors->all() as $error)
                <div class="alert alert-danger inverse alert-dismissible fade show" role="alert"><i class="icon-thumb-down"></i>

                    <p>{{ $error }}</p>
                    <button class="close" type="button" data-dismiss="alert" aria-label="Close" data-original-title="" title=""><span aria-hidden="true">×</span></button>

                </div>

            @endforeach
        @endif
            <form action="{{route('admin.roles.update',$role->id)}}" method="post" enctype="multipart/form-data">
                @csrf
                @method('PATCH')

                <div class="card">
                    <div class="card-body">
                        <div class="row">


                            <div class="col-sm-12">


                                <div class="mb-3">
                                    <label for="formrow-firstname-input"
                                           class="form-label">   {{__('Role name')}}  </label>
                                    <input type="text" value="{{$role->name}}" class="form-control" name="name" required
                                           id="formrow-firstname-input"
                                           placeholder="{{__('Please enter role name')}}">
                                </div>


                            </div>
                        </div>
                    </div>
                </div>
                <div class="card">

                    <div class="card-body">
                        <h4 class="card-title mb-4">{{__('Permissions')}}</h4>
                        <div class="form-check mb-4">
                            <input class="form-check-input custom-checkbox" type="checkbox" id="select-all"
                                   name="select-all" @if(count($role->permissions)==57) checked @endif>
                            <label class="form-check-label mt-4px" for="select-all">
                                {{__('Give all permissions')}}
                            </label>


                        </div>

                        <div class="row mt-3">

{{--                            Terms--}}
                            <div class="col-xl-3 col-sm-6">
                                <div class="mt-4 mt-xl-0">
                                    <h4 class="font-size-14 mb-3">{{__('Terms')}}</h4>
                                    <div class="docs-toggles">
                                        <ul class="list-group">
                                            <li class="list-group-item">
                                                <div class="form-check">
                                                    <input class="form-check-input" id="all_terms" type="checkbox"
                                                           name="permissions[]"
                                                           value="all_terms" {{ $role->hasPermissionTo('all_terms') ? 'checked' : '' }}>
                                                    <label class="form-check-label"
                                                           for="all_terms">{{__('All terms')}}</label>
                                                </div>
                                            </li>
                                            <li class="list-group-item">
                                                <div class="form-check">
                                                    <input class="form-check-input" id="edit_terms" type="checkbox"
                                                           name="permissions[]"
                                                           value="edit_terms" {{ $role->hasPermissionTo('edit_terms') ? 'checked' : '' }}>
                                                    <label class="form-check-label"
                                                           for="edit_terms">{{__('Edit terms')}}</label>
                                                </div>
                                            </li>
                                        </ul>
                                    </div>
                                </div>
                            </div>


                            {{--                            About--}}
                            <div class="col-xl-3 col-sm-6">
                                <div class="mt-4 mt-xl-0">
                                    <h4 class="font-size-14 mb-3">{{__('About us')}}</h4>
                                    <div class="docs-toggles">
                                        <ul class="list-group">
                                            <li class="list-group-item">
                                                <div class="form-check">
                                                    <input class="form-check-input" id="all_about" type="checkbox"
                                                           name="permissions[]"
                                                           value="all_about"  {{ $role->hasPermissionTo('all_about') ? 'checked' : '' }}>
                                                    <label class="form-check-label"
                                                           for="all_about">{{__('All about')}}</label>
                                                </div>
                                            </li>
                                            <li class="list-group-item">
                                                <div class="form-check">
                                                    <input class="form-check-input" id="edit_about" type="checkbox"
                                                           name="permissions[]"
                                                           value="edit_about" {{ $role->hasPermissionTo('edit_about') ? 'checked' : '' }}>
                                                    <label class="form-check-label"
                                                           for="edit_about">{{__('Edit about')}}</label>
                                                </div>
                                            </li>
                                        </ul>
                                    </div>
                                </div>
                            </div>



                            {{--                            Privacy--}}
                            <div class="col-xl-3 col-sm-6">
                                <div class="mt-4 mt-xl-0">
                                    <h4 class="font-size-14 mb-3">{{__('Privacy policy')}}</h4>
                                    <div class="docs-toggles">
                                        <ul class="list-group">
                                            <li class="list-group-item">
                                                <div class="form-check">
                                                    <input class="form-check-input" id="all_privacy" type="checkbox"
                                                           name="permissions[]"
                                                           value="all_privacy"  {{ $role->hasPermissionTo('all_privacy') ? 'checked' : '' }}>
                                                    <label class="form-check-label"
                                                           for="all_privacy">{{__('All terms')}}</label>
                                                </div>
                                            </li>
                                            <li class="list-group-item">
                                                <div class="form-check">
                                                    <input class="form-check-input" id="edit_privacy" type="checkbox"
                                                           name="permissions[]"
                                                           value="edit_privacy" {{ $role->hasPermissionTo('edit_privacy') ? 'checked' : '' }}>
                                                    <label class="form-check-label"
                                                           for="edit_privacy">{{__('Edit privacy')}}</label>
                                                </div>
                                            </li>
                                        </ul>
                                    </div>
                                </div>
                            </div>

                        </div>

                            <div class="row mt-3">



                            {{--                            Notifications--}}
                            <div class="col-xl-3 col-sm-6">
                                <div class="mt-4 mt-xl-0">
                                    <h4 class="font-size-14 mb-3">{{__('Notifications')}}</h4>
                                    <div class="docs-toggles">
                                        <ul class="list-group">
                                            <li class="list-group-item">
                                                <div class="form-check">
                                                    <input class="form-check-input" id="all_notifications" type="checkbox"
                                                           name="permissions[]"
                                                           value="all_notifications" {{ $role->hasPermissionTo('all_notifications') ? 'checked' : '' }}>
                                                    <label class="form-check-label"
                                                           for="all_notifications">{{__('All notifications')}}</label>
                                                </div>
                                            </li>
                                            <li class="list-group-item">
                                                <div class="form-check">
                                                    <input class="form-check-input" id="create_notifications"
                                                           type="checkbox" name="permissions[]"
                                                           value="create_notifications" {{ $role->hasPermissionTo('create_notifications') ? 'checked' : '' }}>
                                                    <label class="form-check-label"
                                                           for="create_notifications">{{__('Create notifications')}}</label>
                                                </div>
                                            </li>
                                            <li class="list-group-item">
                                                <div class="form-check">
                                                    <input class="form-check-input" id="delete_notifications"
                                                           type="checkbox" name="permissions[]"
                                                           value="delete_notifications" {{ $role->hasPermissionTo('delete_notifications') ? 'checked' : '' }}>
                                                    <label class="form-check-label"
                                                           for="delete_notifications">{{__('Delete notifications')}}</label>
                                                </div>
                                            </li>

                                        </ul>
                                    </div>
                                </div>
                            </div>

{{--                            Admins--}}
                            <div class="col-xl-3 col-sm-6">
                                <div class="mt-4 mt-xl-0">
                                    <h4 class="font-size-14 mb-3">{{__('Admins')}}</h4>
                                    <div class="docs-toggles">
                                        <ul class="list-group">
                                            <li class="list-group-item">
                                                <div class="form-check">
                                                    <input class="form-check-input" id="all_admins" type="checkbox"
                                                           name="permissions[]"
                                                           value="all_admins" {{ $role->hasPermissionTo('all_admins') ? 'checked' : '' }}>
                                                    <label class="form-check-label"
                                                           for="all_admins">{{__('All admins')}}</label>
                                                </div>
                                            </li>
                                            <li class="list-group-item">
                                                <div class="form-check">
                                                    <input class="form-check-input" id="edit_admins" type="checkbox"
                                                           name="permissions[]"
                                                           value="edit_admins" {{ $role->hasPermissionTo('edit_admins') ? 'checked' : '' }}>
                                                    <label class="form-check-label"
                                                           for="edit_admins">{{__('Edit admins')}}</label>
                                                </div>
                                            </li>
                                            <li class="list-group-item">
                                                <div class="form-check">
                                                    <input class="form-check-input" id="create_admins" type="checkbox"
                                                           name="permissions[]"
                                                           value="create_admins" {{ $role->hasPermissionTo('create_admins') ? 'checked' : '' }}>
                                                    <label class="form-check-label"
                                                           for="create_admins">{{__('Create admins')}}</label>
                                                </div>
                                            </li>
                                            <li class="list-group-item">
                                                <div class="form-check">
                                                    <input class="form-check-input" id="delete_admins" type="checkbox"
                                                           name="permissions[]"
                                                           value="delete_admins" {{ $role->hasPermissionTo('delete_admins') ? 'checked' : '' }}>
                                                    <label class="form-check-label"
                                                           for="delete_admins">{{__('Delete admins')}}</label>
                                                </div>
                                            </li>

                                        </ul>
                                    </div>
                                </div>
                            </div>

                        </div>
                        <div class="row mt-3">

{{--                            Users--}}
                            <div class="col-xl-3 col-sm-6">
                                <div class="mt-4 mt-xl-0">
                                    <h4 class="font-size-14 mb-3">{{__('Users')}}</h4>
                                    <div class="docs-toggles">
                                        <ul class="list-group">
                                            <li class="list-group-item">
                                                <div class="form-check">
                                                    <input class="form-check-input" id="all_users" type="checkbox"
                                                           name="permissions[]"
                                                           value="all_users" {{ $role->hasPermissionTo('all_users') ? 'checked' : '' }}>
                                                    <label class="form-check-label"
                                                           for="all_users">{{__('All users')}}</label>
                                                </div>
                                            </li>
                                            <li class="list-group-item">
                                                <div class="form-check">
                                                    <input class="form-check-input" id="edit_users" type="checkbox"
                                                           name="permissions[]"
                                                           value="edit_users" {{ $role->hasPermissionTo('edit_users') ? 'checked' : '' }}>
                                                    <label class="form-check-label"
                                                           for="edit_users">{{__('Edit users')}}</label>
                                                </div>
                                            </li>
                                            <li class="list-group-item">
                                                <div class="form-check">
                                                    <input class="form-check-input" id="show_users" type="checkbox"
                                                           name="permissions[]"
                                                           value="show_users" {{ $role->hasPermissionTo('show_users') ? 'checked' : '' }}>
                                                    <label class="form-check-label"
                                                           for="show_users">{{__('Show users')}}</label>
                                                </div>
                                            </li>
                                            <li class="list-group-item">
                                                <div class="form-check">
                                                    <input class="form-check-input" id="delete_users" type="checkbox"
                                                           name="permissions[]"
                                                           value="delete_users" {{ $role->hasPermissionTo('delete_users') ? 'checked' : '' }}>
                                                    <label class="form-check-label"
                                                           for="delete_users">{{__('Delete users')}}</label>
                                                </div>
                                            </li>

                                        </ul>
                                    </div>
                                </div>
                            </div>

{{--                            Agents--}}
                            <div class="col-xl-3 col-sm-6">
                                <div class="mt-4 mt-xl-0">
                                    <h4 class="font-size-14 mb-3">{{__('Agents')}}</h4>
                                    <div class="docs-toggles">
                                        <ul class="list-group">
                                            <li class="list-group-item">
                                                <div class="form-check">
                                                    <input class="form-check-input" id="all_agents" type="checkbox"
                                                           name="permissions[]"
                                                           value="all_agents" {{ $role->hasPermissionTo('all_agents') ? 'checked' : '' }}>
                                                    <label class="form-check-label"
                                                           for="all_agents">{{__('All agents')}}</label>
                                                </div>
                                            </li>
                                            <li class="list-group-item">
                                                <div class="form-check">
                                                    <input class="form-check-input" id="edit_agents" type="checkbox"
                                                           name="permissions[]"
                                                           value="edit_agents" {{ $role->hasPermissionTo('edit_agents') ? 'checked' : '' }}>
                                                    <label class="form-check-label"
                                                           for="edit_agents">{{__('Edit agents')}}</label>
                                                </div>
                                            </li>
                                            <li class="list-group-item">
                                                <div class="form-check">
                                                    <input class="form-check-input" id="show_agents" type="checkbox"
                                                           name="permissions[]"
                                                           value="show_agents" {{ $role->hasPermissionTo('show_agents') ? 'checked' : '' }}>
                                                    <label class="form-check-label"
                                                           for="show_agents">{{__('Show agents')}}</label>
                                                </div>
                                            </li>
                                            <li class="list-group-item">
                                                <div class="form-check">
                                                    <input class="form-check-input" id="wallet_agents" type="checkbox"
                                                           name="permissions[]"
                                                           value="wallet_agents" {{ $role->hasPermissionTo('wallet_agents') ? 'checked' : '' }}>
                                                    <label class="form-check-label"
                                                           for="wallet_agents">{{__('Wallet agents')}}</label>
                                                </div>
                                            </li>
                                            <li class="list-group-item">
                                                <div class="form-check">
                                                    <input class="form-check-input" id="replacements_agents" type="checkbox"
                                                           name="permissions[]"
                                                           value="replacements_agents" {{ $role->hasPermissionTo('replacements_agents') ? 'checked' : '' }}>
                                                    <label class="form-check-label"
                                                           for="replacements_agents">{{__('Replacements agents')}}</label>
                                                </div>
                                            </li>
                                            <li class="list-group-item">
                                                <div class="form-check">
                                                    <input class="form-check-input" id="delete_agents" type="checkbox"
                                                           name="permissions[]"
                                                           value="delete_agents" {{ $role->hasPermissionTo('delete_agents') ? 'checked' : '' }}>
                                                    <label class="form-check-label"
                                                           for="delete_agents">{{__('Delete agents')}}</label>
                                                </div>
                                            </li>

                                        </ul>
                                    </div>
                                </div>
                            </div>

{{--                            Settings--}}
                            <div class="col-xl-3 col-sm-6">
                                <div class="mt-4 mt-xl-0">
                                    <h4 class="font-size-14 mb-3">{{__('Settings')}}</h4>
                                    <div class="docs-toggles">
                                        <ul class="list-group">
                                            <li class="list-group-item">
                                                <div class="form-check">
                                                    <input class="form-check-input" id="all_settings" type="checkbox"
                                                           name="permissions[]"
                                                           value="all_settings" {{ $role->hasPermissionTo('all_settings') ? 'checked' : '' }}>
                                                    <label class="form-check-label"
                                                           for="all_settings">{{__('All settings')}}</label>
                                                </div>
                                            </li>

                                        </ul>
                                    </div>
                                </div>
                            </div>

                        </div>
                        <div class="row mt-3">

{{--                            Suggestions and Conatcts--}}
                            <div class="col-xl-3 col-sm-6">
                                <div class="mt-4 mt-xl-0">
                                    <h4 class="font-size-14 mb-3">{{__('Suggestions and complaints')}}</h4>
                                    <div class="docs-toggles">
                                        <ul class="list-group">
                                            <li class="list-group-item">
                                                <div class="form-check">
                                                    <input class="form-check-input" id="all_suggestions" type="checkbox"
                                                           name="permissions[]"
                                                           value="all_suggestions" {{ $role->hasPermissionTo('all_suggestions') ? 'checked' : '' }}>
                                                    <label class="form-check-label"
                                                           for="all_suggestions">{{__('All suggestions')}}</label>
                                                </div>
                                            </li>
                                            <li class="list-group-item">
                                                <div class="form-check">
                                                    <input class="form-check-input" id="delete_suggestions" type="checkbox"
                                                           name="permissions[]"
                                                           value="delete_suggestions" {{ $role->hasPermissionTo('delete_suggestions') ? 'checked' : '' }}>
                                                    <label class="form-check-label"
                                                           for="delete_suggestions">{{__('Delete suggestions')}}</label>
                                                </div>
                                            </li>

                                        </ul>
                                    </div>
                                </div>
                            </div>
                            <div class="col-xl-3 col-sm-6">
                                <div class="mt-4 mt-xl-0">
                                    <h4 class="font-size-14 mb-3">{{__('Contact us')}}</h4>
                                    <div class="docs-toggles">
                                        <ul class="list-group">
                                            <li class="list-group-item">
                                                <div class="form-check">
                                                    <input class="form-check-input" id="all_contacts" type="checkbox"
                                                           name="permissions[]"
                                                           value="all_contacts" {{ $role->hasPermissionTo('all_contacts') ? 'checked' : '' }}>
                                                    <label class="form-check-label"
                                                           for="all_contacts">{{__('All contact us')}}</label>
                                                </div>
                                            </li>
                                            <li class="list-group-item">
                                                <div class="form-check">
                                                    <input class="form-check-input" id="delete_contacts" type="checkbox"
                                                           name="permissions[]"
                                                           value="delete_contacts" {{ $role->hasPermissionTo('delete_contacts') ? 'checked' : '' }}>
                                                    <label class="form-check-label"
                                                           for="delete_contacts">{{__('Delete contact us')}}</label>
                                                </div>
                                            </li>

                                        </ul>
                                    </div>
                                </div>
                            </div>
{{--                            Replacements--}}
                            <div class="col-xl-3 col-sm-6">
                                <div class="mt-4 mt-xl-0">
                                    <h4 class="font-size-14 mb-3">{{__('Replacements')}}</h4>
                                    <div class="docs-toggles">
                                        <ul class="list-group">
                                            <li class="list-group-item">
                                                <div class="form-check">
                                                    <input class="form-check-input" id="all_replacements" type="checkbox"
                                                           name="permissions[]"
                                                           value="all_replacements" {{ $role->hasPermissionTo('all_replacements') ? 'checked' : '' }}>
                                                    <label class="form-check-label"
                                                           for="all_replacements">{{__('All replacements')}}</label>
                                                </div>
                                            </li>
                                            <li class="list-group-item">
                                                <div class="form-check">
                                                    <input class="form-check-input" id="edit_replacements" type="checkbox"
                                                           name="permissions[]"
                                                           value="edit_replacements" {{ $role->hasPermissionTo('edit_replacements') ? 'checked' : '' }}>
                                                    <label class="form-check-label"
                                                           for="edit_replacements">{{__('Edit replacements')}}</label>
                                                </div>
                                            </li>
                                            <li class="list-group-item">
                                                <div class="form-check">
                                                    <input class="form-check-input" id="delete_replacements" type="checkbox"
                                                           name="permissions[]"
                                                           value="delete_replacements" {{ $role->hasPermissionTo('delete_replacements') ? 'checked' : '' }}>
                                                    <label class="form-check-label"
                                                           for="delete_replacements">{{__('Delete replacements')}}</label>
                                                </div>
                                            </li>

                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>


                    </div>

                    <div class="d-flex flex-wrap gap-2 mt-3">
                        <button type="submit"
                                class="btn btn-primary waves-effect waves-light"> {{__('Update')}}  </button>

                    </div>

                </div>


            </form>

        </div>

    <!-- end row -->
@endsection

@section('third_party_scripts')
    @include('vendor.alerts.message')

    <script>
        $(document).ready(function () {
            $('#select-all').click(function () {
                var checked = this.checked;
                $('input[type="checkbox"]').each(function () {
                    this.checked = checked;
                });
            })
        });
    </script>

@endsection
