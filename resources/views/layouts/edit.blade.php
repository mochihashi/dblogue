@php
	$id = @$form['id'];
	$next = 'echo';
	$prev = 'index';
	if($action == 'create' || $action == 'edit' || $action == 'echo') {
		$next = 'confirm';
	} else if($action == 'confirm') {
		$next = $id ? 'update' : 'store';
		$prev = 'echo';
	}
	$layout = 'layouts.edit-page';
	if($modal) $layout = 'layouts.edit-modal';
@endphp

@extends($layout)

@section('title')
@yield('title')
@endsection

@section('fields')
@yield('fields')
@endsection

@section('header-title')
	@yield('title') [{{ $id ?? lang('create') }}]
@endsection

@section('header-buttons')
	@if($action == 'show')
        @empty($disableEdit) @include('components.buttons.button-edit', ['id'=>$id]) @endempty
        @empty($disableDelete) @include('components.buttons.button-delete', ['id'=>$id]) @endempty
    @endif
    @yield('header-buttons')
@endsection

@section('footer-buttons')
    @if($prev == 'index')
    	@if($modal)
    		<button type="button" class="btn btn-link" data-bs-dismiss="modal">{{ __('cancel') }}</button>
    	@else
    		<a href="{{ route("$control.$prev") }}" class="btn btn-link">{{ __('cancel') }}</a>
    	@endif
    @else
    	<button type="button" class="btn btn-link" onclick="formSubmit(this.form,'{{ route("$control.$prev") }}');">{{ __('back') }}</button>
    @endif
    @if($action != 'show')
        @if($next == 'confirm')
        	<button type="button" class="btn btn-primary ms-auto" onclick="formSubmit('{{ $modal }}','{{ route("$control.$next") }}')">{{ __($next) }}</button>
        @else
        	<button type="button" class="btn btn-primary ms-auto" onclick="showConfirm('{{ __("messages.confirm.$next") }}', function(){formSubmit('{{ $modal }}','{{ route("$control.$next") }}')})">{{ __($next) }}</button>
        @endif
    @endif
@endsection
