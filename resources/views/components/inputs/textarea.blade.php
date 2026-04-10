@if(@$readOnly)
	<div class="form-control-plaintext">{!! str_replace("\n", "<br/>", htmlspecialchars(@$form[$field])) !!}</div>
	@include('components.inputs.hidden', ['field' => $field])
@else
	<textarea name="{{$field}}" rows="{{ @$rows ?? 5 }}" class="form-control @error($field) is-invalid @enderror @isset($class){{ $class }}@endisset"
	 @isset($attr){!! $attr !!}@endisset>{{ @$form[$field] }}</textarea>
@endif