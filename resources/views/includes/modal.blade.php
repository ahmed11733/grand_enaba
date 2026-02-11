<!-- Modal -->
<div class="modal fade" style="display: none" id="{{$modalID}}" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <form class="modal-content action_form" method="{{isset($modalMethod)?$modalMethod:'post'}}" action="{{ isset($modalRoute) ? $modalRoute : '' }}" enctype="multipart/form-data">
            @csrf
            {{ isset($modalMethodPutOrDelete) ? $modalMethodPutOrDelete : ''}}
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">{{$modalTitle}}</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                {{$modalContent}}
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-dark btn-sm {{isset($modalButtonShow)?$modalButtonShow:'--'}} {{isset($modalButtons)?$modalButtons:'--'}}" data-dismiss="modal">{{__('Close')}} <i class="fa fa-times"></i></button>

               @if(!isset($modalButtonShow))

                @else
                    <button type="submit" class="btn btn-primary btn-sm ">{{isset($modalButtonName)?$modalButtonName:__('Save')}}<i class="fa fa-check"></i></button>

                @endif
            </div>
        </form>
    </div>
</div>
