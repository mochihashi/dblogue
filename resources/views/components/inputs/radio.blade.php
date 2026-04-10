@php
if(@$mapName) {
	$map = @$form[$mapName];
} else if(@$mapText) {
	$map = text2array($mapText);
}
if(!isset($map)) $map = array();
$value = @$form[$field];
if(!$value && $map) {
	$value = array_key_first($map);
	$form[$field] = $value;
}
@endphp

@if(@$readOnly)
	<div class="form-control-plaintext">{{ $map[$value] ?? $value }}</div>
	@include('components.inputs.hidden', ['field' => $field])
@else
	@if(@$type == 'button')
		<div class="btn-group" role="group">
		@foreach($map as $k => $v)
			<input class="btn-check" type="radio" name="{{$field}}" id="{{ $modal . $field . $k }}" value="{{$k}}" @if($k == $value) checked @endif @isset($onclick) onclick="{!! $onclick !!}" @endisset>
			<label for="{{ $modal . $field . $k }}" type="button" class="btn">{{$v}}</label>
		@endforeach
		</div>
	@else
    	@foreach($map as $k => $v)
    		<label class="form-check">
                <input class="form-check-input" type="radio" name="{{$field}}" value="{{$k}}" @if($k == $value) checked @endif @isset($onclick) onclick="{!! $onclick !!}" @endisset>
                <span class="form-check-label">{{$v}}</span>
            </label>
    	@endforeach
	@endif
@endif
