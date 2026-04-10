@if(@$readOnly)
	<div class="form-control-plaintext">{{ @$form[$field] }}</div>
	@include('components.inputs.hidden', ['field' => $field])
@else
	<div class="row g-2">
	  <div class="col">
    	<div class="input-icon">
          <span class="input-icon-addon">
            <i data-feather="calendar" class="icon"></i>
          </span>
          <input name="{{$field}}" class="form-control @error($field) is-invalid @enderror @isset($class){{ $class }}@endisset" @isset($attr){!! $attr !!}@endisset
           placeholder="YYYY-MM-DD" id="{{$modal}}{{$field}}" value="{{ @$form[$field] }}"/>
        </div>
      </div>
      <div class="col-auto">
          <a href="javascript:void(0)" class="btn btn-icon" onclick="$('#{{$modal}}{{$field}}').val('')">
            <i data-feather="x" class="icon"></i>
          </a>
      </div>
    </div>
    <script>
    @empty($modal) document.addEventListener("DOMContentLoaded", function () { @endempty
    	window.Litepicker && (new Litepicker({
    		element: document.getElementById('{{$modal}}{{$field}}'),
    	}));
    @empty($modal) }); @endempty
    </script>
@endif