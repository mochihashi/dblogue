@php
if(@$mapText) {
	$map = text2array($mapText);
}
if(!isset($map)) $map = array();
$value = @$form[$field];
if(!$value && $map) {
	$value = array_key_first($map);
	$form[$field] = $value;
}
@endphp

@include('components.inputs.hidden', ['field'=>$field])
<ul class="nav nav-tabs card-header-tabs">
@foreach($map as $k => $v)
  <li class="nav-item">
    <a href="javascript:void(0)" onclick="{!! @$onclick ? "$onclick;" : "" !!}setValue('{{$modal}}', '{{$field}}', '{{$k}}')" class="nav-link @if($k == $value) active @endif">{{$v}}</a>
  </li>
@endforeach
</ul>