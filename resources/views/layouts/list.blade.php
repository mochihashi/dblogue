@php
	$layout = 'layouts.list-page';
	if($modal) $layout = 'layouts.list-modal';
@endphp

@extends($layout)

@section('title')
@yield('title')
@endsection

@if (View::hasSection('buttons'))
@section('buttons')
@yield('buttons')
@endsection
@endif

@section('table')
@include('components.list.list-sort')
@component('components.list.table', ['maxHeight' => $modal ? 500 : 450])
  @slot('thead')
    @yield('thead')
  @endslot
  @yield('tbody')
@endcomponent
@endsection
