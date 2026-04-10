@if(@$readOnly)
	<div class="form-control-plaintext">{{ @$form[$field] }}</div>
	@include('components.inputs.hidden', ['field' => $field])
@else
	<input type="text" name="{{$field}}" value="{{ @$form[$field] }}" maxlength="{{ @$maxlength ?? 200 }}"
	class="form-control @error($field) is-invalid @enderror @isset($class){{ $class }}@endisset" @isset($attr){!! $attr !!}@endisset>
@endif