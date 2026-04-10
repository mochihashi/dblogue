<div class="row g-2">
  @if(@$form[$field])
    <div class="col py-2">
      @include('components.inputs.checkbox', ['field' => $field, 'value'=>$form[$field], 'label'=>@$form[$name], 'disabled'=>@$required])
    </div>
  @else
    @include('components.inputs.hidden', ['field' => $field])
  @endif
  <div class="col-auto">
    <button type="button" class="btn btn-icon" onclick="openSelect('@isset($url) {{$url}} @else {{ route("$control.index") }} @endisset', this.form, '{{$field}}')">
      <i data-feather="search" class="icon"></i>
    </button>
  </div>
</div>
