<a href="#" class="btn btn-lg btn-clean btn-icon" data-toggle="modal"
   title="{{ __('Images') }}" data-target="#images-{{ $agent->id }}">
    <i class="fa fa-file"></i>
</a>

@component('includes.modal')
    @slot('modalID')
        images-{{ $agent->id }}
    @endslot
    @slot('modalTitle')
        {{ __('Files') }}
    @endslot
    @slot('modalButtonName')
        {{ __('Approve') }}
    @endslot
    @slot('modalButtons')
        true
    @endslot
    @slot('modalContent')
            <div class="card card-custom gutter-b">
                <div class="card-body">
                    <div class="card card-custom card-stretch gutter-b">
                    </div>

                    <div class="card card-custom card-stretch gutter-b">
                        <div class="card-body pt-2">
                            @if($agent->personal_card_image())
                            <div class="d-flex flex-wrap align-items-center mb-10">
                                <!--begin::Symbol-->
                                <div class="symbol symbol-60 symbol-2by3 flex-shrink-0 mr-4">
                                    <div class="symbol-label"
                                         style="background-image: url('{{ $agent->personal_card_image() }}'); width: 600px; height: 400px;"></div>
                                </div>
                                <!--end::Symbol-->
                                <!--begin::Title-->
                                <div class="d-flex flex-column flex-grow-1 my-lg-0 my-2 mr-2">
                                    <a href="{{ $agent->personal_card_image() }}"
                                       class="text-dark-75 font-weight-bold text-hover-primary font-size-lg mb-1">{{ __('Personal Card') }}
                                    </a>
                                </div>
                                <!--end::Section-->
                            </div>
                            @endif
                            @if($agent->educational_degree_image())
                            <div class="d-flex flex-wrap align-items-center mb-10">
                                <!--begin::Symbol-->
                                <div class="symbol symbol-60 symbol-2by3 flex-shrink-0 mr-4">
                                    <div class="symbol-label"
                                         style="background-image: url('{{ $agent->educational_degree_image() }}'); width: 600px; height: 400px;"></div>
                                </div>
                                <!--end::Symbol-->
                                <!--begin::Title-->
                                <div class="d-flex flex-column flex-grow-1 my-lg-0 my-2 mr-2">
                                    <a href="{{ $agent->educational_degree_image() }}"
                                       class="text-dark-75 font-weight-bold text-hover-primary font-size-lg mb-1">{{ __('Educational Degree') }}
                                    </a>
                                </div>
                                <!--end::Section-->
                            </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

    @endslot
@endcomponent
