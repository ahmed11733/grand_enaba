@if ($errors->any())
    @foreach ($errors->all() as $error)
{{--        <span class="help-block">--}}
{{--        <strong style="color: red;">{{ $error }}</strong>--}}
{{--    </span>--}}
<div class="row">
<div class="col-lg-9">
<div class="alert alert-danger inverse alert-dismissible fade show" role="alert"><i class="icon-thumb-down"></i>

    <p>{{ $error }}</p>
    <button class="close" type="button" data-dismiss="alert" aria-label="Close" data-original-title="" title=""><span aria-hidden="true">×</span></button>

</div>
</div>
</div>
    @endforeach
@endif
