@if ($rate)
    <div class="form-group row my-2">
        <div class="col-2">
            <span class="form-control-plaintext font-weight-bolder">
                <span class="fa fa-star checked"></span>
                @if ($rate->rate < 5)
                    @for ($i = 0; $i < 5 - $rate->rate; $i++)
                        <span class="fa fa-star"></span>
                    @endfor
                @endif
            </span>
        </div>
    </div>
@endif
